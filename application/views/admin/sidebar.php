<!-- application/views/admin/sidebar.php -->
<div class="w-64 bg-blue-800 text-white fixed h-full">
    <div class="p-6">
        <h2 class="text-xl font-bold"><?= $sekolah['nama_sekolah'] ?? 'SMA Admin'; ?></h2>
        <p class="text-blue-200 text-sm mt-1"><?= $sekolah['npsn'] ?? 'SMAN 1 Manchester'; ?></p>
    </div>
    
    <nav class="mt-6">
        <a href="<?= base_url('admin/dashboard'); ?>" class="flex items-center px-6 py-3 <?= ($active_menu == 'dashboard') ? 'bg-blue-900 border-l-4 border-white' : 'hover:bg-blue-700 border-l-4 border-transparent hover:border-blue-300'; ?> transition">
            <i class="fas fa-tachometer-alt w-5 mr-3"></i>
            Dashboard
        </a>
        
        <a href="<?= base_url('admin/guru'); ?>" class="flex items-center px-6 py-3 <?= ($active_menu == 'guru') ? 'bg-blue-900 border-l-4 border-white' : 'hover:bg-blue-700 border-l-4 border-transparent hover:border-blue-300'; ?> transition">
            <i class="fas fa-chalkboard-teacher w-5 mr-3"></i>
            Kelola Guru
        </a>
        
        <a href="<?= base_url('admin/siswa'); ?>" class="flex items-center px-6 py-3 <?= ($active_menu == 'siswa') ? 'bg-blue-900 border-l-4 border-white' : 'hover:bg-blue-700 border-l-4 border-transparent hover:border-blue-300'; ?> transition">
            <i class="fas fa-user-graduate w-5 mr-3"></i>
            Kelola Siswa
        </a>
        
        <a href="<?= base_url('admin/jadwal'); ?>" class="flex items-center px-6 py-3 <?= ($active_menu == 'jadwal') ? 'bg-blue-900 border-l-4 border-white' : 'hover:bg-blue-700 border-l-4 border-transparent hover:border-blue-300'; ?> transition">
            <i class="fas fa-calendar-alt w-5 mr-3"></i>
            Jadwal & Kelas
        </a>
        
        <a href="<?= base_url('admin/presensi'); ?>" class="flex items-center px-6 py-3 <?= ($active_menu == 'presensi') ? 'bg-blue-900 border-l-4 border-white' : 'hover:bg-blue-700 border-l-4 border-transparent hover:border-blue-300'; ?> transition">
            <i class="fas fa-clipboard-check w-5 mr-3"></i>
            Presensi
        </a>
        
        <a href="<?= base_url('admin/pengaturan'); ?>" class="flex items-center px-6 py-3 <?= ($active_menu == 'pengaturan') ? 'bg-blue-900 border-l-4 border-white' : 'hover:bg-blue-700 border-l-4 border-transparent hover:border-blue-300'; ?> transition">
            <i class="fas fa-cog w-5 mr-3"></i>
            Pengaturan
        </a>
    </nav>
    
    <div class="absolute bottom-0 w-64 p-6 border-t border-blue-700">
        <div class="flex items-center">
            <div class="w-10 h-10 rounded-full bg-blue-600 flex items-center justify-center">
                <i class="fas fa-user"></i>
            </div>
            <div class="ml-3">
                <p class="font-medium"><?= $this->session->userdata('nama') ?? 'Admin'; ?></p>
                <p class="text-sm text-blue-200"><?= $this->session->userdata('email') ?? 'admin@sman1.com'; ?></p>
            </div>
        </div>
        <a href="<?= base_url('auth/logout'); ?>" class="mt-4 flex items-center justify-center w-full bg-red-600 hover:bg-red-700 text-white py-2 rounded-lg transition">
            <i class="fas fa-sign-out-alt mr-2"></i>
            Logout
        </a>
    </div>
</div>