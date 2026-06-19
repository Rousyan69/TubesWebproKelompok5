<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Users_api extends CI_Controller {

    public function __construct() {
        parent::__construct();
    }

    // GET: /api/users_api
    public function index() {
        header('Content-Type: application/json');
        
        // Mock data
        $users = [
            ['id' => 1, 'name' => 'Admin User', 'role' => 'admin'],
            ['id' => 2, 'name' => 'Resident 1', 'role' => 'resident'],
        ];

        echo json_encode([
            'status' => 'success',
            'data' => $users
        ]);
    }
}
