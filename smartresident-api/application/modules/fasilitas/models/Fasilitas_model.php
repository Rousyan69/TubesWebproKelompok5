<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Fasilitas_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        $this->load->database();
    }

    public function get_all() {
        $this->db->order_by('created_at', 'DESC');
        return $this->db->get('fasilitas')->result();
    }

    public function get_by_id($id) {
        return $this->db->get_where('fasilitas', ['id' => $id])->row();
    }

    public function create($data) {
        $this->db->insert('fasilitas', $data);
        return $this->db->insert_id();
    }

    public function update($id, $data) {
        $this->db->where('id', $id);
        return $this->db->update('fasilitas', $data);
    }

    public function delete($id) {
        $this->db->where('id', $id);
        return $this->db->delete('fasilitas');
    }
}
