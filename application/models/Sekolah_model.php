<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Sekolah_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        // pastikan database ter-load jika autoload tidak aktif
        if (! isset($this->db)) {
            $this->load->database();
        }
    }

    public function insert_school($data) {
        $this->db->insert('sekolah', $data);
        return $this->db->insert_id();
    }

    public function get_sekolah_by_id($sekolah_id)
{
    return $this->db
        ->where('sekolah_id', $sekolah_id)
        ->get('sekolah')
        ->row();
}
    public function get_sekolah()
    {
        return $this->db->get('sekolah')->result();
    }
}