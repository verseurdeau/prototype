<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Kelas_model extends CI_Model {

    // ambil semua kelas berdasarkan sekolah
    public function get_by_sekolah($sekolah_id)
    {
        return $this->db
            ->where('sekolah_id', $sekolah_id)
            ->order_by('nama_kelas', 'ASC')
            ->get('kelas')
            ->result();
    }

    // ambil satu kelas
    public function get_by_id($kelas_id)
    {
        return $this->db
            ->where('kelas_id', $kelas_id)
            ->get('kelas')
            ->row();
    }

    // ambil siswa dalam kelas
    public function get_siswa($kelas_id)
    {
        return $this->db
            ->select('siswa.*, kelas.nama_kelas')
            ->join('kelas', 'kelas.kelas_id = siswa.kelas_id')
            ->where('siswa.kelas_id', $kelas_id)
            ->get('siswa')
            ->result();
    }
}
