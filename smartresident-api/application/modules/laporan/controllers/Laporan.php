<?php
defined('BASEPATH') OR exit('No direct script access allowed');

require_once APPPATH . 'libraries/REST_Controller.php';

class Laporan extends REST_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('laporan/Laporan_model', 'laporan_model');
    }

    /**
     * Main router
     */
    public function index($id = null) {
        $method = $this->request->method;

        switch ($method) {
            case 'get':
                if ($id) {
                    return $this->get_one($id);
                }
                return $this->get_all();
            case 'post':
                return $this->create();
            case 'put':
                return $this->update($id);
            case 'delete':
                return $this->remove($id);
            default:
                $this->response(['status' => false, 'message' => 'Method not allowed'], self::HTTP_METHOD_NOT_ALLOWED);
        }
    }

    /**
     * GET /api/laporan
     */
    private function get_all() {
        $user = $this->verify_token();

        $status = $this->input_get('status');
        $kategori = $this->input_get('kategori');

        if ($user->role === 'warga') {
            $data = $this->laporan_model->get_by_user($user->id, $status, $kategori);
        } else {
            $data = $this->laporan_model->get_all($status, $kategori);
        }

        $this->response([
            'status' => true,
            'data' => $data
        ]);
    }

    /**
     * GET /api/laporan/:id
     */
    private function get_one($id) {
        $user = $this->verify_token();

        $laporan = $this->laporan_model->get_by_id($id);

        if (!$laporan) {
            $this->response([
                'status' => false,
                'message' => 'Laporan tidak ditemukan'
            ], self::HTTP_NOT_FOUND);
        }

        // Get status history
        $laporan->status_history = $this->laporan_model->get_status_history($id);

        $this->response([
            'status' => true,
            'data' => $laporan
        ]);
    }

    /**
     * POST /api/laporan
     */
    private function create() {
        $user = $this->require_role(['warga']);

        $kategori  = $this->input_post('kategori');
        $deskripsi = $this->input_post('deskripsi');
        $lokasi    = $this->input_post('lokasi');
        $foto      = $this->input_post('foto'); // base64 or URL

        if (empty($kategori) || empty($deskripsi)) {
            $this->response([
                'status' => false,
                'message' => 'Kategori dan deskripsi wajib diisi'
            ], self::HTTP_BAD_REQUEST);
        }

        // Handle file upload
        $foto_path = null;
        if (!empty($_FILES['foto'])) {
            $foto_path = $this->_upload_foto();
        } elseif (!empty($foto)) {
            $foto_path = $foto;
        }

        $data = [
            'user_id'   => $user->id,
            'kategori'  => $kategori,
            'deskripsi' => $deskripsi,
            'lokasi'    => $lokasi,
            'foto'      => $foto_path,
            'status'    => 'Dikirim'
        ];

        $id = $this->laporan_model->create($data);

        if ($id) {
            // Add status history
            $this->laporan_model->add_status_history($id, 'Dikirim', $user->id);

            // Add notification for admin
            $this->load->model('laporan/Laporan_model');
            $this->db->insert('notifikasi', [
                'role'      => 'admin',
                'pesan'     => "Laporan baru: $kategori",
                'report_id' => $id
            ]);

            $this->response([
                'status'  => true,
                'message' => 'Laporan berhasil dibuat',
                'data'    => ['id' => $id]
            ], self::HTTP_CREATED);
        }

        $this->response([
            'status' => false,
            'message' => 'Gagal membuat laporan'
        ], self::HTTP_INTERNAL_ERROR);
    }

    /**
     * PUT /api/laporan/:id
     */
    private function update($id) {
        $user = $this->require_role(['admin', 'petugas']);

        if (!$id) {
            $this->response(['status' => false, 'message' => 'ID diperlukan'], self::HTTP_BAD_REQUEST);
        }

        $laporan = $this->laporan_model->get_by_id($id);
        if (!$laporan) {
            $this->response(['status' => false, 'message' => 'Laporan tidak ditemukan'], self::HTTP_NOT_FOUND);
        }

        $new_status = $this->input_post('status');
        $assigned_to = $this->input_post('assigned_to');

        $update_data = [];
        if (!empty($new_status)) {
            $update_data['status'] = $new_status;
            // Add history
            $this->laporan_model->add_status_history($id, $new_status, $user->id);

            // Notify warga
            $this->db->insert('notifikasi', [
                'user_id'   => $laporan->user_id,
                'role'      => 'warga',
                'pesan'     => "Laporan '{$laporan->kategori}' status: $new_status",
                'report_id' => $id
            ]);
        }
        if ($assigned_to !== null) {
            $update_data['assigned_to'] = $assigned_to;
        }

        if (empty($update_data)) {
            $this->response(['status' => false, 'message' => 'Tidak ada data yang diupdate'], self::HTTP_BAD_REQUEST);
        }

        $this->laporan_model->update($id, $update_data);

        $this->response([
            'status'  => true,
            'message' => 'Laporan berhasil diupdate'
        ]);
    }

    /**
     * DELETE /api/laporan/:id
     */


    /**
     * DELETE /api/laporan/:id
     */
    private function remove($id) {
        $user = $this->verify_token();

        if (!$id) {
            $this->response(['status' => false, 'message' => 'ID diperlukan'], self::HTTP_BAD_REQUEST);
        }

        $laporan = $this->laporan_model->get_by_id($id);
        if (!$laporan) {
            $this->response(['status' => false, 'message' => 'Laporan tidak ditemukan'], self::HTTP_NOT_FOUND);
        }

        // Check ownership or admin role
        if ($user->role !== 'admin' && $laporan->user_id != $user->id) {
            $this->response(['status' => false, 'message' => 'Unauthorized'], self::HTTP_FORBIDDEN);
        }

        $this->laporan_model->delete($id);

        $this->response([
            'status'  => true,
            'message' => 'Laporan berhasil dihapus'
        ]);
    }
    private function _upload_foto() {
        $upload_path = FCPATH . 'uploads/laporan/';
        if (!is_dir($upload_path)) {
            mkdir($upload_path, 0777, true);
        }

        $config['upload_path']   = $upload_path;
        $config['allowed_types'] = 'gif|jpg|jpeg|png|webp';
        $config['max_size']      = 5120; // 5MB
        $config['encrypt_name']  = TRUE;

        $this->load->library('upload', $config);

        if ($this->upload->do_upload('foto')) {
            $data = $this->upload->data();
            return 'uploads/laporan/' . $data['file_name'];
        }

        return null;
    }
}
