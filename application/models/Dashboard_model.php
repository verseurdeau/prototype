<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        $this->load->database();
    }

    // ==================== FUNGSI UTAMA DASHBOARD ====================

    /**
     * Get data sekolah berdasarkan ID
     * @param int $sekolah_id
     * @return array
     */
    public function get_school_data($sekolah_id) {
        $this->db->select('*');
        $this->db->from('sekolah');
        $this->db->where('sekolah_id', $sekolah_id);
        $query = $this->db->get();
        
        if ($query->num_rows() > 0) {
            return $query->row_array();
        }
        return false;
    }

    /**
     * Get statistik lengkap untuk dashboard
     * @param int $sekolah_id
     * @return array
     */
    public function get_statistics($sekolah_id) {
        $stats = [];
        
        // 1. Total Guru
        $this->db->where('sekolah_id', $sekolah_id);
        $stats['total_guru'] = $this->db->count_all_results('guru');
        
        // 2. Total Siswa
        $this->db->where('sekolah_id', $sekolah_id);
        $stats['total_siswa'] = $this->db->count_all_results('siswa');
        
        // 3. Total Kelas (unik dari siswa)
        $this->db->select('COUNT(DISTINCT kelas) as total_kelas');
        $this->db->where('sekolah_id', $sekolah_id);
        $this->db->where('kelas IS NOT NULL');
        $this->db->where('kelas !=', '');
        $query = $this->db->get('siswa');
        $stats['total_kelas'] = $query->row()->total_kelas ?? 0;
        
        // 4. Total Mata Pelajaran
        $this->db->where('sekolah_id', $sekolah_id);
        $stats['total_mapel'] = $this->db->count_all_results('mapel');
        
        // 5. Total Jadwal Aktif
        $this->db->where('sekolah_id', $sekolah_id);
        $stats['total_jadwal'] = $this->db->count_all_results('jadwal');
        
        // 6. Presensi Hari Ini
        $today = date('Y-m-d');
        $this->db->where('sekolah_id', $sekolah_id);
        $this->db->where('tanggal', $today);
        $stats['presensi_hari_ini'] = $this->db->count_all_results('presensi');
        
        // 7. Pertumbuhan (contoh data)
        $stats['guru_growth'] = $this->calculate_growth('guru', $sekolah_id);
        $stats['siswa_growth'] = $this->calculate_growth('siswa', $sekolah_id);
        $stats['kelas_growth'] = rand(0, 10); // Contoh random
        $stats['active_users'] = 1; // Pengguna aktif
        
        return $stats;
    }

    /**
     * Get aktivitas terbaru
     * @param int $sekolah_id
     * @param int $limit
     * @return array
     */
    public function get_recent_activities($sekolah_id, $limit = 5) {
        $activities = [];
        
        // Ambil data dari multiple tables dan gabungkan
        
        // 1. Aktivitas dari presensi
        $this->db->select("p.tanggal, p.waktu, 'Presensi siswa' as kegiatan, 
                          CONCAT(s.nama_siswa, ' (', p.status, ')') as detail,
                          'presensi' as tipe", false);
        $this->db->from('presensi p');
        $this->db->join('siswa s', 'p.siswa_id = s.siswa_id', 'left');
        $this->db->where('p.sekolah_id', $sekolah_id);
        $this->db->order_by('p.tanggal DESC, p.waktu DESC');
        $this->db->limit($limit);
        
        $query = $this->db->get();
        $presensi_activities = $query->result_array();
        
        foreach ($presensi_activities as $activity) {
            $activities[] = [
                'color' => 'blue',
                'icon' => 'fas fa-user-check',
                'text' => $activity['detail'],
                'time' => date('d M H:i', strtotime($activity['tanggal'] . ' ' . $activity['waktu']))
            ];
        }
        
        // 2. Jika tidak cukup, tambahkan dari aktivitas sistem
        if (count($activities) < $limit) {
            $system_activities = $this->get_system_activities($sekolah_id, $limit - count($activities));
            $activities = array_merge($activities, $system_activities);
        }
        
        // 3. Jika masih kosong, beri contoh data
        if (empty($activities)) {
            $activities = $this->get_sample_activities();
        }
        
        // Urutkan berdasarkan waktu terbaru
        usort($activities, function($a, $b) {
            return strtotime($b['time']) - strtotime($a['time']);
        });
        
        return array_slice($activities, 0, $limit);
    }

    // ==================== FUNGSI PEMBANTU ====================

    /**
     * Hitung pertumbuhan dari bulan lalu
     * @param string $table
     * @param int $sekolah_id
     * @return int
     */
    private function calculate_growth($table, $sekolah_id) {
        $current_month = date('m');
        $current_year = date('Y');
        $last_month = ($current_month == 1) ? 12 : $current_month - 1;
        $last_year = ($current_month == 1) ? $current_year - 1 : $current_year;
        
        // Hitung bulan ini
        $this->db->where('sekolah_id', $sekolah_id);
        $this->db->where("YEAR(tanggal_daftar) = $current_year");
        $this->db->where("MONTH(tanggal_daftar) = $current_month");
        $current_count = $this->db->count_all_results($table);
        
        // Hitung bulan lalu
        $this->db->where('sekolah_id', $sekolah_id);
        $this->db->where("YEAR(tanggal_daftar) = $last_year");
        $this->db->where("MONTH(tanggal_daftar) = $last_month");
        $last_count = $this->db->count_all_results($table);
        
        if ($last_count > 0) {
            $growth = (($current_count - $last_count) / $last_count) * 100;
            return round($growth, 1);
        }
        
        return ($current_count > 0) ? 100 : 0;
    }

    /**
     * Get aktivitas sistem
     * @param int $sekolah_id
     * @param int $limit
     * @return array
     */
    private function get_system_activities($sekolah_id, $limit = 3) {
        $activities = [];
        
        // Ambil data guru baru
        $this->db->select('nama_guru, created_at');
        $this->db->where('sekolah_id', $sekolah_id);
        $this->db->order_by('created_at DESC');
        $this->db->limit($limit);
        $guru_baru = $this->db->get('guru')->result_array();
        
        foreach ($guru_baru as $guru) {
            $activities[] = [
                'color' => 'blue',
                'icon' => 'fas fa-user-plus',
                'text' => 'Guru baru: ' . $guru['nama_guru'],
                'time' => date('d M H:i', strtotime($guru['created_at'] ?? 'now'))
            ];
        }
        
        // Ambil data siswa baru
        $this->db->select('nama_siswa, created_at');
        $this->db->where('sekolah_id', $sekolah_id);
        $this->db->order_by('created_at DESC');
        $this->db->limit($limit);
        $siswa_baru = $this->db->get('siswa')->result_array();
        
        foreach ($siswa_baru as $siswa) {
            $activities[] = [
                'color' => 'green',
                'icon' => 'fas fa-user-graduate',
                'text' => 'Siswa baru: ' . $siswa['nama_siswa'],
                'time' => date('d M H:i', strtotime($siswa['created_at'] ?? 'now'))
            ];
        }
        
        return $activities;
    }

    /**
     * Contoh aktivitas jika database kosong
     * @return array
     */
    private function get_sample_activities() {
        return [
            [
                'color' => 'blue',
                'icon' => 'fas fa-user-plus',
                'text' => 'Admin menambahkan guru baru',
                'time' => date('d M H:i', strtotime('-10 minutes'))
            ],
            [
                'color' => 'green',
                'icon' => 'fas fa-calendar-check',
                'text' => 'Jadwal pelajaran diperbarui',
                'time' => date('d M H:i', strtotime('-1 hour'))
            ],
            [
                'color' => 'purple',
                'icon' => 'fas fa-file-upload',
                'text' => 'Laporan bulanan diupload',
                'time' => date('d M H:i', strtotime('-2 days'))
            ],
            [
                'color' => 'orange',
                'icon' => 'fas fa-clipboard-check',
                'text' => 'Presensi harian telah direkap',
                'time' => date('d M H:i', strtotime('-3 days'))
            ],
            [
                'color' => 'red',
                'icon' => 'fas fa-exclamation-circle',
                'text' => 'Perbaikan data siswa dilakukan',
                'time' => date('d M H:i', strtotime('-5 days'))
            ]
        ];
    }

    // ==================== FUNGSI UNTUK CHART/GRAFIK ====================

    /**
     * Get data untuk chart presensi (7 hari terakhir)
     * @param int $sekolah_id
     * @return array
     */
    public function get_presensi_chart_data($sekolah_id) {
        $data = [];
        
        for ($i = 6; $i >= 0; $i--) {
            $date = date('Y-m-d', strtotime("-$i days"));
            
            $this->db->select('status, COUNT(*) as total');
            $this->db->where('sekolah_id', $sekolah_id);
            $this->db->where('tanggal', $date);
            $this->db->group_by('status');
            $query = $this->db->get('presensi');
            
            $day_data = [
                'date' => date('d M', strtotime($date)),
                'hadir' => 0,
                'izin' => 0,
                'sakit' => 0,
                'alfa' => 0
            ];
            
            foreach ($query->result_array() as $row) {
                $day_data[$row['status']] = (int)$row['total'];
            }
            
            $data[] = $day_data;
        }
        
        return $data;
    }

    /**
     * Get statistik presensi bulan ini
     * @param int $sekolah_id
     * @return array
     */
    public function get_monthly_presensi($sekolah_id) {
        $current_month = date('m');
        $current_year = date('Y');
        
        $this->db->select('status, COUNT(*) as total');
        $this->db->where('sekolah_id', $sekolah_id);
        $this->db->where("MONTH(tanggal) = $current_month");
        $this->db->where("YEAR(tanggal) = $current_year");
        $this->db->group_by('status');
        $query = $this->db->get('presensi');
        
        $result = [
            'hadir' => 0,
            'izin' => 0,
            'sakit' => 0,
            'alfa' => 0,
            'total' => 0
        ];
        
        foreach ($query->result_array() as $row) {
            $result[$row['status']] = (int)$row['total'];
            $result['total'] += (int)$row['total'];
        }
        
        // Hitung persentase
        if ($result['total'] > 0) {
            $result['percent_hadir'] = round(($result['hadir'] / $result['total']) * 100, 1);
            $result['percent_izin'] = round(($result['izin'] / $result['total']) * 100, 1);
            $result['percent_sakit'] = round(($result['sakit'] / $result['total']) * 100, 1);
            $result['percent_alfa'] = round(($result['alfa'] / $result['total']) * 100, 1);
        } else {
            $result['percent_hadir'] = $result['percent_izin'] = 
            $result['percent_sakit'] = $result['percent_alfa'] = 0;
        }
        
        return $result;
    }

    // ==================== FUNGSI UNTUK NOTIFIKASI ====================

    /**
     * Get notifikasi untuk admin
     * @param int $sekolah_id
     * @return array
     */
    public function get_notifications($sekolah_id) {
        $notifications = [];
        
        // 1. Cek jika ada presensi yang belum diverifikasi
        $this->db->where('sekolah_id', $sekolah_id);
        $this->db->where('status', 'pending'); // Asumsi ada kolom verified
        $pending_presensi = $this->db->count_all_results('presensi');
        
        if ($pending_presensi > 0) {
            $notifications[] = [
                'type' => 'warning',
                'icon' => 'fas fa-clipboard-check',
                'message' => "Ada $pending_presensi presensi yang perlu diverifikasi",
                'link' => base_url('admin/presensi/pending')
            ];
        }
        
        // 2. Cek jika ada siswa tanpa kelas
        $this->db->where('sekolah_id', $sekolah_id);
        $this->db->where('kelas IS NULL OR kelas = ""');
        $siswa_tanpa_kelas = $this->db->count_all_results('siswa');
        
        if ($siswa_tanpa_kelas > 0) {
            $notifications[] = [
                'type' => 'info',
                'icon' => 'fas fa-user-graduate',
                'message' => "Ada $siswa_tanpa_kelas siswa tanpa kelas",
                'link' => base_url('admin/siswa?filter=no_class')
            ];
        }
        
        // 3. Cek jika pembayaran sekolah hampir habis
        $this->db->select('tanggal_berakhir, nama_sekolah');
        $this->db->where('sekolah_id', $sekolah_id);
        $sekolah = $this->db->get('sekolah')->row_array();
        
        if ($sekolah && $sekolah['tanggal_berakhir']) {
            $expiry_date = strtotime($sekolah['tanggal_berakhir']);
            $today = strtotime(date('Y-m-d'));
            $days_left = ceil(($expiry_date - $today) / (60 * 60 * 24));
            
            if ($days_left <= 30 && $days_left > 0) {
                $notifications[] = [
                    'type' => 'danger',
                    'icon' => 'fas fa-exclamation-triangle',
                    'message' => "Masa aktif sekolah berakhir dalam $days_left hari",
                    'link' => base_url('admin/pengaturan/billing')
                ];
            }
        }
        
        // 4. Notifikasi default jika tidak ada
        if (empty($notifications)) {
            $notifications[] = [
                'type' => 'success',
                'icon' => 'fas fa-check-circle',
                'message' => 'Semua sistem berjalan normal',
                'link' => '#'
            ];
        }
        
        return $notifications;
    }

    // ==================== FUNGSI UNTUK FILTER & SEARCH ====================

    /**
     * Search data across multiple tables
     * @param int $sekolah_id
     * @param string $keyword
     * @return array
     */
    public function global_search($sekolah_id, $keyword) {
        $results = [];
        
        // Search in siswa
        $this->db->select("'siswa' as type, siswa_id as id, nama_siswa as name, nis as detail", false);
        $this->db->from('siswa');
        $this->db->where('sekolah_id', $sekolah_id);
        $this->db->like('nama_siswa', $keyword);
        $this->db->or_like('nis', $keyword);
        $query_siswa = $this->db->get_compiled_select();
        
        // Search in guru
        $this->db->select("'guru' as type, guru_id as id, nama_guru as name, nip as detail", false);
        $this->db->from('guru');
        $this->db->where('sekolah_id', $sekolah_id);
        $this->db->like('nama_guru', $keyword);
        $this->db->or_like('nip', $keyword);
        $query_guru = $this->db->get_compiled_select();
        
        // Combine queries
        $this->db->query("($query_siswa) UNION ($query_guru) LIMIT 10");
        $results = $this->db->get()->result_array();
        
        return $results;
    }
}