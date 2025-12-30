<?php

class UserController extends BaseController {
    public function index() {
        $users = $this->db->fetchAll(
            "SELECT id, email, role, store_id, created_at FROM users"
        );
        Response::success($users);
    }

    public function show($params) {
        $user = $this->db->fetchOne(
            "SELECT id, email, role, store_id, created_at FROM users WHERE id = ?",
            [$params['id']]
        );

        if (!$user) {
            Response::notFound('User not found');
        }

        Response::success($user);
    }

    public function store() {
        $data = $this->getRequestData();
        
        $this->validate($data, [
            'required' => ['email', 'password', 'role', 'store_id'],
            'email' => 'email',
            'min' => ['password', 8]
        ]);

        $userId = generateUUID();
        
        $this->db->insert('users', [
            'id' => $userId,
            'email' => $data['email'],
            'password_hash' => password_hash($data['password'], PASSWORD_DEFAULT),
            'role' => $data['role'],
            'store_id' => $data['store_id'],
            'created_at' => getCurrentTimestamp()
        ]);

        Response::created(['id' => $userId], 'User created');
    }

    public function update($params) {
        $data = $this->getRequestData();
        
        $updateData = [];
        
        if (isset($data['email'])) {
            $updateData['email'] = $data['email'];
        }
        
        if (isset($data['password'])) {
            $updateData['password_hash'] = password_hash($data['password'], PASSWORD_DEFAULT);
        }
        
        if (isset($data['role'])) {
            $updateData['role'] = $data['role'];
        }

        if (empty($updateData)) {
            Response::error('No data to update', 400);
        }

        $affected = $this->db->update('users', $updateData, 'id = ?', [$params['id']]);

        if ($affected === 0) {
            Response::notFound('User not found');
        }

        Response::success(['id' => $params['id']], 'User updated');
    }

    public function destroy($params) {
        $affected = $this->db->delete('users', 'id = ?', [$params['id']]);

        if ($affected === 0) {
            Response::notFound('User not found');
        }

        Response::success([], 'User deleted');
    }
}
