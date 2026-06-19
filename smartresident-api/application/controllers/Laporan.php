<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Laporan extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Laporan_model');
        $this->load->helper(array('url', 'form'));
        $this->load->library('upload');

        // Cek login
        if (!$this->session->userdata('login_status')) {
            redirect('auth');
        }
    }

    /**
     * Halaman utama manajemen laporan (Read + Form Create)
     */
    public function index()
    {
        $data['title'] = 'Manajemen Laporan';
        $data['active_menu'] = 'laporan';
        $data['user_nama'] = $this->session->userdata('user_nama');
        $data['laporan'] = $this->Laporan_model->get_all();
        $data['edit_data'] = null; // Tidak ada data edit

        $this->load->view('templates/header', $data);
        $this->load->view('laporan/index', $data);
        $this->load->view('templates/footer');
    }

    /**
     * Load data untuk edit (tampil di form yang sama)
     */
    public function edit($id)
    {
        $data['title'] = 'Edit Laporan';
        $data['active_menu'] = 'laporan';
        $data['user_nama'] = $this->session->userdata('user_nama');
        $data['laporan'] = $this->Laporan_model->get_all();
        $data['edit_data'] = $this->Laporan_model->get_by_id($id);

        if (!$data['edit_data']) {
            $this->session->set_flashdata('error', 'Laporan tidak ditemukan!');
            redirect('laporan');
            return;
        }

        $this->load->view('templates/header', $data);
        $this->load->view('laporan/index', $data);
        $this->load->view('templates/footer');
    }

    /**
     * Simpan laporan (Create atau Update + Upload) - Satu tombol "Simpan"
     */
    public function simpan()
    {
        // Validasi form
        $this->form_validation->set_rules('kategori', 'Kategori', 'required');
        $this->form_validation->set_rules('deskripsi', 'Deskripsi', 'required');
        $this->form_validation->set_rules('lokasi', 'Lokasi', 'required');

        if ($this->form_validation->run() === FALSE) {
            $this->session->set_flashdata('error', validation_errors());
            $id = $this->input->post('id');
            if ($id) {
                redirect('laporan/edit/' . $id);
            } else {
                redirect('laporan');
            }
            return;
        }

        $id = $this->input->post('id'); // Hidden field: kosong = create, berisi = update

        $data = array(
            'kategori'  => $this->input->post('kategori'),
            'deskripsi' => $this->input->post('deskripsi'),
            'lokasi'    => $this->input->post('lokasi'),
            'status'    => $this->input->post('status') ? $this->input->post('status') : 'Menunggu'
        );

        // Handle upload foto
        if (!empty($_FILES['foto']['name'])) {
            $upload_result = $this->_upload_foto();

            if ($upload_result['status']) {
                // Jika update, hapus foto lama
                if ($id) {
                    $old_laporan = $this->Laporan_model->get_by_id($id);
                    if ($old_laporan && $old_laporan->foto) {
                        $old_path = './uploads/laporan/' . $old_laporan->foto;
                        if (file_exists($old_path)) {
                            unlink($old_path);
                        }
                    }
                }
                $data['foto'] = $upload_result['file_name'];
            } else {
                $this->session->set_flashdata('error', 'Upload gagal: ' . $upload_result['error']);
                if ($id) {
                    redirect('laporan/edit/' . $id);
                } else {
                    redirect('laporan');
                }
                return;
            }
        }

        // Create atau Update
        if ($id) {
            // UPDATE
            $result = $this->Laporan_model->update($id, $data);
            if ($result) {
                $this->session->set_flashdata('success', 'Laporan berhasil diupdate!');
            } else {
                $this->session->set_flashdata('error', 'Gagal mengupdate laporan!');
            }
        } else {
            // CREATE
            $result = $this->Laporan_model->insert($data);
            if ($result) {
                $this->session->set_flashdata('success', 'Laporan berhasil ditambahkan!');
            } else {
                $this->session->set_flashdata('error', 'Gagal menambahkan laporan!');
            }
        }

        redirect('laporan');
    }

    /**
     * Hapus laporan (Delete)
     */
    public function hapus($id)
    {
        $laporan = $this->Laporan_model->get_by_id($id);

        if (!$laporan) {
            $this->session->set_flashdata('error', 'Laporan tidak ditemukan!');
            redirect('laporan');
            return;
        }

        // Hapus file foto jika ada
        if ($laporan->foto) {
            $foto_path = './uploads/laporan/' . $laporan->foto;
            if (file_exists($foto_path)) {
                unlink($foto_path);
            }
        }

        $result = $this->Laporan_model->delete($id);

        if ($result) {
            $this->session->set_flashdata('success', 'Laporan berhasil dihapus!');
        } else {
            $this->session->set_flashdata('error', 'Gagal menghapus laporan!');
        }

        redirect('laporan');
    }

    /**
     * Private method: Upload foto laporan
     */
    private function _upload_foto()
    {
        $upload_path = './uploads/laporan/';

        // Buat folder jika belum ada
        if (!is_dir($upload_path)) {
            mkdir($upload_path, 0777, true);
        }

        // Sanitize nama file
        $original_name = $_FILES['foto']['name'];
        $sanitized_name = preg_replace('/[^A-Za-z0-9._-]/', '_', $original_name);
        $file_name = time() . '_' . $sanitized_name;

        $config['upload_path']   = $upload_path;
        $config['allowed_types'] = 'jpg|jpeg|png|gif';
        $config['max_size']      = 2048; // 2MB
        $config['file_name']     = $file_name;
        $config['overwrite']     = FALSE;

        $this->upload->initialize($config);

        if ($this->upload->do_upload('foto')) {
            $upload_data = $this->upload->data();
            return array(
                'status'    => TRUE,
                'file_name' => $upload_data['file_name']
            );
        } else {
            return array(
                'status' => FALSE,
                'error'  => $this->upload->display_errors('', '')
            );
        }
    }
}
