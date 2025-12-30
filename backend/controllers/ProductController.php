<?php

class ProductController extends BaseController {
    public function index() {
        $storeId = $_GET['store_id'] ?? null;
        
        $sql = "SELECT * FROM products";
        $params = [];
        
        if ($storeId) {
            $sql .= " WHERE store_id = ?";
            $params[] = $storeId;
        }
        
        $products = $this->db->fetchAll($sql, $params);
        
        foreach ($products as &$product) {
            $product['variants'] = $this->db->fetchAll(
                "SELECT * FROM product_variants WHERE product_id = ?",
                [$product['id']]
            );
        }
        
        Response::success($products);
    }

    public function show($params) {
        $product = $this->db->fetchOne(
            "SELECT * FROM products WHERE id = ?",
            [$params['id']]
        );

        if (!$product) {
            Response::notFound('Product not found');
        }

        $product['variants'] = $this->db->fetchAll(
            "SELECT * FROM product_variants WHERE product_id = ?",
            [$params['id']]
        );

        Response::success($product);
    }

    public function store() {
        $data = $this->getRequestData();
        
        $this->validate($data, [
            'required' => ['sku', 'name', 'category', 'store_id']
        ]);

        $productId = generateUUID();
        
        $this->db->insert('products', [
            'id' => $productId,
            'sku' => $data['sku'],
            'name' => $data['name'],
            'category' => $data['category'],
            'store_id' => $data['store_id'],
            'created_at' => getCurrentTimestamp()
        ]);

        if (isset($data['variants']) && is_array($data['variants'])) {
            foreach ($data['variants'] as $variant) {
                $this->db->insert('product_variants', [
                    'id' => generateUUID(),
                    'product_id' => $productId,
                    'size' => $variant['size'],
                    'color' => $variant['color'],
                    'sku' => $variant['sku'],
                    'created_at' => getCurrentTimestamp()
                ]);
            }
        }

        Response::created(['id' => $productId], 'Product created');
    }

    public function update($params) {
        $data = $this->getRequestData();
        
        $product = $this->db->fetchOne(
            "SELECT id FROM products WHERE id = ?",
            [$params['id']]
        );

        if (!$product) {
            Response::notFound('Product not found');
        }

        $updateData = [];
        foreach (['sku', 'name', 'category'] as $field) {
            if (isset($data[$field])) {
                $updateData[$field] = $data[$field];
            }
        }

        if (!empty($updateData)) {
            $this->db->update('products', $updateData, 'id = ?', [$params['id']]);
        }

        Response::success(['id' => $params['id']], 'Product updated');
    }

    public function destroy($params) {
        $this->db->delete('product_variants', 'product_id = ?', [$params['id']]);
        $affected = $this->db->delete('products', 'id = ?', [$params['id']]);

        if ($affected === 0) {
            Response::notFound('Product not found');
        }

        Response::success([], 'Product deleted');
    }
}
