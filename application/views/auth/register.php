<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Daftar Sekolah - Presence.ID</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gradient-to-b from-blue-50 to-white">

<div class="min-h-screen flex items-center justify-center py-10 px-4">

    <div class="flex w-full max-w-6xl bg-white rounded-3xl shadow-lg overflow-hidden">

        <!-- ========================
             BAGIAN KIRI (TEKS WELCOME)
        ===========================-->
        <div class="hidden md:flex flex-col justify-center w-1/2 px-12 bg-gradient-to-b from-blue-50 to-white">
            <h1 class="text-4xl font-extrabold text-gray-900 leading-snug">
                Selamat Datang di <span class="text-blue-600">PRESENCE.ID</span>
            </h1>
            <p class="text-gray-600 text-lg mt-4">
                Presensi jadi mudah. Belajar jadi terarah.
            </p>
        </div>

        <!-- ========================
             BAGIAN KANAN (FORM)
        ===========================-->
        <div class="w-full md:w-1/2 p-10">

            <h2 class="text-3xl font-bold text-gray-800 mb-6">Daftar Sekolah</h2>

            <!-- Error -->
            <?php if (validation_errors()): ?>
            <div class="mb-4 p-4 bg-red-50 border border-red-200 rounded-lg">
                <p class="text-red-700 text-sm"><?= validation_errors(); ?></p>
            </div>
            <?php endif; ?>

            <!-- FORM -->
            <form action="<?= site_url('register/process'); ?>" method="POST" class="space-y-4">

                <!-- Nama Sekolah -->
                <div>
                    <label class="text-sm font-medium text-gray-700 mb-1">Nama Sekolah</label>
                    <input type="text" name="nama_sekolah"
                        class="w-full px-4 py-3 border rounded-lg focus:ring-2 focus:ring-blue-500"
                        placeholder="Masukkan Nama Sekolah">
                </div>

                <!-- NPSN -->
                <div>
                    <label class="text-sm font-medium text-gray-700 mb-1">NPSN</label>
                    <input type="text" name="npsn"
                        class="w-full px-4 py-3 border rounded-lg focus:ring-2 focus:ring-blue-500"
                        placeholder="Masukkan NPSN">
                </div>
                 <!-- NPSN -->
                <div>
                    <label class="text-sm font-medium text-gray-700 mb-1">Username</label>
                    <input type="text" name="username"
                        class="w-full px-4 py-3 border rounded-lg focus:ring-2 focus:ring-blue-500"
                        placeholder="Masukkan Username">
                </div>

                <!-- Alamat Sekolah -->
                <div>
                    <label class="text-sm font-medium text-gray-700 mb-1">Alamat Sekolah</label>
                    <textarea name="alamat" rows="2"
                        class="w-full px-4 py-3 border rounded-lg focus:ring-2 focus:ring-blue-500"
                        placeholder="Masukkan Alamat Sekolah"></textarea>
                </div>

                <!-- EMAIL & TELEPON -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                    <div>
                        <label class="text-sm font-medium text-gray-700 mb-1">Email</label>
                        <input type="email" name="email"
                            class="w-full px-4 py-3 border rounded-lg focus:ring-2 focus:ring-blue-500"
                            placeholder="Masukkan Email">
                    </div>

                    <div>
                        <label class="text-sm font-medium text-gray-700 mb-1">No. Telepon</label>
                        <input type="tel" name="telepon"
                            class="w-full px-4 py-3 border rounded-lg focus:ring-2 focus:ring-blue-500"
                            placeholder="Masukkan Nomor Telepon">
                    </div>

                </div>

                <!-- PASSWORD & CONFIRM -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                    <div>
                        <label class="text-sm font-medium text-gray-700 mb-1">Password</label>
                        <input type="password" name="password"
                            class="w-full px-4 py-3 border rounded-lg focus:ring-2 focus:ring-blue-500"
                            placeholder="Masukkan Password">
                    </div>

                    <div>
                        <label class="text-sm font-medium text-gray-700 mb-1">Konfirmasi Password</label>
                        <input type="password" name="password_confirm"
                            class="w-full px-4 py-3 border rounded-lg focus:ring-2 focus:ring-blue-500"
                            placeholder="Konfirmasi Password">
                    </div>

                </div>

                <!-- TERMS -->
                <div class="flex items-start space-x-2 text-sm">
                    <input type="checkbox" class="mt-1" required>
                    <p class="text-gray-600">
                        Saya menyetujui <a class="text-blue-600">Syarat & Ketentuan</a>
                        serta <a class="text-blue-600">Kebijakan Privasi</a>.
                    </p>
                </div>

                <!-- BUTTON -->
                <button type="submit"
                    class="w-full bg-blue-600 text-white py-3 rounded-lg font-semibold hover:bg-blue-700 transition">
                    Daftar Sekolah
                </button>

                <!-- LOGIN -->
                <p class="text-center mt-4 text-gray-600">
                    Sudah memiliki akun?
                    <a href="<?= base_url('auth/login'); ?>" class="text-blue-600 hover:text-blue-700">
                        Login Sekarang
                    </a>
                </p>

            </form>

        </div>

    </div>

</div>

</body>
</html>
