<!DOCTYPE html>
<html>
<head>
    <title>Tambah Mapel</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-8">

<div class="max-w-xl mx-auto bg-white p-6 rounded shadow">

    <h2 class="text-xl font-bold mb-4">Tambah Mata Pelajaran</h2>

    <form action="<?= base_url('admin/jadwal/simpan_mapel'); ?>" method="POST">
        <input type="text" name="nama_mapel" placeholder="Nama Mapel"
               class="w-full border px-3 py-2 rounded mb-4" required>

        <div class="flex justify-between">
            <a href="<?= base_url('admin/jadwal'); ?>">← Kembali</a>
            <button class="bg-blue-600 text-white px-4 py-2 rounded">
                Simpan
            </button>
        </div>
    </form>

</div>

</body>
</html>
