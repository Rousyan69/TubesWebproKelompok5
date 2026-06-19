<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Laporan_api extends CI_Controller {

    public function __construct() {
        parent::__construct();
        header('Access-Control-Allow-Origin: *');
        header('Access-Control-Allow-Methods: GET, POST, OPTIONS, PUT, DELETE');
        header('Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With');
        
        if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
            exit();
        }

        $this->load->model('Laporan_model');
    }

    // GET: /api/laporan_api & POST: /api/laporan_api
    public function index() {
        header('Content-Type: application/json');
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $input_data = json_decode(trim(file_get_contents('php://input')), true);
            if ($input_data) {
                $kategori = isset($input_data['kategori']) ? $input_data['kategori'] : '';
                $deskripsi = isset($input_data['deskripsi']) ? $input_data['deskripsi'] : '';
                $lokasi = isset($input_data['lokasi']) ? $input_data['lokasi'] : '';
                $status = isset($input_data['status']) ? $input_data['status'] : 'Menunggu';
            } else {
                $kategori = $this->input->post('kategori');
                $deskripsi = $this->input->post('deskripsi');
                $lokasi = $this->input->post('lokasi');
                $status = $this->input->post('status') ? $this->input->post('status') : 'Menunggu';
            }

            if (empty($kategori) || empty($deskripsi)) {
                http_response_code(400);
                echo json_encode([
                    'status' => 'error',
                    'message' => 'Kategori dan deskripsi wajib diisi'
                ]);
                return;
            }

            $data = [
                'kategori' => $kategori,
                'deskripsi' => $deskripsi,
                'lokasi' => $lokasi,
                'status' => $status
            ];

            $this->Laporan_model->insert($data);

            echo json_encode([
                'status' => 'success',
                'message' => 'Laporan successfully created'
            ]);
            return;
        }

        $laporan = $this->Laporan_model->get_all();

        echo json_encode([
            'status' => 'success',
            'data' => $laporan
        ]);
    }
}
