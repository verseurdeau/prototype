<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Daftar Sekolah - Presence.ID</title>

<!-- Tailwind -->
<script src="https://cdn.tailwindcss.com"></script>

<!-- Poppins -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<style>
  body {
    font-family: 'Poppins';
    font-weight: bold;     
  }

  .custom-gradient {
    background: linear-gradient(
      180deg,
      #DBF5FF 0%,
      #EEF2FF 50%,
      #A7E1FF 100%
    );
  }
</style>
</head>

<body class="custom-gradient min-h-screen">

<div class="min-h-screen flex items-center justify-center px-12">

  <div class="w-full max-w-[1280px] grid grid-cols-1 md:grid-cols-2 items-center gap-20">

    <!-- ================= LEFT TEXT ================= -->
    <div>
      <h4 class="text-[60px] text-gray-900 leading-snug">
        Selamat Datang di<br>
        <span class="text-[#0D6FB4]">PRESENCE.ID</span>
      </h4>
      <p class="text-[14.5px] text-gray-600 mt-3 font-medium">
        Presensi jadi mudah. Belajar jadi terarah.
      </p>
    </div>

    <!-- ================= FORM CARD ================= -->
    <div class="bg-white rounded-[28px] shadow-[0_10px_35px_rgba(0,0,0,0.08)] p-8">

      <h2 class="text-[18.5px] font-semibold text-gray-800 mb-5">
        Daftar Sekolah
      </h2>

      <!-- SUCCESS -->
<?php if ($this->session->flashdata('success')): ?>
<div class="mb-4 flex items-start gap-3 bg-green-50 border border-green-200
            rounded-xl px-4 py-3 text-green-800 text-[13.5px]">
  <i class="fa-solid fa-circle-check mt-[2px] text-green-600"></i>
  <p><?= $this->session->flashdata('success'); ?></p>
</div>
<?php endif; ?>

<!-- ERROR -->
<?php if ($this->session->flashdata('error')): ?>
<div class="mb-4 flex items-start gap-3 bg-red-50 border border-red-200
            rounded-xl px-4 py-3 text-red-800 text-[13.5px]">
  <i class="fa-solid fa-circle-xmark mt-[2px] text-red-600"></i>
  <p><?= $this->session->flashdata('error'); ?></p>
