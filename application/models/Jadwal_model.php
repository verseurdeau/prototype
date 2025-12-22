<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Jadwal_model extends CI_Model {

    public function get_all_by_sekolah($sekolah_id)
    {
        return $this->db
            ->select('
                jadwal.jadwal_id,
                jadwal.hari,
                jadwal.jam_mulai,
                jadwal.jam_selesai,
                kelas.nama_kelas,
                guru.nama_guru,
                mapel.nama_mapel
            ')
            ->from('jadwal')
            ->join('kelas', 'kelas.kelas_id = jadwal.kelas_id')
            ->join('guru', 'guru.user_id = jadwal.guru_id')
            ->join('mapel', 'mapel.mapel_id = jadwal.mapel_id')
            ->where('jadwal.sekolah_id', $sekolah_id)
            ->order_by('jadwal.hari', 'ASC')
            ->order_by('jadwal.jam_mulai', 'ASC')
            ->get()
            ->result();
    }
}
