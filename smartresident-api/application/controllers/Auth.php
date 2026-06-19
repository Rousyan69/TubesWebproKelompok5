<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('User_model');
        $this->load->helper(array('url', 'form'));
    }

    /**
     * Halaman Login (default)
     */
    public function index()
    {
        // Jika sudah login, redirect ke dashboard
        if ($this->session->userdata('login_status')) {
            redirect('dashboard');
        }
        $this->load->view('auth/login');
    }

    /**
     * Proses Login
     */
    public function login()
    {
        $this->form_validation->set_rules('email', 'Email', 'required|valid_email');
        $this->form_validation->set_rules('password', 'Password', 'required');

        if ($this->form_validation->run() === FALSE) {
            $this->load->view('auth/login');
            return;
        }

        $email = $this->input->post('email');
        $password = $this->input->post('password');

        $user = $this->User_model->get_by_email($email);

        if ($user && password_verify($password, $user->password)) {
            // Set session
            $session_data = array(
                'user_id'      => $user->id,
                'user_nama'    => $user->nama,
                'user_email'   => $user->email,
                'login_status' => TRUE
            );
            $this->session->set_userdata($session_data);
            redirect('dashboard');
        } else {
            $this->session->set_flashdata('error', 'Email atau password salah!');
            redirect('auth');
        }
    }

    /**
     * Halaman & Proses Register
     */
    public function register()
    {
        // Jika sudah login, redirect ke dashboard
        if ($this->session->userdata('login_status')) {
            redirect('dashboard');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->form_validation->set_rules('nama', 'Nama', 'required|max_length[100]');
            $this->form_validation->set_rules('email', 'Email', 'required|valid_email|max_length[100]|is_unique[users.email]',
                array('is_unique' => 'Email ini sudah terdaftar!')
            );
            $this->form_validation->set_rules('password', 'Password', 'required|min_length[6]');

            if ($this->form_validation->run() === FALSE) {
                $this->load->view('auth/register');
                return;
            }

            $email = $this->input->post('email');

            $data = array(
                'nama'     => $this->input->post('nama'),
                'email'    => $email,
                'password' => password_hash($this->input->post('password'), PASSWORD_DEFAULT)
            );

            if ($this->User_model->insert($data)) {
                $this->session->set_flashdata('success', 'Registrasi berhasil! Silakan login.');
                redirect('auth');
            } else {
                $this->session->set_flashdata('error', 'Gagal mendaftar. Coba lagi.');
                redirect('auth/register');
            }
        } else {
            $this->load->view('auth/register');
        }
    }

    /**
     * Logout
     */
    public function logout()
    {
        $this->session->sess_destroy();
        redirect('auth');
    }
}
