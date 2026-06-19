<?php
defined('BASEPATH') OR exit('No direct script access allowed');

require_once APPPATH . 'libraries/REST_Controller.php';

class User extends REST_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('user/User_model', 'user_model');
    }

    public function index($id = null) {
        $method = $this->request->method;

        switch ($method) {
            case 'get':
                if ($id) {
                    return $this->get_one($id);
                }
                return $this->get_all();
            case 'put':
                return $this->update($id);
            case 'delete':
                return $this->remove($id);
            default:
                $this->response(['status' => false, 'message' => 'Method not allowed'], self::HTTP_METHOD_NOT_ALLOWED);
        }
    }

    private function get_all() {
        $this->require_role(['admin']);
        $users = $this->user_model->get_all();
        $this->response(['status' => true, 'data' => $users]);
    }

    private function get_one($id) {
        $user = $this->verify_token();
        
        // Non-admin can only see their own profile
        if ($user->role !== 'admin' && $user->id != $id) {
            $this->response(['status' => false, 'message' => 'Unauthorized'], self::HTTP_FORBIDDEN);
        }

        $profile = $this->user_model->get_by_id($id);
        if (!$profile) {
            $this->response(['status' => false, 'message' => 'User tidak ditemukan'], self::HTTP_NOT_FOUND);
        }

        $this->response(['status' => true, 'data' => $profile]);
    }

    private function update($id) {
        $user = $this->verify_token();

        if ($user->role !== 'admin' && $user->id != $id) {
            $this->response(['status' => false, 'message' => 'Unauthorized'], self::HTTP_FORBIDDEN);
        }

        $nama = $this->input_post('nama');
        $phone = $this->input_post('phone');
        $role = $this->input_post('role'); // Only admin can update role

        $update_data = [];
        if (!empty($nama)) $update_data['nama'] = $nama;
        if ($phone !== null) $update_data['phone'] = $phone;

        if ($user->role === 'admin' && !empty($role)) {
            $update_data['role'] = $role;
        }

        // Handle avatar upload
        if (!empty($_FILES['avatar'])) {
            $avatar_path = $this->_upload_avatar();
            if ($avatar_path) {
                $update_data['avatar'] = $avatar_path;
            }
        }

        if (empty($update_data)) {
            $this->response(['status' => false, 'message' => 'Tidak ada data yang diupdate'], self::HTTP_BAD_REQUEST);
        }

        $this->user_model->update($id, $update_data);

        $this->response([
            'status' => true,
            'message' => 'Profil berhasil diupdate'
        ]);
    }

    private function remove($id) {
        $this->require_role(['admin']);
        $this->user_model->delete($id);
        $this->response(['status' => true, 'message' => 'User berhasil dihapus']);
    }

    private function _upload_avatar() {
        $upload_path = FCPATH . 'uploads/avatar/';
        if (!is_dir($upload_path)) {
            mkdir($upload_path, 0777, true);
        }

        $config['upload_path']   = $upload_path;
        $config['allowed_types'] = 'gif|jpg|jpeg|png|webp';
        $config['max_size']      = 2048; // 2MB
        $config['encrypt_name']  = TRUE;

        $this->load->library('upload', $config);

        if ($this->upload->do_upload('avatar')) {
            $data = $this->upload->data();
            return 'uploads/avatar/' . $data['file_name'];
        }

        return null;
    }
}
