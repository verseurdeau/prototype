<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Kelas</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-8">

<div class="max-w-5xl mx-auto">

    <!-- HEADER -->
    <div class="bg-white rounded-xl shadow p-6 mb-6">
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">
                    Detail Kelas
                </h1>
                <p class="text-gray-500 mt-1">
                    Informasi kelas dan daftar siswa
                </p>
            </div>

            <a href="<?= base_url('admin/kelas'); ?>"
               class="text-blue-600 hover:underline">
                ← Kembali ke Data Kelas
            </a>
        </div>

        <hr class="my-4">

        <!-- INFO KELAS -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="bg-blue-50 p-4 rounded-lg">
                <p class="text-sm text-gray-500">Nama Kelas</p>
                <p class="text-lg font-semibold text-gray-800">
                    <?= $kelas->nama_kelas ?>
                </p>
            </div>

            <div class="bg-green-50 p-4 rounded-lg">
                <p class="text-sm text-gray-500">Tahun Ajaran</p>
                <p class="text-lg font-semibold text-gray-800">
                    <?= $kelas->tahun_ajaran ?>
                </p>
            </div>

            <div class="bg-purple-50 p-4 rounded-lg">
                <p class="text-sm text-gray-500">Jumlah Siswa</p>
                <p class="text-lg font-semibold text-gray-800">
                    <?= count($siswa) ?> Siswa
                </p>
            </div>
        </div>
    </div>

    <!-- DAFTAR SISWA -->
    <div class="bg-white rounded-xl shadow p-6">
        <h2 class="text-xl font-bold text-gray-800 mb-4">
            Daftar Siswa
        </h2>

        <div class="overflow-x-auto">
            <table class="w-full border border-gray-200 rounded-lg overflow-hidden">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="px-4 py-3 text-left text-sm font-semibold">No</th>
                        <th class="px-4 py-3 text-left text-sm font-semibold">Nama Siswa</th>
                        <th class="px-4 py-3 text-left text-sm font-semibold">NIS</th>
                        <th class="px-4 py-3 text-left text-sm font-semibold">No Telp</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    <?php if (!empty($siswa)): ?>
                        <?php foreach ($siswa as $i => $s): ?>
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3"><?= $i + 1 ?></td>
                            <td class="px-4 py-3 font-medium"><?= $s->nama_siswa ?></td>
                            <td class="px-4 py-3"><?= $s->nis ?></td>
                            <td class="px-4 py-3"><?= $s->no_telp ?></td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="4" class="text-center py-6 text-gray-500">
                                Belum ada siswa di kelas ini
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

</body>
</html>
