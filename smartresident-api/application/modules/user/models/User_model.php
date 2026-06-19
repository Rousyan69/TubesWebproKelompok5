<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        $this->load->database();
    }

    public function get_all() {
        $this->db->select('id, nama, email, role, phone, avatar, created_at');
        return $this->db->get('users')->result();
    }

    public function get_by_id($id) {
        $this->db->select('id, nama, email, role, phone, avatar, created_at');
        return $this->db->get_where('users', ['id' => $id])->row();
    }

    public function update($id, $data) {
        $this->db->where('id', $id);
        return $this->db->update('users', $data);
    }

    public function delete($id) {
        $this->db->where('id', $id);
        return $this->db->delete('users');
    }
}
