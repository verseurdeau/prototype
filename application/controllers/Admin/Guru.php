<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Guru extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Guru_model');
        $this->load->model('User_model');
        $this->load->library(['session', 'upload', 'form_validation']);
        $this->load->database();
    }

public function index()
    
{
    if (
        !$this->session->userdata('logged_in') ||
        $this->session->userdata('role') !== 'admin'
    ) {
        redirect('auth/login');
    }

    // 🔑 ambil sekolah_id admin
    $sekolah_id = $this->session->userdata('sekolah_id');

    // 🔥 AMBIL DATA GURU SESUAI SEKOLAH
    $data['guru'] = $this->db
        ->where('sekolah_id', $sekolah_id)
        ->get('guru')
        ->result();

    // kirim ke view
    $this->load->view('admin/guru/index', $data);
}
    public function tambah()
{
    if (
        !$this->session->userdata('logged_in') ||
        $this->session->userdata('role') !== 'admin'
    ) {
        redirect('auth/login');
    }

    $this->load->view('admin/guru/tambah');
}

public function import()
{
    if ($this->input->method() !== 'post') {
        redirect('admin/guru');
    }

    $sekolah_id = $this->session->userdata('sekolah_id');

    $file = $_FILES['file_guru']['tmp_name'];

    if (!$file) {
        redirect('admin/guru');
    }

    $handle = fopen($file, "r");
    $header = fgetcsv($handle); // lewati header

    $this->db->trans_start();

    while (($row = fgetcsv($handle)) !== FALSE) {

        $nama_guru = trim($row[0]);
        $nik       = trim($row[1]);
        $no_telp   = trim($row[2]);

        // username otomatis = NIK
        $username = $nik;

        // password random
        $plain_password = substr(str_shuffle('ABCDEFGHJKLMNPQRSTUVWXYZ23456789'), 0, 8);

        // =====================
        // INSERT USER
        // =====================
        $this->db->insert('users', [
            'username'   => $username,
            'password'   => password_hash($plain_password, PASSWORD_DEFAULT),
            'role'       => 'guru',
            'sekolah_id' => $sekolah_id
        ]);

        $user_id = $this->db->insert_id();

        // =====================
        // INSERT GURU
        // =====================
        $this->db->insert('guru', [
            'nama_guru'  => $nama_guru,
            'nik'        => $nik,
            'no_telp'    => $no_telp,
            'sekolah_id' => $sekolah_id,
            'user_id'    => $user_id
        ]);

        // =====================
        // KIRIM WA (FONNTE)
        // =====================
        $this->kirim_whatsapp($no_telp, $username, $plain_password);
    }

    fclose($handle);
    $this->db->trans_complete();

    redirect('admin/guru');
}

private function kirim_whatsapp($no_telp, $username, $password)
{
    // normalisasi nomor
    $no_telp = preg_replace('/[^0-9]/', '', $no_telp);
    if (substr($no_telp, 0, 1) === '0') {
        $no_telp = '62' . substr($no_telp, 1);
    }

    $pesan = "AKUN GURU\n\n"
           . "Username: {$username}\n"
           . "Password: {$password}\n\n"
           . "Silakan login ke sistem.";

    $token = $this->config->item('fonnte_token');

    $curl = curl_init();
    curl_setopt_array($curl, [
        CURLOPT_URL => "https://api.fonnte.com/send",
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_HTTPHEADER => [
            "Authorization: {$token}"
        ],
        CURLOPT_POSTFIELDS => [
            'target' => $no_telp,
            'message' => $pesan
        ],
    ]);

    curl_exec($curl);
    curl_close($curl);
}

public function upload()
{
    if (
        !$this->session->userdata('logged_in') ||
        $this->session->userdata('role') !== 'admin'
    ) {
        redirect('auth/login');
    }

    $this->load->view('admin/guru/upload');
}

    // =====================================================
    // SIMPAN DATA GURU
    // =====================================================
    public function simpan_guru()
{
    if ($this->input->method() !== 'post') {
        redirect('admin/guru');
    }

    // VALIDASI FORM (HANYA DATA IDENTITAS)
    $this->form_validation->set_rules('nama_guru','Nama Guru','required');
    $this->form_validation->set_rules('nik','NIK','required');
    $this->form_validation->set_rules('no_telp','No Telepon','required');

    if ($this->form_validation->run() === FALSE) {
        $this->session->set_flashdata('error','Semua field wajib diisi');
        redirect('admin/guru');
    }

    // ========================
    // DATA DASAR
    // ========================
    $sekolah_id = $this->session->userdata('sekolah_id');
    $nik        = $this->input->post('nik', true);
    $no_telp   = $this->input->post('no_telp', true);

    // ========================
    // LOGIN OTOMATIS
    // ========================
    $username = $nik; // username = NIK

    // password random 8 karakter
    $plain_password = substr(
        str_shuffle('ABCDEFGHJKLMNPQRSTUVWXYZ23456789'),
        0,
        8
    );

    // ========================
    // CEK DUPLIKAT USERNAME
    // ========================
    $cek = $this->db->get_where('users', ['username' => $username])->row();
    if ($cek) {
        $this->session->set_flashdata('error','Guru dengan NIK ini sudah terdaftar');
        redirect('admin/guru');
    }

    $this->db->trans_start();

    // ========================
    // INSERT USER GURU
    // ========================
    $this->db->insert('users', [
        'username'   => $username,
        'password'   => password_hash($plain_password, PASSWORD_DEFAULT),
        'role'       => 'guru',
        'sekolah_id' => $sekolah_id
    ]);

    $user_id = $this->db->insert_id();

    // ========================
    // INSERT DATA GURU
    // ========================
    $this->db->insert('guru', [
        'nama_guru'  => $this->input->post('nama_guru', true),
        'nik'        => $nik,
        'no_telp'    => $no_telp,
        'sekolah_id' => $sekolah_id,
        'user_id'    => $user_id
    ]);

    // ========================
    // KIRIM WHATSAPP (AKTIFKAN JIKA SUDAH SIAP)
    // ========================
    $this->kirim_whatsapp($no_telp, $username, $plain_password);

    $this->db->trans_complete();

    if ($this->db->trans_status() === FALSE) {
        $this->session->set_flashdata('error','Gagal menyimpan data guru');
    } else {
        $this->session->set_flashdata(
            'success',
            'Data guru berhasil ditambahkan. Akun dikirim via WhatsApp.'
        );
    }

    redirect('admin/guru');
}
}