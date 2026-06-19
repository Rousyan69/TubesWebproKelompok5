<?php
defined('BASEPATH') OR exit('No direct script access allowed');

require_once APPPATH . 'libraries/REST_Controller.php';

class Notifikasi extends REST_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('notifikasi/Notifikasi_model', 'notifikasi_model');
    }

    public function index($id = null) {
        $method = $this->request->method;

        switch ($method) {
            case 'get':
                return $this->get_all();
            case 'put':
                return $this->mark_read();
            case 'delete':
                return $this->remove($id);
            default:
                $this->response(['status' => false, 'message' => 'Method not allowed'], self::HTTP_METHOD_NOT_ALLOWED);
        }
    }

    private function get_all() {
        $user = $this->verify_token();
        $notif = $this->notifikasi_model->get_for_user($user->id, $user->role);
        $this->response(['status' => true, 'data' => $notif]);
    }

    private function mark_read() {
        $user = $this->verify_token();
        $this->notifikasi_model->mark_all_read($user->id, $user->role);
        $this->response(['status' => true, 'message' => 'Semua notifikasi ditandai dibaca']);
    }

    private function remove($id) {
        $user = $this->verify_token();
        if (!$id) {
            $this->response(['status' => false, 'message' => 'ID diperlukan'], self::HTTP_BAD_REQUEST);
        }
        $this->notifikasi_model->delete_notif($id, $user->id, $user->role);
        $this->response(['status' => true, 'message' => 'Notifikasi dihapus']);
    }
}
