<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class School_model extends CI_Model {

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

    public function get_school_by_id($id) {
        return $this->db->get_where('sekolah', ['sekolah_id' => $id])->row();
    }
}