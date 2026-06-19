<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Laporan_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        $this->load->database();
    }

    public function get_all() {
        $this->db->order_by('id', 'DESC');
        return $this->db->get('laporan')->result_array();
    }

    public function insert($data) {
        return $this->db->insert('laporan', $data);
    }
}
