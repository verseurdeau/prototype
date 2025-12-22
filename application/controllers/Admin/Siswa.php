<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Siswa extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->library(['session','form_validation']);
        $this->load->helper(['url']);
        $this->load->database();
    }

    // ======================================
    // LIST SISWA
    // ======================================
    public function index()
    {
        if (!$this->session->userdata('logged_in') || $this->session->userdata('role') !== 'admin') {
            redirect('auth/login');
        }

        $sekolah_id = $this->session->userdata('sekolah_id');

        $data['siswa'] = $this->db
            ->where('sekolah_id', $sekolah_id)
            ->get('siswa')
            ->result();

        $this->load->view('admin/siswa/index', $data);
    }

    // ======================================
    // FORM TAMBAH SISWA
    // ======================================
    public function tambah()
    {
        if (!$this->session->userdata('logged_in') || $this->session->userdata('role') !== 'admin') {
            redirect('auth/login');
        }

        $this->load->view('admin/siswa/tambah');
    }

    // ======================================
    // SIMPAN SISWA (AUTO USER + WA)
    // ======================================
    public function simpan_siswa()
    {
        if ($this->input->method() !== 'post') {
            redirect('admin/siswa');
        }

        $this->form_validation->set_rules('nama_siswa','Nama Siswa','required');
        $this->form_validation->set_rules('nis','NIS','required');
        $this->form_validation->set_rules('kelas','Kelas','required');
        $this->form_validation->set_rules('no_telp','No Telp','required');

        if ($this->form_validation->run() === FALSE) {
            $this->session->set_flashdata('error','Semua field wajib diisi');
            redirect('admin/siswa/tambah');
        }

        $sekolah_id = $this->session->userdata('sekolah_id');
        $username  = $this->input->post('nis', true);
        $password_plain = substr(str_shuffle('ABCDEFGHJKLMNPQRSTUVWXYZ23456789'), 0, 8);

        $this->db->trans_start();

        // INSERT USER
        $this->db->insert('users', [
            'username'   => $username,
            'password'   => password_hash($password_plain, PASSWORD_DEFAULT),
            'role'       => 'siswa',
            'sekolah_id' => $sekolah_id
        ]);
        $user_id = $this->db->insert_id();

        // INSERT SISWA
        $this->db->insert('siswa', [
            'nama_siswa' => $this->input->post('nama_siswa', true),
            'nis'        => $username,
            'kelas'      => $this->input->post('kelas', true),
            'no_telp'    => $this->input->post('no_telp', true),
            'sekolah_id' => $sekolah_id,
            'user_id'    => $user_id
        ]);

        // KIRIM WA
        $this->kirim_whatsapp(
            $this->input->post('no_telp'),
            $username,
            $password_plain
        );

        $this->db->trans_complete();

        $this->session->set_flashdata('success','Siswa berhasil ditambahkan & akun dikirim via WhatsApp');
        redirect('admin/siswa');
    }

    // ======================================
    // FORM UPLOAD CSV
    // ======================================
    public function upload()
    {
        if (!$this->session->userdata('logged_in') || $this->session->userdata('role') !== 'admin') {
            redirect('auth/login');
        }

        $this->load->view('admin/siswa/upload');
    }

    // ======================================
    // IMPORT CSV SISWA
    // ======================================
    public function import()
    {
        if ($this->input->method() !== 'post') {
            redirect('admin/siswa');
        }

        $sekolah_id = $this->session->userdata('sekolah_id');
        $file = $_FILES['file_siswa']['tmp_name'];

        if (!$file) {
            redirect('admin/siswa');
        }

        $handle = fopen($file, "r");
        fgetcsv($handle); // skip header

        $this->db->trans_start();

        while (($row = fgetcsv($handle)) !== FALSE) {

            $nama_siswa = trim($row[0]);
            $nis        = trim($row[1]);
            $kelas      = trim($row[2]);
            $no_telp    = trim($row[3]);

            $username = $nis;
            $password_plain = substr(str_shuffle('ABCDEFGHJKLMNPQRSTUVWXYZ23456789'), 0, 8);

            // USER
            $this->db->insert('users', [
                'username'   => $username,
                'password'   => password_hash($password_plain, PASSWORD_DEFAULT),
                'role'       => 'siswa',
                'sekolah_id' => $sekolah_id
            ]);
            $user_id = $this->db->insert_id();

            // SISWA
            $this->db->insert('siswa', [
                'nama_siswa' => $nama_siswa,
                'nis'        => $username,
                'kelas'      => $kelas,
                'no_telp'    => $no_telp,
                'sekolah_id' => $sekolah_id,
                'user_id'    => $user_id
            ]);

            // WA
            $this->kirim_whatsapp($no_telp, $username, $password_plain);
        }

        fclose($handle);
        $this->db->trans_complete();

        $this->session->set_flashdata('success','Import siswa berhasil & akun dikirim via WhatsApp');
        redirect('admin/siswa');
    }

    // ======================================
    // KIRIM WHATSAPP (FONNTE)
    // ======================================
    private function kirim_whatsapp($no_telp, $username, $password)
    {
        $token = "ywdWdwPVCmziz3nEG7jyHhcpjSbBGx";

        $pesan = "🎓 *Akun Siswa*\n\n"
               . "Username: *{$username}*\n"
               . "Password: *{$password}*\n\n"
               . "Silakan login & ganti password.";

        $token = $this->config->item('fonnte_token');

        $curl = curl_init();
        curl_setopt_array($curl, [
            CURLOPT_URL => "https://api.fonnte.com/send",
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => [
                'target' => $no_telp,
                'message' => $pesan
            ],
            CURLOPT_HTTPHEADER => [
                "Authorization: {$token}"
            ],
        ]);
        curl_exec($curl);
        curl_close($curl);
    }
}
