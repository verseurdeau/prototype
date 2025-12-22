<!DOCTYPE html>
<html>
<head>
    <title>Data Kelas</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-8">

<div class="max-w-4xl mx-auto bg-white p-6 rounded shadow">

    <div class="flex justify-between mb-4">
        <h1 class="text-xl font-bold">Data Kelas</h1>
        <a href="<?= base_url('admin/kelas/tambah'); ?>"
           class="bg-blue-600 text-white px-4 py-2 rounded">
           + Tambah Kelas
        </a>
    </div>

    <table class="w-full border">
    <thead class="bg-gray-200">
        <tr>
            <th class="p-2 border">No</th>
            <th class="p-2 border">Nama Kelas</th>
            <th class="p-2 border">Tahun Ajaran</th>
            <th class="p-2 border">Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($kelas as $i => $k): ?>
        <tr>
            <td class="p-2 border text-center"><?= $i+1 ?></td>
            <td class="p-2 border"><?= $k->nama_kelas ?></td>
            <td class="p-2 border"><?= $k->tahun_ajaran ?></td>
            <td class="p-2 border text-center space-x-2">
                <a href="<?= base_url('admin/kelas/detail/'.$k->kelas_id); ?>"
                   class="bg-green-600 text-white px-3 py-1 rounded">
                   Lihat Siswa
                </a>

                <a href="<?= base_url('admin/kelas/hapus/'.$k->kelas_id); ?>"
                   onclick="return confirm('Hapus kelas ini?')"
                   class="bg-red-600 text-white px-3 py-1 rounded">
                   Hapus
                </a>
            </td>
        </tr>
        <?php endforeach; ?>

        <?php if (empty($kelas)): ?>
        <tr>
            <td colspan="5" class="text-center p-4 text-gray-500">
                Belum ada kelas
            </td>
        </tr>
        <?php endif; ?>
    </tbody>
</table>


</div>

</body>
</html>
