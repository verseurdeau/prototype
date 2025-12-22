<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Guru</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-8">

<div class="max-w-6xl mx-auto bg-white rounded-xl shadow p-6">

    <!-- HEADER -->
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Kelola Guru</h1>

        <!-- TOMBOL TAMBAH GURU -->
        <a href="<?= base_url('admin/guru/tambah'); ?>"
           class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-lg font-semibold">
            + Tambah Guru
        </a>
    </div>

    <!-- FLASH MESSAGE -->
    <?php if ($this->session->flashdata('success')): ?>
        <div class="mb-4 bg-green-100 text-green-700 p-3 rounded">
            <?= $this->session->flashdata('success'); ?>
        </div>
    <?php endif; ?>

    <!-- TABEL GURU -->
    <div class="overflow-x-auto">
        <table class="w-full border border-gray-200 rounded-lg overflow-hidden">
            <thead class="bg-gray-100">
                <tr>
                    <th class="px-4 py-3 text-left">No</th>
                    <th class="px-4 py-3 text-left">Nama Guru</th>
                    <th class="px-4 py-3 text-left">NIK</th>
                    <th class="px-4 py-3 text-left">No. Telepon</th>
                    <th class="px-4 py-3 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($guru)): ?>
                    <?php $no = 1; foreach ($guru as $g): ?>
                        <tr class="border-t hover:bg-gray-50">
                            <td class="px-4 py-3"><?= $no++ ?></td>
                            <td class="px-4 py-3"><?= $g->nama_guru ?></td>
                            <td class="px-4 py-3"><?= $g->nik ?></td>
                            <td class="px-4 py-3"><?= $g->no_telp ?></td>
                            <td class="px-4 py-3 text-center space-x-2">
                                
                                <a href="<?= base_url('admin/guru/edit/'.$g->guru_id) ?>"
   class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded">
   Edit
</a>

<a href="<?= base_url('admin/guru/hapus/'.$g->guru_id) ?>"
   onclick="return confirm('Yakin ingin menghapus guru ini?')"
   class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded">
   Hapus
</a>

                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" class="text-center py-6 text-gray-500">
                            Data guru belum tersedia
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

</div>

</body>
</html>
