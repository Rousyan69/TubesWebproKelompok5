<?php
defined('BASEPATH') OR exit('No direct script access allowed');

require_once APPPATH . 'libraries/REST_Controller.php';

class Statistik extends REST_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('statistik/Statistik_model', 'statistik_model');
    }

    public function index() {
        $this->require_role(['admin']);
        
        $counts = $this->statistik_model->get_dashboard_counts();
        $kategori = $this->statistik_model->get_laporan_by_kategori();
        $longest_description = $this->statistik_model->get_insight();

        $this->response([
            'status' => true,
            'data' => [
                'counts' => $counts,
                'kategori' => $kategori,
                'insight' => [
                    'longest_description' => $longest_description
                ]
            ]
        ]);
    }
}
