<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin extends CI_Controller {

    public function __construct() {
        parent::__construct();

        // // Cek apakah sudah login
        // if (!$this->session->userdata('logged_in')) {
        //     redirect('admin/index');
        // }

        // // Cek role admin
        // if ($this->session->userdata('role') !== 'admin') {
        //     echo "Akses ditolak!";
        //     exit;
        // }
    }

    public function index() {
        $this->load->view('template/header');
        $this->load->view('admin/index'); // lokasi dashboard admin
    }
}
