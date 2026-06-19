<?php
defined('BASEPATH') OR exit('No direct script access allowed');

require_once APPPATH . 'libraries/REST_Controller.php';

class Auth extends REST_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('auth/Auth_model', 'auth_model');
        $this->load->library('JWT_Helper');
    }

    /**
     * POST /api/auth/register
     */
    public function register_post() {
        if ($this->request->method !== 'post') {
            $this->response(['status' => false, 'message' => 'Method not allowed'], self::HTTP_METHOD_NOT_ALLOWED);
        }

        $nama     = trim($this->input_post('nama'));
        $email    = trim(strtolower($this->input_post('email')));
        $password = $this->input_post('password');
        $phone    = trim($this->input_post('phone'));

        // Validation
        if (empty($nama) || empty($email) || empty($password)) {
            $this->response([
                'status' => false,
                'message' => 'Nama, email, dan password wajib diisi'
            ], self::HTTP_BAD_REQUEST);
        }

        if (strlen($password) < 6) {
            $this->response([
                'status' => false,
                'message' => 'Password minimal 6 karakter'
            ], self::HTTP_BAD_REQUEST);
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->response([
                'status' => false,
                'message' => 'Format email tidak valid'
            ], self::HTTP_BAD_REQUEST);
        }

        // Check existing
        if ($this->auth_model->get_user_by_email($email)) {
            $this->response([
                'status' => false,
                'message' => 'Email sudah terdaftar'
            ], self::HTTP_BAD_REQUEST);
        }

        $user_data = [
            'nama'     => $nama,
            'email'    => $email,
            'password' => password_hash($password, PASSWORD_BCRYPT),
            'role'     => 'warga',
            'phone'    => $phone
        ];

        $user_id = $this->auth_model->register($user_data);

        if ($user_id) {
            $this->response([
                'status' => true,
                'message' => 'Registrasi berhasil',
                'data' => ['id' => $user_id]
            ], self::HTTP_CREATED);
        } else {
            $this->response([
                'status' => false,
                'message' => 'Registrasi gagal'
            ], self::HTTP_INTERNAL_ERROR);
        }
    }

    /**
     * POST /api/auth/login
     */
    public function login_post() {
        if ($this->request->method !== 'post') {
            $this->response(['status' => false, 'message' => 'Method not allowed'], self::HTTP_METHOD_NOT_ALLOWED);
        }

        $email    = trim(strtolower($this->input_post('email')));
        $password = $this->input_post('password');

        if (empty($email) || empty($password)) {
            $this->response([
                'status' => false,
                'message' => 'Email dan password wajib diisi'
            ], self::HTTP_BAD_REQUEST);
        }

        $user = $this->auth_model->get_user_by_email($email);

        if (!$user || !password_verify($password, $user->password)) {
            // Fallback: check plain text for demo accounts
            if (!$user || $user->password !== $password) {
                $this->response([
                    'status' => false,
                    'message' => 'Email atau password salah'
                ], self::HTTP_UNAUTHORIZED);
            }
        }

        // Generate JWT
        $token_data = (object)[
            'id'    => $user->id,
            'nama'  => $user->nama,
            'email' => $user->email,
            'role'  => $user->role
        ];

        $token = $this->jwt_helper->encode($token_data);

        $this->response([
            'status' => true,
            'message' => 'Login berhasil',
            'data' => [
                'token' => $token,
                'user' => [
                    'id'    => (int)$user->id,
                    'nama'  => $user->nama,
                    'email' => $user->email,
                    'role'  => $user->role,
                    'phone' => $user->phone
                ]
            ]
        ]);
    }

    /**
     * GET /api/auth/me
     */
    public function me_get() {
        $user_data = $this->verify_token();

        $user = $this->auth_model->get_user_by_id($user_data->id);

        if (!$user) {
            $this->response([
                'status' => false,
                'message' => 'User tidak ditemukan'
            ], self::HTTP_NOT_FOUND);
        }

        $this->response([
            'status' => true,
            'data' => [
                'id'    => (int)$user->id,
                'nama'  => $user->nama,
                'email' => $user->email,
                'role'  => $user->role,
                'phone' => $user->phone
            ]
        ]);
    }

    /**
     * Route handler — maps HTTP methods
     */
    public function index() {
        $method = $this->request->method;
        $action = $this->uri->segment(3); // register, login, me

        if ($action === 'register' && $method === 'post') {
            return $this->register_post();
        } elseif ($action === 'login' && $method === 'post') {
            return $this->login_post();
        } elseif ($action === 'me' && $method === 'get') {
            return $this->me_get();
        }

        $this->response([
            'status' => false,
            'message' => 'Endpoint tidak ditemukan',
            'debug_method' => $method,
            'debug_action' => $action,
            'debug_segment1' => $this->uri->segment(1),
            'debug_segment2' => $this->uri->segment(2),
            'debug_segment3' => $this->uri->segment(3),
            'debug_rsegment1' => $this->uri->rsegment(1),
            'debug_rsegment2' => $this->uri->rsegment(2),
            'debug_rsegment3' => $this->uri->rsegment(3),
            'debug_rsegment4' => $this->uri->rsegment(4)
        ], self::HTTP_NOT_FOUND);
    }
}
