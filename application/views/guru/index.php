<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<title>Dashboard Guru</title>
<script src="https://cdn.tailwindcss.com"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body class="bg-gray-50 min-h-screen">
<div class="flex">

<!-- SIDEBAR -->
<aside class="w-64 bg-white border-r min-h-screen p-6 fixed">
    <div class="mb-10">
        <h2 class="text-xl font-bold">E-Presensi</h2>
        <p class="text-sm text-gray-500"><?= $guru->nama_guru ?? 'Guru' ?></p>
    </div>

    <nav class="space-y-2">
        <a class="flex items-center px-4 py-3 bg-blue-100 text-blue-700 rounded">
            <i class="fas fa-home w-5 mr-3"></i> Dashboard
        </a>
        <a href="#" class="flex items-center px-4 py-3 hover:bg-gray-100 rounded">
            <i class="fas fa-calendar-alt w-5 mr-3"></i> Jadwal Mengajar
        </a>
        <a href="#" class="flex items-center px-4 py-3 hover:bg-gray-100 rounded">
            <i class="fas fa-qrcode w-5 mr-3"></i> QR Presensi
        </a>
        <a href="<?= base_url('guru/logout'); ?>" class="flex items-center px-4 py-3 hover:bg-red-100 text-red-600 rounded">
            <i class="fas fa-sign-out-alt w-5 mr-3"></i> Logout
        </a>
    </nav>
</aside>

<!-- MAIN -->
<main class="flex-1 ml-64 p-8">

<!-- HEADER -->
<div class="mb-8">
    <h1 class="text-2xl font-bold">Dashboard Guru</h1>
    <p class="text-gray-600">
        <?= date('l, d F Y'); ?>
    </p>
</div>

<!-- STATISTIK -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">

<div class="bg-white p-6 rounded shadow">
    <h3 class="text-sm text-gray-500">Total Siswa</h3>
    <p class="text-3xl font-bold"><?= $total_siswa ?? 0 ?></p>
</div>

<div class="bg-white p-6 rounded shadow">
    <h3 class="text-sm text-gray-500">Hadir Hari Ini</h3>
    <p class="text-3xl font-bold text-green-600"><?= $hadir_hari_ini ?? 0 ?></p>
</div>

<div class="bg-white p-6 rounded shadow">
    <h3 class="text-sm text-gray-500">Tidak Hadir</h3>
    <p class="text-3xl font-bold text-red-600"><?= $tidak_hadir ?? 0 ?></p>
</div>

</div>

<!-- QR CODE -->
<div class="bg-white rounded shadow p-6 mb-8">
<h2 class="text-xl font-semibold mb-4">Generate QR Presensi</h2>

<form id="qrForm">
    <select id="mapel" class="w-full border p-2 mb-3">
        <option value="">Pilih Mapel</option>
        <?php if (!empty($mapel)): foreach ($mapel as $m): ?>
            <option value="<?= $m->mapel_id ?>"><?= $m->nama_mapel ?></option>
        <?php endforeach; endif; ?>
    </select>

    <select id="kelas" class="w-full border p-2 mb-3">
        <option value="">Pilih Kelas</option>
        <?php if (!empty($kelas)): foreach ($kelas as $k): ?>
            <option value="<?= $k ?>"><?= $k ?></option>
        <?php endforeach; endif; ?>
    </select>

    <input type="number" id="durasi" value="15" class="w-full border p-2 mb-4">

    <button type="button" onclick="generateQR()"
        class="w-full bg-blue-600 text-white py-2 rounded">
        Generate QR
    </button>
</form>

<div id="qrBox" class="hidden mt-6 text-center">
    <img id="qrImage" class="mx-auto mb-3" />
    <p class="text-sm text-gray-600">QR berlaku <span id="durasiText"></span> menit</p>
</div>
</div>

<!-- KEHADIRAN -->
<div class="bg-white p-6 rounded shadow">
<h2 class="text-xl font-semibold mb-4">Kehadiran Hari Ini</h2>

<?php if (!empty($jadwal_hari_ini)): ?>
    <?php foreach ($jadwal_hari_ini as $j): ?>
        <div class="flex justify-between border-b py-2">
            <div>
                <p class="font-medium"><?= $j->nama_siswa ?></p>
                <p class="text-sm text-gray-500"><?= $j->kelas ?> - <?= $j->nama_mapel ?></p>
            </div>
            <span class="<?= $j->status == 'hadir' ? 'text-green-600' : 'text-red-600' ?>">
                <?= ucfirst($j->status) ?>
            </span>
        </div>
    <?php endforeach; ?>
<?php else: ?>
    <p class="text-gray-500 text-center">Belum ada presensi hari ini</p>
<?php endif; ?>

</div>

</main>
</div>

<script>
function generateQR() {
    const mapel = document.getElementById('mapel').value;
    const kelas = document.getElementById('kelas').value;
    const durasi = document.getElementById('durasi').value;

    if (!mapel || !kelas) {
        alert('Pilih mapel dan kelas');
        return;
    }

    document.getElementById('qrBox').classList.remove('hidden');
    document.getElementById('qrImage').src =
        'https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=' +
        encodeURIComponent(mapel + '-' + kelas + '-' + Date.now());

    document.getElementById('durasiText').innerText = durasi;
}
</script>

</body>
</html>
