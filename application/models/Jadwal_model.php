<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Jadwal_model extends CI_Model {

    // ============================
    // MAPEL YANG DIAJAR OLEH GURU
    // ============================
    public function get_mapel_guru($guru_id)
{
    return $this->db
        ->distinct()
        ->select('mapel.mapel_id, mapel.nama_mapel')
        ->from('jadwal')
        ->join('mapel', 'mapel.mapel_id = jadwal.mapel_id')
        ->where('jadwal.guru_id', $guru_id)
        ->get()
        ->result();
}

    // ============================
    // JADWAL HARI INI GURU
    // ============================
    public function get_jadwal_hari_ini($guru_id)
{
    $hari = date('l'); // Monday, Tuesday, dst

    // konversi ke bahasa Indonesia
    $hariMap = [
        'Monday'    => 'Senin',
        'Tuesday'   => 'Selasa',
        'Wednesday' => 'Rabu',
        'Thursday'  => 'Kamis',
        'Friday'    => 'Jumat',
        'Saturday'  => 'Sabtu',
        'Sunday'    => 'Minggu',
    ];

    return $this->db
        ->select('jadwal.*, mapel.nama_mapel, guru.nama_guru')
        ->from('jadwal')
        ->join('mapel', 'mapel.mapel_id = jadwal.mapel_id')
        ->join('guru', 'guru.guru_id = jadwal.guru_id')
        ->where('jadwal.guru_id', $guru_id)
        ->where('jadwal.hari', $hariMap[$hari])
        ->order_by('jam_mulai', 'ASC')
        ->get()
        ->result();
}

}
