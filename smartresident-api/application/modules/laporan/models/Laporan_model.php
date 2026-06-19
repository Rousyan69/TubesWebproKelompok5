<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Laporan_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        $this->load->database();
    }

    public function get_all($status = null, $kategori = null) {
        $this->db->select('l.*, u.nama as nama_pelapor, p.nama as nama_petugas');
        $this->db->from('laporan l');
        $this->db->join('users u', 'l.user_id = u.id', 'left');
        $this->db->join('users p', 'l.assigned_to = p.id', 'left');
        
        if ($status) {
            $this->db->where('l.status', $status);
        }
        if ($kategori) {
            $this->db->where('l.kategori', $kategori);
        }
        
        $this->db->order_by('l.created_at', 'DESC');
        return $this->db->get()->result();
    }

    public function get_by_user($user_id, $status = null, $kategori = null) {
        $this->db->select('l.*, u.nama as nama_pelapor, p.nama as nama_petugas');
        $this->db->from('laporan l');
        $this->db->join('users u', 'l.user_id = u.id', 'left');
        $this->db->join('users p', 'l.assigned_to = p.id', 'left');
        $this->db->where('l.user_id', $user_id);

        if ($status) {
            $this->db->where('l.status', $status);
        }
        if ($kategori) {
            $this->db->where('l.kategori', $kategori);
        }

        $this->db->order_by('l.created_at', 'DESC');
        return $this->db->get()->result();
    }

    public function get_by_id($id) {
        $this->db->select('l.*, u.nama as nama_pelapor, p.nama as nama_petugas');
        $this->db->from('laporan l');
        $this->db->join('users u', 'l.user_id = u.id', 'left');
        $this->db->join('users p', 'l.assigned_to = p.id', 'left');
        $this->db->where('l.id', $id);
        return $this->db->get()->row();
    }

    public function create($data) {
        $this->db->insert('laporan', $data);
        return $this->db->insert_id();
    }

    public function update($id, $data) {
        $this->db->where('id', $id);
        return $this->db->update('laporan', $data);
    }

    public function delete($id) {
        $this->db->where('id', $id);
        return $this->db->delete('laporan');
    }

    public function get_status_history($laporan_id) {
        $this->db->select('sh.*, u.nama as nama_petugas');
        $this->db->from('status_history sh');
        $this->db->join('users u', 'sh.changed_by = u.id', 'left');
        $this->db->where('sh.laporan_id', $laporan_id);
        $this->db->order_by('sh.waktu', 'ASC');
        return $this->db->get()->result();
    }

    public function add_status_history($laporan_id, $status, $changed_by) {
        $data = [
            'laporan_id' => $laporan_id,
            'status' => $status,
            'changed_by' => $changed_by
        ];
        return $this->db->insert('status_history', $data);
    }
}
