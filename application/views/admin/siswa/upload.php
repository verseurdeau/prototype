<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Import CSV Siswa</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-8">

<div class="max-w-xl mx-auto bg-white p-6 rounded-lg shadow">

    <h1 class="text-2xl font-bold mb-6">Import Data Siswa (CSV)</h1>

    <div class="bg-blue-50 text-blue-700 p-4 rounded mb-5">
        <p class="font-semibold mb-2">Format CSV wajib:</p>
        <pre class="text-sm">nama_siswa,nis,no_telp</pre>
        <pre class="text-sm">Budi,123456,628123456789</pre>
    </div>

    <form action="<?= base_url('admin/siswa/import'); ?>" method="POST" enctype="multipart/form-data">

    <div class="mb-4">
        <label class="block font-semibold mb-1">Pilih Kelas</label>
        <select name="kelas_id" required class="w-full border px-3 py-2 rounded">
            <option value="">-- Pilih Kelas --</option>
            <?php foreach ($kelas as $k): ?>
                <option value="<?= $k->kelas_id ?>">
                    <?= $k->nama_kelas ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="mb-4">
        <label class="block font-semibold mb-1">File CSV</label>
        <input type="file" name="file_siswa" accept=".csv" required>
    </div>

    <button class="bg-green-600 text-white px-5 py-2 rounded">
        Import Siswa
    </button>

</form>


</div>

</body>
</html>
