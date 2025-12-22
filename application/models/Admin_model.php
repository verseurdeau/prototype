<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin_model extends CI_Model {

    public function __construct() {
        parent::__construct();
    }

    public function get_by_user_id($user_id) {
        return $this->db->get_where('admin', ['user_id' => $user_id])->row();
    }

    public function get_school_by_admin($user_id) {
        $this->db->select('s.*');
        $this->db->from('sekolah s');
        $this->db->join('admin a', 's.sekolah_id = a.sekolah_id');
        $this->db->where('a.user_id', $user_id);
        return $this->db->get()->row();
    }
}