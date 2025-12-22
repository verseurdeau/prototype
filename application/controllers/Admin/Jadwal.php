<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Jadwal extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model([
            'Jadwal_model',
            'Guru_model',
            'Mapel_model',
            'Kelas_model'
        ]);
        $this->load->library('session');
        $this->load->helper('url');
    }

    public function index()
    {
        if (!$this->session->userdata('logged_in') ||
            $this->session->userdata('role') !== 'admin') {
            redirect('auth/login');
        }

        $sekolah_id = $this->session->userdata('sekolah_id');

        $data['jadwal'] = $this->Jadwal_model->get_all_by_sekolah($sekolah_id);

        $this->load->view('admin/jadwal/index', $data);
    }

    public function tambah()
    {
        $sekolah_id = $this->session->userdata('sekolah_id');

        $data['guru']  = $this->Guru_model->get_by_sekolah($sekolah_id);
        $data['mapel'] = $this->Mapel_model->get_by_sekolah($sekolah_id);
        $data['kelas'] = $this->Kelas_model->get_by_sekolah($sekolah_id);

        $this->load->view('admin/jadwal/tambah', $data);
    }

    public function simpan()
    {
        $this->db->insert('jadwal', [
            'sekolah_id' => $this->session->userdata('sekolah_id'),
            'guru_id'    => $this->input->post('guru_id'),
            'mapel_id'   => $this->input->post('mapel_id'),
            'kelas_id'   => $this->input->post('kelas_id'),
            'hari'       => $this->input->post('hari'),
            'jam_mulai'  => $this->input->post('jam_mulai'),
            'jam_selesai'=> $this->input->post('jam_selesai')
        ]);

        redirect('admin/jadwal');
    }

    public function hapus($id)
    {
        $this->db->where('jadwal_id', $id)->delete('jadwal');
        redirect('admin/jadwal');
    }
}
