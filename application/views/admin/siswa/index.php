<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Siswa</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-8">

<div class="max-w-6xl mx-auto bg-white p-6 rounded-lg shadow">

    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold">Data Siswa</h1>

        <div class="flex gap-3">
            <a href="<?= base_url('admin/siswa/tambah'); ?>"
               class="bg-blue-600 text-white px-4 py-2 rounded">
                + Tambah Siswa
            </a>

            <a href="<?= base_url('admin/siswa/upload'); ?>"
               class="bg-green-600 text-white px-4 py-2 rounded">
                Import CSV
            </a>
        </div>
    </div>

    <?php if ($this->session->flashdata('success')): ?>
        <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
            <?= $this->session->flashdata('success'); ?>
        </div>
    <?php endif; ?>

    <?php if ($this->session->flashdata('error')): ?>
        <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
            <?= $this->session->flashdata('error'); ?>
        </div>
    <?php endif; ?>

    <table class="w-full border">
        <thead class="bg-gray-200">
            <tr>
                <th class="border px-3 py-2">No</th>
                <th class="border px-3 py-2">Nama Siswa</th>
                <th class="border px-3 py-2">NIS</th>
                <th class="border px-3 py-2">Kelas</th>
                <th class="border px-3 py-2">No Telp</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($siswa)): ?>
                <?php $no = 1; foreach ($siswa as $s): ?>
                <tr>
                    <td class="border px-3 py-2"><?= $no++ ?></td>
                    <td class="border px-3 py-2"><?= $s->nama_siswa ?></td>
                    <td class="border px-3 py-2"><?= $s->nis ?></td>
                    <td class="border px-3 py-2"><?= $s->nama_kelas ?></td>
                    <td class="border px-3 py-2"><?= $s->no_telp ?></td>
                </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="5" class="border px-3 py-4 text-center text-gray-500">
                        Data siswa belum ada
                    </td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

</div>

</body>
</html>
