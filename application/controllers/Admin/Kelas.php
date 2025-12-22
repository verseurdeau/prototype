<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Kelas extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->library(['session','form_validation']);
        $this->load->helper('url');
        $this->load->database();
    }

    // ============================
    // LIST KELAS
    // ============================
    public function index()
    {
        if (!$this->session->userdata('logged_in') ||
            $this->session->userdata('role') !== 'admin') {
            redirect('auth/login');
        }

        $sekolah_id = $this->session->userdata('sekolah_id');

        $data['kelas'] = $this->db
            ->where('sekolah_id', $sekolah_id)
            ->order_by('nama_kelas', 'ASC')
            ->get('kelas')
            ->result();

        $this->load->view('admin/kelas/index', $data);
    }

    // ============================
    // FORM TAMBAH KELAS
    // ============================
    public function tambah()
    {
        $this->load->view('admin/kelas/tambah');
    }

    // ============================
    // SIMPAN KELAS
    // ============================
    public function simpan()
{
    if ($this->input->method() !== 'post') {
        redirect('admin/kelas');
    }

    $this->form_validation->set_rules('nama_kelas','Nama Kelas','required');
    $this->form_validation->set_rules('tahun_ajaran','Tahun Ajaran','required');

    if ($this->form_validation->run() === FALSE) {
        $this->session->set_flashdata('error','Semua field wajib diisi');
        redirect('admin/kelas/tambah');
    }

    $sekolah_id = $this->session->userdata('sekolah_id');

    $this->db->insert('kelas', [
        'nama_kelas'   => $this->input->post('nama_kelas', true),
        'tahun_ajaran' => $this->input->post('tahun_ajaran', true),
        'sekolah_id'   => $sekolah_id
    ]);

    $this->session->set_flashdata('success','Kelas berhasil ditambahkan');
    redirect('admin/kelas');
}

public function detail($kelas_id)
    {
        if (!$this->session->userdata('logged_in') || $this->session->userdata('role') !== 'admin') {
            redirect('auth/login');
        }

        $sekolah_id = $this->session->userdata('sekolah_id');

        // ambil data kelas
        $data['kelas'] = $this->db
            ->where('kelas_id', $kelas_id)
            ->where('sekolah_id', $sekolah_id)
            ->get('kelas')
            ->row();

        if (!$data['kelas']) {
            show_404();
        }

        // ambil siswa di kelas ini
        $data['siswa'] = $this->db
            ->where('kelas_id', $kelas_id)
            ->where('sekolah_id', $sekolah_id)
            ->order_by('nama_siswa', 'ASC')
            ->get('siswa')
            ->result();

        $this->load->view('admin/kelas/detail', $data);
    }


    // ============================
    // HAPUS KELAS
    // ============================
    public function hapus($id)
    {
        $this->db->where('kelas_id', $id)->delete('kelas');
        redirect('admin/kelas');
    }
}
