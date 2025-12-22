<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Kelas</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-8">

<div class="max-w-xl mx-auto bg-white p-6 rounded shadow">

    <h2 class="text-xl font-bold mb-6">Tambah Kelas</h2>

    <?php if ($this->session->flashdata('error')): ?>
        <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
            <?= $this->session->flashdata('error') ?>
        </div>
    <?php endif; ?>

    <form action="<?= base_url('admin/kelas/simpan'); ?>" method="POST">

        <!-- Nama Kelas -->
        <div class="mb-4">
            <label class="block mb-1 font-semibold">Nama Kelas</label>
            <input type="text"
                   name="nama_kelas"
                   class="w-full border px-3 py-2 rounded"
                   placeholder="Contoh: 10 IPA 1"
                   required>
        </div>

        <!-- Tahun Ajaran -->
        <div class="mb-6">
            <label class="block mb-1 font-semibold">Tahun Ajaran</label>
            <input type="text"
                   name="tahun_ajaran"
                   class="w-full border px-3 py-2 rounded"
                   placeholder="Contoh: 2024/2025"
                   required>
        </div>

        <div class="flex justify-between items-center">
            <a href="<?= base_url('admin/kelas'); ?>" class="text-gray-600">
                ← Kembali
            </a>
            <button type="submit"
                    class="bg-blue-600 text-white px-5 py-2 rounded hover:bg-blue-700">
                Simpan
            </button>
        </div>

    </form>

</div>

</body>
</html>
