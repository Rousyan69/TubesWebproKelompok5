<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Statistik_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        $this->load->database();
    }

    public function get_dashboard_counts() {
        $total = $this->db->count_all('laporan');
        $dikirim = $this->db->where('status', 'Dikirim')->count_all_results('laporan');
        $diproses = $this->db->where('status', 'Diproses')->count_all_results('laporan');
        $selesai = $this->db->where('status', 'Selesai')->count_all_results('laporan');

        return [
            'total' => $total,
            'dikirim' => $dikirim,
            'diproses' => $diproses,
            'selesai' => $selesai
        ];
    }

    public function get_laporan_by_kategori() {
        $this->db->select('kategori, COUNT(*) as jumlah');
        $this->db->group_by('kategori');
        return $this->db->get('laporan')->result();
    }

    public function get_insight() {
        // Find longest description report
        $this->db->select('deskripsi');
        $this->db->order_by('LENGTH(deskripsi)', 'DESC');
        $this->db->limit(1);
        $res = $this->db->get('laporan')->row();
        return $res ? $res->deskripsi : null;
    }
}