</div>
<?php endif; ?>


      <?php if (validation_errors()): ?>
      <div class="mb-4 p-3 bg-red-50 border border-red-200 rounded-lg">
        <p class="text-red-700 text-[12.5px]"><?= validation_errors(); ?></p>
      </div>
      <?php endif; ?>

      <form action="<?= site_url('register/process'); ?>" method="POST" class="space-y-4">

        <!-- Nama Sekolah -->
        <div>
          <label class="text-[12.5px] font-medium text-gray-700">Nama Sekolah</label>
          <div class="relative mt-1">
            <i class="fa-solid fa-school absolute left-4 top-1/2 -translate-y-1/2 text-[14px] text-[#0D6FB4]"></i>
            <input type="text" name="nama_sekolah"
              class="w-full pl-11 pr-4 py-[9px] text-[13.5px]
                     border border-gray-300 rounded-[12px]
                     placeholder:text-gray-400
                     focus:ring-2 focus:ring-[#0D6FB4] focus:border-transparent"
              placeholder="Masukkan Nama Sekolah">
          </div>
        </div>

        <!-- NPSN -->
        <div>
          <label class="text-[12.5px] font-medium text-gray-700">NPSN</label>
          <div class="relative mt-1">
            <i class="fa-solid fa-id-card absolute left-4 top-1/2 -translate-y-1/2 text-[14px] text-[#0D6FB4]"></i>
            <input type="text" name="npsn"
              class="w-full pl-11 pr-4 py-[9px] text-[13.5px]
                     border border-gray-300 rounded-[12px]
                     focus:ring-2 focus:ring-[#0D6FB4]"
              placeholder="Masukkan NPSN">
          </div>
        </div>

        <div>
                    <label class="text-sm font-medium text-gray-700 mb-1">Username</label>
                    <input type="text" name="username"
                        class="w-full px-4 py-3 border rounded-lg focus:ring-2 focus:ring-blue-500"
                        placeholder="Masukkan Username">
                </div>

        <!-- Alamat -->
        <div>
          <label class="text-[12.5px] font-medium text-gray-700">Alamat Sekolah</label>
          <div class="relative mt-1">
            <i class="fa-solid fa-location-dot absolute left-4 top-3 text-[14px] text-[#0D6FB4]"></i>
            <textarea name="alamat" rows="2"
              class="w-full pl-11 pr-4 py-[9px] text-[13.5px]
                     border border-gray-300 rounded-[12px]
                     focus:ring-2 focus:ring-[#0D6FB4]"
              placeholder="Masukkan Alamat Sekolah"></textarea>
          </div>
        </div>

        <!-- Email & Telp -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
          <div>
            <label class="text-[12.5px] font-medium text-gray-700">Email</label>
            <div class="relative mt-1">
              <i class="fa-solid fa-envelope absolute left-4 top-1/2 -translate-y-1/2 text-[14px] text-[#0D6FB4]"></i>
              <input type="email" name="email"
                class="w-full pl-11 pr-4 py-[9px] text-[13.5px]
                       border border-gray-300 rounded-[12px]
                       focus:ring-2 focus:ring-[#0D6FB4]"
                placeholder="Masukkan Email">
            </div>
          </div>

          <div>
            <label class="text-[12.5px] font-medium text-gray-700">No. Telepon</label>
            <div class="relative mt-1">
              <i class="fa-solid fa-phone absolute left-4 top-1/2 -translate-y-1/2 text-[14px] text-[#0D6FB4]"></i>
              <input type="tel" name="no_telp"
                class="w-full pl-11 pr-4 py-[9px] text-[13.5px]
                       border border-gray-300 rounded-[12px]
                       focus:ring-2 focus:ring-[#0D6FB4]"
                placeholder="Masukkan No. Telp">
            </div>
          </div>
        </div>

        <!-- Password -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
          <div>
            <label class="text-[12.5px] font-medium text-gray-700">Password</label>
            <div class="relative mt-1">
              <i class="fa-solid fa-lock absolute left-4 top-1/2 -translate-y-1/2 text-[14px] text-[#0D6FB4]"></i>
              <input type="password" name="password"
                class="w-full pl-11 pr-4 py-[9px] text-[13.5px]
                       border border-gray-300 rounded-[12px]
                       focus:ring-2 focus:ring-[#0D6FB4]"
                placeholder="Masukkan Password">
            </div>
          </div>

          <div>
            <label class="text-[12.5px] font-medium text-gray-700">Konfirmasi Password</label>
            <div class="relative mt-1">
              <i class="fa-solid fa-lock absolute left-4 top-1/2 -translate-y-1/2 text-[14px] text-[#0D6FB4]"></i>
              <input type="password" name="password_confirm"
                class="w-full pl-11 pr-4 py-[9px] text-[13.5px]
                       border border-gray-300 rounded-[12px]
                       focus:ring-2 focus:ring-[#0D6FB4]"
                placeholder="Konfirmasi Password">
            </div>
          </div>
        </div>

        <!-- Terms -->
        <div class="flex items-start gap-2 text-[12.5px] text-gray-600">
          <input type="checkbox" class="mt-[3px] accent-[#0D6FB4]" required>
          <p>
            Saya menyetujui
            <span class="text-[#0D6FB4] font-semibold">Syarat & Ketentuan</span>
            serta
            <span class="text-[#0D6FB4] font-semibold">Kebijakan Privasi</span>
          </p>
        </div>

        <!-- Button -->
        <button type="submit"
          class="w-full mt-2 bg-[#0D6FB4] text-white
                 py-[10px] text-[14.5px] font-semibold
                 rounded-[14px] hover:bg-[#0A5A9C] transition">
          Daftar Sekolah
        </button>

        <!-- Login -->
        <p class="text-center text-[12.5px] text-gray-600 mt-4">
          Sudah memiliki akun?
          <a href="<?= base_url('auth/login'); ?>" class="text-[#0D6FB4] font-semibold">
            Login Sekarang
          </a>
        </p>

      </form>
    </div>

  </div>
</div>

</body>
</html>
