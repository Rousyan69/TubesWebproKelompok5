<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * REST Controller Library for CodeIgniter 3
 * Simplified version for SmartResident API
 */
class REST_Controller extends MX_Controller {

    protected $request;
    protected $response_status = 200;

    const HTTP_OK = 200;
    const HTTP_CREATED = 201;
    const HTTP_NO_CONTENT = 204;
    const HTTP_BAD_REQUEST = 400;
    const HTTP_UNAUTHORIZED = 401;
    const HTTP_FORBIDDEN = 403;
    const HTTP_NOT_FOUND = 404;
    const HTTP_METHOD_NOT_ALLOWED = 405;
    const HTTP_INTERNAL_ERROR = 500;

    public function __construct() {
        parent::__construct();
        
        // CORS Headers
        header('Access-Control-Allow-Origin: *');
        header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
        header('Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With');
        header('Content-Type: application/json; charset=UTF-8');

        if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
            http_response_code(200);
            exit();
        }

        $this->request = new stdClass();
        $this->request->method = strtolower($_SERVER['REQUEST_METHOD']);
        $this->_parse_input();
    }

    private function _parse_input() {
        $raw = file_get_contents('php://input');
        $json = json_decode($raw, true);
        
        if (is_array($json)) {
            $this->request->body = $json;
        } else {
            $this->request->body = [];
        }
    }

    /**
     * Get request body field
     */
    protected function input_post($key = null) {
        if ($key === null) {
            return array_merge($this->request->body, $_POST);
        }
        
        if (isset($this->request->body[$key])) {
            return $this->request->body[$key];
        }
        
        return $this->input->post($key);
    }

    /**
     * Get query string parameter
     */
    protected function input_get($key = null) {
        if ($key === null) {
            return $_GET;
        }
        return $this->input->get($key);
    }

    /**
     * Send JSON response
     */
    protected function response($data = null, $status = 200) {
        http_response_code($status);
        if ($data !== null) {
            echo json_encode($data, JSON_UNESCAPED_UNICODE);
        }
        exit();
    }

    /**
     * Verify JWT token and return user data
     */
    protected function verify_token() {
        $this->load->library('JWT_Helper');
        
        $header = $this->input->get_request_header('Authorization');
        
        if (!$header || !preg_match('/Bearer\s(\S+)/', $header, $matches)) {
            $this->response([
                'status' => false,
                'message' => 'Token tidak ditemukan'
            ], self::HTTP_UNAUTHORIZED);
        }

        $token = $matches[1];
        $decoded = $this->jwt_helper->decode($token);

        if (!$decoded) {
            $this->response([
                'status' => false,
                'message' => 'Token tidak valid atau expired'
            ], self::HTTP_UNAUTHORIZED);
        }

        return $decoded;
    }

    /**
     * Check if user has required role
     */
    protected function require_role($roles = []) {
        $user = $this->verify_token();
        
        if (!is_array($roles)) {
            $roles = [$roles];
        }

        if (!empty($roles) && !in_array($user->role, $roles)) {
            $this->response([
                'status' => false,
                'message' => 'Akses ditolak. Role yang dibutuhkan: ' . implode(', ', $roles)
            ], self::HTTP_FORBIDDEN);
        }

        return $user;
    }
}
