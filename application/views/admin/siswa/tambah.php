<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Siswa</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-8">

<div class="max-w-xl mx-auto bg-white p-6 rounded shadow">

    <h1 class="text-2xl font-bold mb-6">Tambah Siswa</h1>

    <form action="<?= base_url('admin/siswa/simpan_siswa'); ?>" method="POST">

        <div class="mb-4">
            <label class="font-semibold">Nama Siswa</label>
            <input type="text" name="nama_siswa" required class="w-full border px-3 py-2 rounded">
        </div>

        <div class="mb-4">
            <label class="font-semibold">NIS</label>
            <input type="text" name="nis" required class="w-full border px-3 py-2 rounded">
        </div>

        <div class="mb-4">
            <label class="font-semibold">Kelas</label>
            <input type="text" name="kelas" required class="w-full border px-3 py-2 rounded">
        </div>

        <div class="mb-6">
            <label class="font-semibold">No Telp (WA)</label>
            <input type="text" name="no_telp" required placeholder="628xxxx"
                   class="w-full border px-3 py-2 rounded">
        </div>

        <div class="flex justify-between">
            <a href="<?= base_url('admin/siswa'); ?>" class="text-gray-600">← Kembali</a>
            <button class="bg-blue-600 text-white px-5 py-2 rounded">Simpan</button>
        </div>

    </form>

</div>

</body>
</html>
