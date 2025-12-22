<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Guru_model extends CI_Model {

    public function insert_user($data) {
        $this->db->insert('users', $data);
        return $this->db->insert_id();
    }

    public function insert_guru($data) {
        return $this->db->insert('guru', $data);
    }

    public function get_by_sekolah($sekolah_id)
{
    return $this->db
        ->where('sekolah_id', $sekolah_id)
        ->get('guru')
        ->result();
}

public function count_by_sekolah($sekolah_id)
{
    return $this->db
        ->where('sekolah_id', $sekolah_id)
        ->from('guru')
        ->count_all_results();
}


    
}
