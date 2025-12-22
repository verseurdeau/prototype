<?php
// sekolah sudah OBJECT, bukan array lagi
$s = $sekolah;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100">
<div class="flex min-h-screen">

<!-- SIDEBAR -->
<div class="w-64 bg-blue-800 text-white">
    <div class="p-6">
        <h2 class="text-xl font-bold">SMA Admin</h2>
        <p class="text-blue-200 text-sm mt-1">
            <?= $s->nama_sekolah ?? '-' ?>
        </p>
    </div>

    <nav class="mt-6">
        <a href="#" class="flex items-center px-6 py-3 bg-blue-900 border-l-4 border-white">
            <i class="fas fa-tachometer-alt w-5 mr-3"></i> Dashboard
        </a>
        <a href="<?= base_url('admin/guru'); ?>" class="flex items-center px-6 py-3 hover:bg-blue-700 transition">
            <i class="fas fa-chalkboard-teacher w-5 mr-3"></i> Kelola Guru
        </a>
        <a href="<?= base_url('admin/siswa'); ?>" class="flex items-center px-6 py-3 hover:bg-blue-700 transition">
            <i class="fas fa-user-graduate w-5 mr-3"></i> Kelola Siswa
        </a>
        <a href="<?= base_url('admin/jadwal'); ?>" class="flex items-center px-6 py-3 hover:bg-blue-700 transition">
            <i class="fas fa-user-graduate w-5 mr-3"></i> Kelola Jadwal
        </a>
        <a href="<?= base_url('admin/kelas'); ?>" class="flex items-center px-6 py-3 hover:bg-blue-700 transition">
            <i class="fas fa-user-graduate w-5 mr-3"></i> Kelola Kelas
        </a>
    </nav>

    <div class="absolute bottom-0 w-64 p-6 border-t border-blue-700">
        <p class="font-medium"><?= ucfirst($this->session->userdata('username')) ?></p>
        <p class="text-sm text-blue-200"><?= $this->session->userdata('role') ?></p>
    </div>
</div>

<!-- CONTENT -->
<div class="flex-1">
<header class="bg-white shadow-sm p-4">
    <h1 class="text-2xl font-bold">Dashboard Admin</h1>
</header>

<main class="p-6">

<!-- PROFIL SEKOLAH -->
<div class="bg-white p-6 rounded-xl shadow mb-8">
    <h2 class="text-2xl font-bold mb-4">Profile Sekolah</h2>

    <div class="grid grid-cols-2 gap-6">
        <div>
            <p>Nama Sekolah:</p>
            <strong><?= $s->nama_sekolah ?? '-' ?></strong>

            <p class="mt-4">NPSN:</p>
            <strong><?= $s->npsn ?? '-' ?></strong>

            <p class="mt-4">Alamat:</p>
            <strong><?= $s->alamat ?? '-' ?></strong>
        </div>

        <div>
            <p>Email:</p>
            <strong><?= $s->email ?? '-' ?></strong>

            <p class="mt-4">No. Telepon:</p>
            <strong><?= $s->no_telp ?? '-' ?></strong>

            <p class="mt-4">Status:</p>
            <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full">
                Aktif
            </span>
        </div>
    </div>
</div>

<!-- STATISTIK -->
<div class="grid grid-cols-2 gap-6">
    <div class="bg-white p-6 rounded-xl shadow">
        <h3>Total Guru</h3>
        <p class="text-3xl font-bold"><?= $total_guru ?></p>
    </div>

    <div class="bg-white p-6 rounded-xl shadow">
        <h3>Total Siswa</h3>
        <p class="text-3xl font-bold"><?= $total_siswa ?></p>
    </div>
</div>

</main>
</div>
</div>
</body>
</html>
