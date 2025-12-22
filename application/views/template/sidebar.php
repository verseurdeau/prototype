<div class="w-64 bg-blue-800 text-white fixed h-full">
    <div class="p-6">
        <h2 class="text-xl font-bold">SMA Admin</h2>
        <p class="text-blue-200 text-sm mt-1">
            <?= $sekolah->nama_sekolah ?? '-' ?>
        </p>
    </div>

    <nav class="mt-6">
        <a href="<?= base_url('admin/dashboard'); ?>"
           class="flex items-center px-6 py-3 hover:bg-blue-700 transition">
            <i class="fas fa-tachometer-alt w-5 mr-3"></i>
            Dashboard
        </a>

        <a href="<?= base_url('admin/guru'); ?>"
           class="flex items-center px-6 py-3 hover:bg-blue-700 transition">
            <i class="fas fa-chalkboard-teacher w-5 mr-3"></i>
            Kelola Guru
        </a>

        <a href="<?= base_url('admin/siswa'); ?>"
           class="flex items-center px-6 py-3 hover:bg-blue-700 transition">
            <i class="fas fa-user-graduate w-5 mr-3"></i>
            Kelola Siswa
        </a>
    </nav>

    <div class="absolute bottom-0 w-64 p-6 border-t border-blue-700">
        <p class="font-medium">
            <?= ucfirst($this->session->userdata('username')) ?>
        </p>
        <p class="text-sm text-blue-200">
            <?= ucfirst($this->session->userdata('role')) ?>
        </p>
    </div>
</div>
