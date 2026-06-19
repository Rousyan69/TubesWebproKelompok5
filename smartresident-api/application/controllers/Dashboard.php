<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Laporan_model');
        $this->load->helper(array('url', 'form'));

        // Cek login - hanya bisa diakses setelah login
        if (!$this->session->userdata('login_status')) {
            redirect('auth');
        }
    }

    /**
     * Halaman Dashboard dengan statistik
     */
    public function index()
    {
        $data['title'] = 'Dashboard';
        $data['active_menu'] = 'dashboard';
        $data['user_nama'] = $this->session->userdata('user_nama');

        // Statistik laporan
        $data['total_laporan']    = $this->Laporan_model->count_all();
        $data['laporan_menunggu'] = $this->Laporan_model->count_by_status('Menunggu');
        $data['laporan_diproses'] = $this->Laporan_model->count_by_status('Diproses');
        $data['laporan_selesai']  = $this->Laporan_model->count_by_status('Selesai');

        $this->load->view('templates/header', $data);
        $this->load->view('dashboard/index', $data);
        $this->load->view('templates/footer');
    }
}
