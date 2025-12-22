<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Jadwal extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model(['Mapel_model','Guru_model']);
        $this->load->library(['session','form_validation']);
        $this->load->helper('url');
        $this->load->database();
    }

    // ============================
// LIST DATA (MAPEL + JADWAL)
// ============================
public function index()
{
    if (
        !$this->session->userdata('logged_in') ||
        $this->session->userdata('role') !== 'admin'
    ) {
        redirect('auth/login');
    }

    $sekolah_id = $this->session->userdata('sekolah_id');

    // MAPEL
    $data['mapel'] = $this->Mapel_model->get_by_sekolah($sekolah_id);

    // JADWAL (JOIN)
    $data['jadwal'] = $this->db
        ->select('
            jadwal.jadwal_id,
            guru.nama_guru,
            mapel.nama_mapel,
            jadwal.kelas,
            jadwal.hari,
            jadwal.jam_mulai,
            jadwal.jam_selesai
        ')
        ->from('jadwal')
        ->join('guru', 'guru.guru_id = jadwal.guru_id')
        ->join('mapel', 'mapel.mapel_id = jadwal.mapel_id')
        ->where('jadwal.sekolah_id', $sekolah_id)
        ->order_by('jadwal.hari', 'ASC')
        ->order_by('jadwal.jam_mulai', 'ASC')
        ->get()
        ->result();

    $this->load->view('admin/jadwal/index', $data);
}


    // ============================
    // TAMBAH MAPEL
    // ============================
    public function tambah_mapel()
    {
        $this->load->view('admin/jadwal/tambah_mapel');
    }

    public function simpan_mapel()
    {
        if ($this->input->method() !== 'post') {
            redirect('admin/jadwal');
        }

        $this->form_validation->set_rules('nama_mapel','Nama Mapel','required');

        if ($this->form_validation->run() === FALSE) {
            redirect('admin/jadwal/tambah_mapel');
        }

        $this->Mapel_model->insert([
            'sekolah_id' => $this->session->userdata('sekolah_id'),
            'nama_mapel' => $this->input->post('nama_mapel', true)
        ]);

        redirect('admin/jadwal');
    }

    // ============================
    // TAMBAH JADWAL
    // ============================
    public function tambah_jadwal()
    {
        $sekolah_id = $this->session->userdata('sekolah_id');

        $data['guru']  = $this->Guru_model->get_by_sekolah($sekolah_id);
        $data['mapel'] = $this->Mapel_model->get_by_sekolah($sekolah_id);

        $this->load->view('admin/jadwal/tambah_jadwal', $data);
    }

    public function simpan_jadwal()
    {
        if ($this->input->method() !== 'post') {
            redirect('admin/jadwal');
        }

        $this->db->insert('jadwal', [
            'sekolah_id' => $this->session->userdata('sekolah_id'),
            'guru_id'    => $this->input->post('guru_id'),
            'mapel_id'   => $this->input->post('mapel_id'),
            'kelas'      => $this->input->post('kelas'),
            'hari'       => $this->input->post('hari'),
            'jam_mulai'  => $this->input->post('jam_mulai'),
            'jam_selesai'=> $this->input->post('jam_selesai')
        ]);

        redirect('admin/jadwal');
    }

    public function hapus_mapel($id)
    {
    $this->Mapel_model->delete($id);
    redirect('admin/jadwal');
    }

    public function hapus_jadwal($id)
   {
        $this->db->where('jadwal_id', $id)->delete('jadwal');
        redirect('admin/jadwal');
    }   

    
}
