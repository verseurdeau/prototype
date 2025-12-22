<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Guru</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-8">

<div class="max-w-xl mx-auto bg-white p-6 rounded-lg shadow">

    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold">Tambah Guru</h1>

        <!-- IMPORT CSV -->
        <a href="<?= base_url('admin/guru/upload'); ?>"
           class="bg-green-600 text-white px-4 py-2 rounded text-sm">
            Import CSV / XLSX
        </a>
    </div>

    <?php if ($this->session->flashdata('error')): ?>
        <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
            <?= $this->session->flashdata('error'); ?>
        </div>
    <?php endif; ?>

    <!-- FORM -->
    <form action="<?= base_url('admin/guru/simpan_guru'); ?>" method="POST">

        <div class="mb-4">
            <label class="block mb-1 font-semibold">Nama Guru</label>
            <input type="text" name="nama_guru" required
                   class="w-full border px-3 py-2 rounded">
        </div>

        <div class="mb-4">
            <label class="block mb-1 font-semibold">NIK</label>
            <input type="text" name="nik" required
                   class="w-full border px-3 py-2 rounded">
        </div>

        <div class="mb-6">
            <label class="block mb-1 font-semibold">No Telepon (WhatsApp)</label>
            <input type="text" name="no_telp" required
                   placeholder="628xxxxxxxxxx"
                   class="w-full border px-3 py-2 rounded">
        </div>

        <div class="flex justify-between">
            <a href="<?= base_url('admin/guru'); ?>" class="text-gray-600">
                ← Kembali
            </a>

            <button type="submit"
                    class="bg-blue-600 text-white px-5 py-2 rounded">
                Simpan
            </button>
        </div>

    </form>

</div>

</body>
</html>
