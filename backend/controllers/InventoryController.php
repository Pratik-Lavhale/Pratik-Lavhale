<?php

class InventoryController extends BaseController {
    public function index() {
        $storeId = $_GET['store_id'] ?? null;
        
        $sql = "SELECT i.*, pv.sku, pv.size, pv.color, p.name as product_name 
                FROM inventory i
                JOIN product_variants pv ON i.variant_id = pv.id
                JOIN products p ON pv.product_id = p.id";
        $params = [];
        
        if ($storeId) {
            $sql .= " WHERE i.store_id = ?";
            $params[] = $storeId;
        }
        
        $inventory = $this->db->fetchAll($sql, $params);
        Response::success($inventory);
    }

    public function show($params) {
        $item = $this->db->fetchOne(
            "SELECT i.*, pv.sku, pv.size, pv.color, p.name as product_name 
             FROM inventory i
             JOIN product_variants pv ON i.variant_id = pv.id
             JOIN products p ON pv.product_id = p.id
             WHERE i.id = ?",
            [$params['id']]
        );

        if (!$item) {
            Response::notFound('Inventory item not found');
        }

        Response::success($item);
    }

    public function update($params) {
        $data = $this->getRequestData();
        
        $this->validate($data, [
            'required' => ['quantity']
        ]);

        $affected = $this->db->update('inventory', [
            'quantity' => $data['quantity'],
            'last_synced' => getCurrentTimestamp()
        ], 'id = ?', [$params['id']]);

        if ($affected === 0) {
            Response::notFound('Inventory item not found');
        }

        Response::success(['id' => $params['id']], 'Inventory updated');
    }

    public function adjust() {
        $data = $this->getRequestData();
        
        $this->validate($data, [
            'required' => ['variant_id', 'store_id', 'adjustment', 'reason']
        ]);

        $this->db->query(
            "UPDATE inventory SET quantity = quantity + ? WHERE variant_id = ? AND store_id = ?",
            [$data['adjustment'], $data['variant_id'], $data['store_id']]
        );

        $this->db->insert('inventory_adjustments', [
            'id' => generateUUID(),
            'variant_id' => $data['variant_id'],
            'store_id' => $data['store_id'],
            'adjustment' => $data['adjustment'],
            'reason' => $data['reason'],
            'audit_log' => json_encode([
                'user' => $data['user_id'] ?? null,
                'timestamp' => getCurrentTimestamp()
            ]),
            'created_at' => getCurrentTimestamp()
        ]);

        Response::success([], 'Inventory adjusted');
    }
}
