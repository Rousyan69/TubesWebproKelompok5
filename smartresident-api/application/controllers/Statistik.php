<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Statistik extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Laporan_model');
        $this->load->helper(array('url', 'form'));

        // Cek login
        if (!$this->session->userdata('login_status')) {
            redirect('auth');
        }
    }

    /**
     * Halaman Statistik Grafik
     */
    public function index()
    {
        $data['title'] = 'Statistik Grafik';
        $data['active_menu'] = 'statistik';
        $data['user_nama'] = $this->session->userdata('user_nama');

        // Data untuk Chart.js
        $data['data_menunggu'] = $this->Laporan_model->count_by_status('Menunggu');
        $data['data_diproses'] = $this->Laporan_model->count_by_status('Diproses');
        $data['data_selesai']  = $this->Laporan_model->count_by_status('Selesai');

        $this->load->view('templates/header', $data);
        $this->load->view('statistik/index', $data);
        $this->load->view('templates/footer');
    }
}
