<?php
defined('BASEPATH') OR exit('No direct script access allowed');

require_once APPPATH . 'libraries/REST_Controller.php';

class Fasilitas extends REST_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('fasilitas/Fasilitas_model', 'fasilitas_model');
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
     * GET /api/fasilitas
     */
    private function get_all() {
        $this->verify_token();
        $data = $this->fasilitas_model->get_all();
        $this->response([
            'status' => true,
            'data' => $data
        ]);
    }

    /**
     * GET /api/fasilitas/:id
     */
    private function get_one($id) {
        $this->verify_token();
        $fasilitas = $this->fasilitas_model->get_by_id($id);

        if (!$fasilitas) {
            $this->response([
                'status' => false,
                'message' => 'Fasilitas tidak ditemukan'
            ], self::HTTP_NOT_FOUND);
        }

        $this->response([
            'status' => true,
            'data' => $fasilitas
        ]);
    }

    /**
     * POST /api/fasilitas
     */
    private function create() {
        $this->require_role(['admin']);

        $nama = $this->input_post('nama');
        $kategori = $this->input_post('kategori');
        $kondisi = $this->input_post('kondisi');
        $lokasi = $this->input_post('lokasi');
        $foto = $this->input_post('foto');

        if (empty($nama) || empty($kategori) || empty($kondisi)) {
            $this->response([
                'status' => false,
                'message' => 'Nama, kategori, dan kondisi wajib diisi'
            ], self::HTTP_BAD_REQUEST);
        }

        // Handle file upload if any
        $foto_path = null;
        if (!empty($_FILES['foto'])) {
            $foto_path = $this->_upload_foto();
        } elseif (!empty($foto)) {
            $foto_path = $foto;
        }

        $data = [
            'nama' => $nama,
            'kategori' => $kategori,
            'kondisi' => $kondisi,
            'lokasi' => $lokasi,
            'foto' => $foto_path
        ];

        $id = $this->fasilitas_model->create($data);

        if ($id) {
            $this->response([
                'status' => true,
                'message' => 'Fasilitas berhasil dibuat',
                'data' => ['id' => $id]
            ], self::HTTP_CREATED);
        }

        $this->response([
            'status' => false,
            'message' => 'Gagal membuat fasilitas'
        ], self::HTTP_INTERNAL_ERROR);
    }

    /**
     * PUT /api/fasilitas/:id
     */
    private function update($id) {
        $this->require_role(['admin']);

        if (!$id) {
            $this->response(['status' => false, 'message' => 'ID diperlukan'], self::HTTP_BAD_REQUEST);
        }

        $fasilitas = $this->fasilitas_model->get_by_id($id);
        if (!$fasilitas) {
            $this->response(['status' => false, 'message' => 'Fasilitas tidak ditemukan'], self::HTTP_NOT_FOUND);
        }

        $nama = $this->input_post('nama');
        $kategori = $this->input_post('kategori');
        $kondisi = $this->input_post('kondisi');
        $lokasi = $this->input_post('lokasi');

        $update_data = [];
        if (!empty($nama)) $update_data['nama'] = $nama;
        if (!empty($kategori)) $update_data['kategori'] = $kategori;
        if (!empty($kondisi)) $update_data['kondisi'] = $kondisi;
        if (!empty($lokasi)) $update_data['lokasi'] = $lokasi;

        if (!empty($_FILES['foto'])) {
            $foto_path = $this->_upload_foto();
            if ($foto_path) {
                $update_data['foto'] = $foto_path;
            }
        }

        if (empty($update_data)) {
            $this->response(['status' => false, 'message' => 'Tidak ada data yang diupdate'], self::HTTP_BAD_REQUEST);
        }

        $this->fasilitas_model->update($id, $update_data);

        $this->response([
            'status' => true,
            'message' => 'Fasilitas berhasil diupdate'
        ]);
    }

    /**
     * DELETE /api/fasilitas/:id
     */
    private function remove($id) {
        $this->require_role(['admin']);

        if (!$id) {
            $this->response(['status' => false, 'message' => 'ID diperlukan'], self::HTTP_BAD_REQUEST);
        }

        $fasilitas = $this->fasilitas_model->get_by_id($id);
        if (!$fasilitas) {
            $this->response(['status' => false, 'message' => 'Fasilitas tidak ditemukan'], self::HTTP_NOT_FOUND);
        }

        $this->fasilitas_model->delete($id);

        $this->response([
            'status' => true,
            'message' => 'Fasilitas berhasil dihapus'
        ]);
    }

    private function _upload_foto() {
        $upload_path = FCPATH . 'uploads/fasilitas/';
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
            return 'uploads/fasilitas/' . $data['file_name'];
        }

        return null;
    }
}
