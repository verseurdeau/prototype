<!DOCTYPE html>
<html>
<head>
    <title>Tambah Jadwal</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-8">

<div class="max-w-2xl mx-auto bg-white p-6 rounded shadow">

    <h2 class="text-xl font-bold mb-4">Tambah Jadwal</h2>

    <form action="<?= base_url('admin/jadwal/simpan_jadwal'); ?>" method="POST">

        <select name="guru_id" class="w-full border p-2 mb-3" required>
            <option value="">Pilih Guru</option>
            <?php foreach ($guru as $g): ?>
                <option value="<?= $g->guru_id ?>"><?= $g->nama_guru ?></option>
            <?php endforeach; ?>
        </select>

        <select name="mapel_id" class="w-full border p-2 mb-3" required>
            <option value="">Pilih Mapel</option>
            <?php foreach ($mapel as $m): ?>
                <option value="<?= $m->mapel_id ?>"><?= $m->nama_mapel ?></option>
            <?php endforeach; ?>
        </select>

        <input type="text" name="kelas" placeholder="Kelas"
               class="w-full border p-2 mb-3" required>

        <select name="hari" class="w-full border p-2 mb-3">
            <option>Senin</option>
            <option>Selasa</option>
            <option>Rabu</option>
            <option>Kamis</option>
            <option>Jumat</option>
        </select>

        <div class="flex gap-3 mb-4">
            <input type="time" name="jam_mulai" class="border p-2 w-1/2" required>
            <input type="time" name="jam_selesai" class="border p-2 w-1/2" required>
        </div>

        <div class="flex justify-between">
            <a href="<?= base_url('admin/jadwal'); ?>">← Kembali</a>
            <button class="bg-blue-600 text-white px-4 py-2 rounded">
                Simpan Jadwal
            </button>
        </div>

    </form>

</div>

</body>
</html>
