<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Mapel_model extends CI_Model {

    protected $table = 'mapel';

    // =============================
    // GET MAPEL BY SEKOLAH
    // =============================
    public function get_by_sekolah($sekolah_id)
    {
        return $this->db
            ->where('sekolah_id', $sekolah_id)
            ->order_by('nama_mapel', 'ASC')
            ->get($this->table)
            ->result();
    }

    // =============================
    // INSERT MAPEL
    // =============================
    public function insert($data)
    {
        return $this->db->insert($this->table, $data);
    }

    // =============================
    // GET MAPEL BY ID
    // =============================
    public function get_by_id($id)
    {
        return $this->db
            ->where('mapel_id', $id)
            ->get($this->table)
            ->row();
    }

    // =============================
    // UPDATE MAPEL
    // =============================
    public function update($id, $data)
    {
        return $this->db
            ->where('mapel_id', $id)
            ->update($this->table, $data);
    }

    // =============================
    // DELETE MAPEL
    // =============================
    public function delete($id)
    {
        return $this->db
            ->where('mapel_id', $id)
            ->delete($this->table);
    }
}
