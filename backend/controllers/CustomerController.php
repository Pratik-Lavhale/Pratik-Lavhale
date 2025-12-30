<?php

class CustomerController extends BaseController {
    public function index() {
        $storeId = $_GET['store_id'] ?? null;
        
        $sql = "SELECT * FROM customers";
        $params = [];
        
        if ($storeId) {
            $sql .= " WHERE store_id = ?";
            $params[] = $storeId;
        }
        
        $customers = $this->db->fetchAll($sql, $params);
        Response::success($customers);
    }

    public function show($params) {
        $customer = $this->db->fetchOne(
            "SELECT * FROM customers WHERE id = ?",
            [$params['id']]
        );

        if (!$customer) {
            Response::notFound('Customer not found');
        }

        Response::success($customer);
    }

    public function store() {
        $data = $this->getRequestData();
        
        $this->validate($data, [
            'required' => ['name', 'store_id'],
            'email' => 'email'
        ]);

        $customerId = generateUUID();
        
        $this->db->insert('customers', [
            'id' => $customerId,
            'email' => $data['email'] ?? null,
            'phone' => $data['phone'] ?? null,
            'name' => $data['name'],
            'loyalty_points' => 0,
            'store_id' => $data['store_id'],
            'created_at' => getCurrentTimestamp()
        ]);

        Response::created(['id' => $customerId], 'Customer created');
    }

    public function update($params) {
        $data = $this->getRequestData();
        
        $updateData = [];
        foreach (['email', 'phone', 'name', 'loyalty_points'] as $field) {
            if (isset($data[$field])) {
                $updateData[$field] = $data[$field];
            }
        }

        if (empty($updateData)) {
            Response::error('No data to update', 400);
        }

        $affected = $this->db->update('customers', $updateData, 'id = ?', [$params['id']]);

        if ($affected === 0) {
            Response::notFound('Customer not found');
        }

        Response::success(['id' => $params['id']], 'Customer updated');
    }

    public function destroy($params) {
        $affected = $this->db->delete('customers', 'id = ?', [$params['id']]);

        if ($affected === 0) {
            Response::notFound('Customer not found');
        }

        Response::success([], 'Customer deleted');
    }
}
