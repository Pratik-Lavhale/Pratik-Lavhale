<?php

class HealthController extends BaseController {
    public function index() {
        try {
            $this->db->query("SELECT 1");
            $dbStatus = 'connected';
        } catch (Exception $e) {
            $dbStatus = 'disconnected';
        }

        Response::success([
            'status' => 'operational',
            'timestamp' => time(),
            'database' => $dbStatus,
            'version' => '1.0.0'
        ], 'API is running');
    }
}
