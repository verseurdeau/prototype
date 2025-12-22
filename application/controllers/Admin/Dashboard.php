<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model(['User_model', 'Sekolah_model', 'Guru_model']);
        $this->load->library(['session','form_validation']);
        $this->load->helper(['url','security']);
        $this->load->database();
    }

    public function index()
    {
        // jika request POST => proses login
        if ($this->input->server('REQUEST_METHOD') === 'POST') {
            $this->form_validation->set_rules('username','Username','trim|required');
            $this->form_validation->set_rules('password','Password','trim|required');
            $this->form_validation->set_rules('role','Role','trim|required');

            if ($this->form_validation->run() === FALSE) {
                $this->session->set_flashdata('error','Isi semua field.');
                redirect('auth/login');
            }

            $username = $this->input->post('username', TRUE);
            $password = $this->input->post('password', TRUE);
            $role     = $this->input->post('role', TRUE);

            $user = $this->User_model->get_by_username($username);
            if (!$user) {
                $this->session->set_flashdata('error','Username atau password salah.');
                redirect('auth/login');
            }

            $stored = $user->password;
            $pass_ok = false;

            if (password_verify($password, $stored)) {
                $pass_ok = true;
            } else {
                if (md5($password) === $stored) {
                    $pass_ok = true;
                    // optional: rehash and save with password_hash
                }
            }

            if (! $pass_ok) {
                $this->session->set_flashdata('error','Username atau password salah.');
                redirect('auth/login');
            }

            if ($user->role !== $role) {
                $this->session->set_flashdata('error','Role tidak sesuai.');
                redirect('auth/login');
            }

            $this->session->set_userdata([
                'logged_in'  => true,
                'id'         => $user->id,
                'username'   => $user->username,
                'role'       => $user->role,
                'sekolah_id' => $user->sekolah_id
            ]);

            // redirect berdasarkan role
            switch ($user->role) {
                case 'admin':
                    redirect('admin/dashboard');
                case 'guru':
                    redirect('guru/dashboard');
                case 'siswa':
                    redirect('siswa/dashboard');
                default:
                    redirect('/');
            }
        }

        /* ================= CEK LOGIN ADMIN (GET) ================= */
        if (
            !$this->session->userdata('logged_in') ||
            $this->session->userdata('role') !== 'admin'
        ) {
            redirect('auth/login');
        }

        /* ================= DATA DASHBOARD (DINAMIS & BENAR) ================= */
        $sekolah_id = $this->session->userdata('sekolah_id');

        // ambil SEKOLAH SESUAI USER LOGIN
        $data['sekolah'] = $this->Sekolah_model->get_sekolah_by_id($sekolah_id);

        $sekolah_id = $this->session->userdata('sekolah_id');

        $data['total_guru'] = $this->db->where('sekolah_id', $sekolah_id)->from('guru')->count_all_results();

        $data['total_siswa'] = $this->db->where('sekolah_id', $sekolah_id)->from('siswa')->count_all_results();

        // statistik aman (pakai tabel yang ADA)
        $data['guru'] = $this->Guru_model->get_by_sekolah($sekolah_id);
        $data['total_guru'] = $this->Guru_model->count_by_sekolah($sekolah_id);


        $this->load->view('admin/index', $data);
    }

    public function logout()
    {
        $this->session->sess_destroy();
        redirect('auth/login');
    }
}
