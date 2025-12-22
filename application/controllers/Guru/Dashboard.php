<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model(['Jadwal_model','User_model']);
        $this->load->library(['session']);
        $this->load->helper(['url']);
    }

    public function index()
    {
        if (
            !$this->session->userdata('logged_in') ||
            $this->session->userdata('role') !== 'guru'
        ) {
            redirect('auth/login');
        }

        $user_id = $this->session->userdata('user_id');

        // ambil guru_id dari tabel guru
        $guru = $this->db->where('user_id', $user_id)->get('guru')->row();

        if (!$guru) {
            show_error('Data guru tidak ditemukan');
        }

        $data = [
            'guru'         => $guru,
            'jadwal_hari'  => $this->Jadwal_model->get_jadwal_hari_ini($guru->guru_id),
            'mapel_guru'   => $this->Jadwal_model->get_mapel_guru($guru->guru_id),
            'tanggal'      => date('d F Y')
        ];

        $this->load->view('guru/index', $data);
    }

    public function logout()
    {
        $this->session->sess_destroy();
        redirect('auth/login');
    }
}
