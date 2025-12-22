<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Register extends CI_Controller {

    public function __construct() {
        parent::__construct();
        // pastikan database dimuat sebelum model
        $this->load->database();
        $this->load->helper(['url', 'form']);
        $this->load->model('Sekolah_model');
        $this->load->model('User_model');
        $this->load->library('form_validation');
    }

    public function index() {
        $data = ['title' => 'Daftar Sekolah - Presence.ID'];
        $this->load->view('template/header', $data);
        $this->load->view('auth/register', $data);
        $this->load->view('template/footer');
    }

    public function process() {
        // Validasi input dasar
        $this->form_validation->set_rules('nama_sekolah', 'Nama Sekolah', 'required|min_length[3]');
        $this->form_validation->set_rules('npsn', 'NPSN', 'required|numeric|min_length[8]');
        $this->form_validation->set_rules('username', 'Username', 'required|max_length[50]');
        $this->form_validation->set_rules('alamat', 'Alamat Sekolah', 'required|min_length[5]');
        $this->form_validation->set_rules('email', 'Email', 'required|valid_email');
        $this->form_validation->set_rules('no_telp', 'No Telepon', 'required|numeric|min_length[10]');
        $this->form_validation->set_rules('password', 'Password', 'required|min_length[6]');
        $this->form_validation->set_rules('password_confirm', 'Konfirmasi Password', 'required|matches[password]');

        if ($this->form_validation->run() == FALSE) {
            return $this->index();
        }

        $email = $this->input->post('email');
        // cek duplikat email manual
        if ($this->db->field_exists('email', 'users')) {
            $exists = $this->db->get_where('users', ['email' => $email])->row();
            if ($exists) {
                $this->session->set_flashdata('error', 'Email sudah terdaftar.');
                return redirect('register');
            }
        }

        // ================= DATA SEKOLAH =================
        $schoolData = [
            'nama_sekolah' => $this->input->post('nama_sekolah'),
            'npsn'         => $this->input->post('npsn'),
            'alamat'       => $this->input->post('alamat'),
            'email'        => $this->input->post('email'),
            'no_telp'      => $this->input->post('no_telp'), // ✅ BENAR
        ];

        // Transaksi
        $this->db->trans_start();

        $schoolId = $this->Sekolah_model->insert_school($schoolData);

        if (! $schoolId) {
            $this->db->trans_complete();
            $this->session->set_flashdata('error', 'Gagal menyimpan data sekolah.');
            return redirect('register');
        }

        // ================= DATA USER =================
        $userData = [];

        if ($this->db->field_exists('name', 'users')) {
            $userData['name'] = $this->input->post('nama_sekolah');
        } elseif ($this->db->field_exists('nama', 'users')) {
            $userData['nama'] = $this->input->post('nama_sekolah');
        } elseif ($this->db->field_exists('full_name', 'users')) {
            $userData['full_name'] = $this->input->post('nama_sekolah');
        } elseif ($this->db->field_exists('username', 'users')) {
            $userData['username'] = $this->input->post('username');
        }

        if ($this->db->field_exists('email', 'users')) {
            $userData['email'] = $this->input->post('email');
        }

        // 🔥 PERBAIKAN SATU-SATUNYA ADA DI SINI
        if ($this->db->field_exists('no_telp', 'users')) {
            $userData['no_telp'] = $this->input->post('no_telp');
        } elseif ($this->db->field_exists('phone', 'users')) {
            // ❌ SEBELUMNYA: post('telepon')
            // ✅ SEKARANG:
            $userData['phone'] = $this->input->post('no_telp');
        }

        if ($this->db->field_exists('password', 'users')) {
            $userData['password'] = password_hash(
                $this->input->post('password'),
                PASSWORD_DEFAULT
            );
        } elseif ($this->db->field_exists('passwd', 'users')) {
            $userData['passwd'] = password_hash(
                $this->input->post('password'),
                PASSWORD_DEFAULT
            );
        }

        if ($this->db->field_exists('sekolah_id', 'users')) {
            $userData['sekolah_id'] = $schoolId;
        } elseif ($this->db->field_exists('school', 'users')) {
            $userData['school'] = $schoolId;
        }

        if ($this->db->field_exists('role', 'users')) {
            $userData['role'] = 'admin';
        }
        if ($this->db->field_exists('status', 'users')) {
            $userData['status'] = 'aktif';
        }

        if (empty($userData)) {
            $this->db->trans_complete();
            $this->session->set_flashdata(
                'error',
                'Struktur tabel users tidak sesuai. Periksa kolom tabel users.'
            );
            return redirect('register');
        }

        $insertUser = $this->User_model->insert_user($userData);

        $this->db->trans_complete();

        if ($this->db->trans_status() === FALSE || ! $insertUser) {
            $this->session->set_flashdata(
                'error',
                'Terjadi kesalahan saat membuat akun user.'
            );
            return redirect('register');
        }

        $this->session->set_flashdata(
            'success',
            'Registrasi sekolah berhasil! Akun superadmin telah dibuat. Silakan login.'
        );

        redirect('auth/login');
    }
}
