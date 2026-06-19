<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        $this->load->database();
    }

    public function login($email, $password) {
        $this->db->where('email', $email);
        $query = $this->db->get('users');
        $user = $query->row_array();

        if ($user) {
            // Verifikasi password (menggunakan password_verify jika hash dari Laravel/PHP standard)
            if (password_verify($password, $user['password'])) {
                // Jangan kembalikan password
                unset($user['password']);
                return $user;
            }
        }
        return false;
    }

    public function get_all() {
        $this->db->select('id, nama, email, role, created_at');
        return $this->db->get('users')->result_array();
    }

    public function get_by_email($email) {
        return $this->db->get_where('users', ['email' => $email])->row();
    }

    public function insert($data) {
        return $this->db->insert('users', $data);
    }
}
