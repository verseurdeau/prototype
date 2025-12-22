<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Siswa extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('User_model');
        $this->load->library(['session']);
        $this->load->helper(['url']);
    }

    // tampilan dashboard guru
    public function index()
    {
        if (!$this->session->userdata('logged_in') || $this->session->userdata('role') !== 'siswa') {
            redirect('auth/login');
        }

        $data = [
            'username' => $this->session->userdata('username'),
            // tambahkan data lain jika perlu
        ];

        $this->load->view('siswa/index', $data);
    }

    public function dashboard()
    {
        $this->index();
    }

    public function logout()
    {
        $this->session->sess_destroy();
        redirect('auth/login');
    }
}
?>