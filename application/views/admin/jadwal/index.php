<!DOCTYPE html>
<html>
<head>
    <title>Kelola Jadwal</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-8">

<div class="max-w-6xl mx-auto bg-white p-6 rounded shadow">

    <h1 class="text-2xl font-bold mb-6">Kelola Jadwal</h1>

    <!-- BUTTON -->
    <div class="flex gap-4 mb-8">
        <a href="<?= base_url('admin/jadwal/tambah_mapel'); ?>"
           class="bg-green-600 text-white px-4 py-2 rounded">
            + Tambah Mapel
        </a>
        <a href="<?= base_url('admin/jadwal/tambah_jadwal'); ?>"
           class="bg-blue-600 text-white px-4 py-2 rounded">
            + Tambah Jadwal
        </a>
    </div>

    <!-- ================= MAPEL ================= -->
    <h2 class="text-xl font-semibold mb-3">Daftar Mata Pelajaran</h2>

    <table class="w-full border mb-10">
        <thead class="bg-gray-200">
            <tr>
                <th class="border p-2">No</th>
                <th class="border p-2">Nama Mapel</th>
                <th class="border p-2">Aksi</th>
            </tr>
        </thead>
        <tbody>
        <?php if (!empty($mapel)): ?>
            <?php foreach ($mapel as $i => $m): ?>
            <tr>
                <td class="border p-2 text-center"><?= $i+1 ?></td>
                <td class="border p-2"><?= $m->nama_mapel ?></td>
                <td class="border p-2 text-center">
                    <a href="<?= base_url('admin/jadwal/hapus_mapel/'.$m->mapel_id); ?>"
                       onclick="return confirm('Hapus mapel ini?')"
                       class="bg-red-600 text-white px-3 py-1 rounded">
                        Hapus
                    </a>
                </td>
            </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="3" class="text-center p-4 text-gray-500">
                    Belum ada mapel
                </td>
            </tr>
        <?php endif; ?>
        </tbody>
    </table>

    <!-- ================= JADWAL ================= -->
    <h2 class="text-xl font-semibold mb-3">Daftar Jadwal</h2>

    <table class="w-full border">
        <thead class="bg-gray-200">
            <tr>
                <th class="border p-2">Guru</th>
                <th class="border p-2">Mapel</th>
                <th class="border p-2">Kelas</th>
                <th class="border p-2">Hari</th>
                <th class="border p-2">Jam</th>
                <th class="border p-2">Aksi</th>
            </tr>
        </thead>
        <tbody>
        <?php if (!empty($jadwal)): ?>
            <?php foreach ($jadwal as $j): ?>
            <tr>
                <td class="border p-2"><?= $j->nama_guru ?></td>
                <td class="border p-2"><?= $j->nama_mapel ?></td>
                <td class="border p-2"><?= $j->kelas ?></td>
                <td class="border p-2"><?= $j->hari ?></td>
                <td class="border p-2"><?= $j->jam_mulai ?> - <?= $j->jam_selesai ?></td>
                <td class="border p-2 text-center">
                    <a href="<?= base_url('admin/jadwal/hapus_jadwal/'.$j->jadwal_id); ?>"
                       onclick="return confirm('Hapus jadwal ini?')"
                       class="bg-red-600 text-white px-3 py-1 rounded">
                        Hapus
                    </a>
                </td>
            </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="6" class="text-center p-4 text-gray-500">
                    Jadwal belum tersedia
                </td>
            </tr>
        <?php endif; ?>
        </tbody>
    </table>

</div>

</body>
</html>
