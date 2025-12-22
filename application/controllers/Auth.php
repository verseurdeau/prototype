<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model(['User_model', 'Sekolah_model','Guru_model']);
        $this->load->library(['session','form_validation']);
        $this->load->helper(['url','security']);
        $this->load->database();
    }


    public function login()
    {
    // ================= GET → TAMPILKAN FORM =================
    if ($this->input->method() !== 'post') {
        $this->load->view('template/header');
        $this->load->view('auth/login');
        return;
    }

    // ================= POST → PROSES LOGIN =================
    $username = $this->input->post('username', true);
    $password = $this->input->post('password', true);
    $role     = strtolower($this->input->post('role', true));

    $user = $this->User_model->get_by_username($username);

    if (!$user || !password_verify($password, $user->password)) {
        $this->session->set_flashdata('error','Login gagal');
        redirect('auth/login');
    }

    if (strtolower($user->role) !== $role) {
        $this->session->set_flashdata('error','Role tidak sesuai');
        redirect('auth/login');
    }

    // ================= SET SESSION =================
    $this->session->set_userdata([
        'logged_in'  => true,
        'user_id'    => $user->user_id,
        'username'   => $user->username,
        'role'       => strtolower($user->role),
        'sekolah_id' => $user->sekolah_id
    ]);

    // ================= REDIRECT SESUAI ROLE =================
    if ($role === 'admin') {
        redirect('admin/dashboard');
    } elseif ($role === 'guru') {
        redirect('guru/dashboard');
    } else {
        redirect('siswa');
    }
    }

 


    public function register()
    {
        $this->load->view('template/header');
        $this->load->view('auth/register');
    }
    
}
