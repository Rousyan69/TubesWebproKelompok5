<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth_api extends CI_Controller {

    public function __construct() {
        parent::__construct();
        // Allow CORS
        header('Access-Control-Allow-Origin: *');
        header('Access-Control-Allow-Methods: GET, POST, OPTIONS, PUT, DELETE');
        header('Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With');
        
        if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
            exit();
        }
        
        $this->load->model('User_model');
    }

    // POST: /api/auth_api/login
    public function login() {
        header('Content-Type: application/json');
        
        // Decode JSON input if passed as JSON payload
        $input_data = json_decode(trim(file_get_contents('php://input')), true);
        if ($input_data) {
            $email = isset($input_data['email']) ? $input_data['email'] : '';
            $password = isset($input_data['password']) ? $input_data['password'] : '';
        } else {
            $email = $this->input->post('email');
            $password = $this->input->post('password');
        }
        
        $user = $this->User_model->login($email, $password);

        if ($user) {
            echo json_encode([
                'status' => 'success',
                'message' => 'Login successful',
                'data' => [
                    'token' => base64_encode(json_encode(['id' => $user['id'], 'time' => time()])), // Simple token
                    'user' => $user
                ]
            ]);
        } else {
            http_response_code(401);
            echo json_encode([
                'status' => 'error',
                'message' => 'Invalid email or password'
            ]);
        }
    }
}
