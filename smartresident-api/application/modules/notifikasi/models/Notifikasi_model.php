<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Notifikasi_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        $this->load->database();
    }

    public function get_for_user($user_id, $role) {
        $this->db->group_start();
        $this->db->where('user_id', $user_id);
        $this->db->or_where('role', $role);
        $this->db->or_group_start();
        $this->db->where('user_id IS NULL', null, false);
        $this->db->where('role IS NULL', null, false);
        $this->db->group_end();
        $this->db->group_end();
        
        $this->db->order_by('created_at', 'DESC');
        return $this->db->get('notifikasi')->result();
    }

    public function mark_all_read($user_id, $role) {
        $this->db->group_start();
        $this->db->where('user_id', $user_id);
        $this->db->or_where('role', $role);
        $this->db->group_end();
        
        return $this->db->update('notifikasi', ['is_read' => 1]);
    }

    public function delete_notif($id, $user_id, $role) {
        $this->db->where('id', $id);
        $this->db->group_start();
        $this->db->where('user_id', $user_id);
        $this->db->or_where('role', $role);
        $this->db->group_end();
        return $this->db->delete('notifikasi');
    }
}
