<?php

class SaleController extends BaseController {
    public function index() {
        $storeId = $_GET['store_id'] ?? null;
        
        $sql = "SELECT * FROM sales";
        $params = [];
        
        if ($storeId) {
            $sql .= " WHERE store_id = ?";
            $params[] = $storeId;
        }
        
        $sql .= " ORDER BY created_at DESC";
        
        $sales = $this->db->fetchAll($sql, $params);
        
        foreach ($sales as &$sale) {
            $sale['items'] = $this->db->fetchAll(
                "SELECT * FROM sale_items WHERE sale_id = ?",
                [$sale['id']]
            );
        }
        
        Response::success($sales);
    }

    public function show($params) {
        $sale = $this->db->fetchOne(
            "SELECT * FROM sales WHERE id = ?",
            [$params['id']]
        );

        if (!$sale) {
            Response::notFound('Sale not found');
        }

        $sale['items'] = $this->db->fetchAll(
            "SELECT * FROM sale_items WHERE sale_id = ?",
            [$params['id']]
        );

        Response::success($sale);
    }

    public function store() {
        $data = $this->getRequestData();
        
        $this->validate($data, [
            'required' => ['store_id', 'user_id', 'items', 'total', 'payment_method']
        ]);

        $saleId = generateUUID();
        
        $this->db->insert('sales', [
            'id' => $saleId,
            'store_id' => $data['store_id'],
            'user_id' => $data['user_id'],
            'total' => $data['total'],
            'tax' => $data['tax'] ?? 0,
            'discount' => $data['discount'] ?? 0,
            'payment_method' => $data['payment_method'],
            'created_at' => getCurrentTimestamp()
        ]);

        foreach ($data['items'] as $item) {
            $this->db->insert('sale_items', [
                'id' => generateUUID(),
                'sale_id' => $saleId,
                'variant_id' => $item['variant_id'],
                'quantity' => $item['quantity'],
                'price' => $item['price'],
                'discount' => $item['discount'] ?? 0
            ]);

            $this->db->query(
                "UPDATE inventory SET quantity = quantity - ? WHERE variant_id = ? AND store_id = ?",
                [$item['quantity'], $item['variant_id'], $data['store_id']]
            );
        }

        Response::created(['id' => $saleId], 'Sale completed');
    }
}
