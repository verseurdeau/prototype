<!DOCTYPE html>
<html>
<head>
    <title>Tambah Siswa</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-8">

<div class="max-w-xl mx-auto bg-white p-6 rounded shadow">

<h2 class="text-xl font-bold mb-4">Tambah Siswa</h2>

<form action="<?= base_url('admin/siswa/simpan_siswa'); ?>" method="POST">

    <input type="text" name="nama_siswa" placeholder="Nama Siswa"
           class="w-full border p-2 mb-3" required>

    <input type="text" name="nis" placeholder="NIS"
           class="w-full border p-2 mb-3" required>

    <!-- DROPDOWN KELAS -->
    <select name="kelas_id" class="w-full border p-2 mb-3" required>
        <option value="">Pilih Kelas</option>
        <?php foreach ($kelas as $k): ?>
            <option value="<?= $k->kelas_id ?>">
                <?= $k->nama_kelas ?> (<?= $k->tahun_ajaran ?>)
            </option>
        <?php endforeach; ?>
    </select>

    <input type="text" name="no_telp" placeholder="No Telepon"
           class="w-full border p-2 mb-4" required>

    <div class="flex justify-between">
        <a href="<?= base_url('admin/siswa'); ?>">← Kembali</a>
        <button class="bg-blue-600 text-white px-4 py-2 rounded">
            Simpan
        </button>
    </div>

</form>
</div>
</body>
</html>
