<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard Siswa</title>

<script src="https://cdn.tailwindcss.com"></script>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<style>
  body { font-family: 'Poppins', sans-serif; }
</style>
</head>

<body class="bg-[#F6F9FC]">

<div class="min-h-screen flex">

  <!-- ================= SIDEBAR ================= -->
  <aside id="sidebar"
    class="fixed lg:static inset-y-0 left-0 z-40
           w-64 bg-white border-r flex-col
           transform -translate-x-full lg:translate-x-0
           transition-transform duration-300">

    <div class="px-6 py-6 border-b">
      <h1 class="text-xl font-bold text-[#0D6FB4]">PRESENCE.ID</h1>
    </div>

    <nav class="px-4 py-6 space-y-1 text-sm">
      <a class="flex items-center gap-3 px-4 py-3 rounded-xl bg-[#0D6FB4]/10 text-[#0D6FB4] font-semibold">
        <i class="fa-solid fa-house"></i> Dashboard
      </a>
      <a class="flex items-center gap-3 px-4 py-3 rounded-xl text-gray-600 hover:bg-gray-100">
        <i class="fa-solid fa-calendar-days"></i> Jadwal
      </a>
      <a class="flex items-center gap-3 px-4 py-3 rounded-xl text-gray-600 hover:bg-gray-100">
        <i class="fa-solid fa-clock-rotate-left"></i> Riwayat Presensi
      </a>
    </nav>
  </aside>

  <!-- OVERLAY (MOBILE) -->
  <div id="overlay"
       class="fixed inset-0 bg-black/40 z-30 hidden lg:hidden"
       onclick="toggleSidebar()"></div>

  <!-- ================= MAIN ================= -->
  <main class="flex-1">

    <!-- TOPBAR (MOBILE) -->
    <header class="lg:hidden bg-white border-b px-4 py-3 flex justify-between items-center">
      <h1 class="text-lg font-bold text-[#0D6FB4]">PRESENCE.ID</h1>
      <button onclick="toggleSidebar()" class="text-gray-600">
        <i class="fa-solid fa-bars text-xl"></i>
      </button>
    </header>

    <!-- CONTENT -->
    <div class="px-4 sm:px-6 lg:px-10 py-6 lg:py-8">

      <!-- HEADER -->
      <div class="mb-8">
        <h2 class="text-xl lg:text-2xl font-semibold text-gray-900">
          Selamat datang, Delphi 👋
        </h2>
        <p class="text-sm text-gray-500 mt-1">
          Senin, 12 Agustus 2025
        </p>
      </div>

      <!-- STATS -->
      <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 lg:gap-6 mb-8">

        <div class="bg-white rounded-xl p-4 lg:p-6 shadow-sm">
          <p class="text-xs text-gray-500">Status Hari Ini</p>
          <h3 class="text-lg font-semibold text-green-600 mt-1">Hadir</h3>
        </div>

        <div class="bg-white rounded-xl p-4 lg:p-6 shadow-sm">
          <p class="text-xs text-gray-500">Total Hadir</p>
          <h3 class="text-lg font-semibold text-gray-800 mt-1">120 Hari</h3>
        </div>

        <div class="bg-white rounded-xl p-4 lg:p-6 shadow-sm">
          <p class="text-xs text-gray-500">Izin / Alpha</p>
          <h3 class="text-lg font-semibold text-gray-800 mt-1">3 / 1</h3>
        </div>

        <div class="bg-white rounded-xl p-4 lg:p-6 shadow-sm">
          <p class="text-xs text-gray-500">Kehadiran</p>
          <div class="mt-2">
            <div class="h-2 bg-gray-200 rounded-full">
              <div class="h-full bg-[#0D6FB4] rounded-full" style="width:92%"></div>
            </div>
            <p class="text-xs text-gray-500 mt-1">92%</p>
          </div>
        </div>

      </div>

      <!-- PRESENSI -->
      <div class="bg-gradient-to-r from-[#0D6FB4] to-blue-500
                  rounded-2xl p-6 lg:p-8 text-white mb-8
                  flex flex-col lg:flex-row gap-4
                  lg:justify-between lg:items-center">

        <div>
          <h3 class="text-xl lg:text-2xl font-semibold">
            Presensi Hari Ini
          </h3>
          <p class="text-sm opacity-90 mt-1">
            Scan QR sebelum jam pelajaran dimulai
          </p>
        </div>

        <button class="bg-white text-[#0D6FB4]
                       px-6 py-3 rounded-xl
                       font-semibold text-sm
                       hover:bg-gray-100 transition">
          <i class="fa-solid fa-qrcode mr-2"></i> Scan QR
        </button>
      </div>

      <!-- CONTENT GRID -->
      <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        <!-- JADWAL -->
        <div class="bg-white rounded-2xl p-6 shadow-sm">
          <h3 class="font-semibold text-gray-900 mb-4">Jadwal Hari Ini</h3>
          <div class="space-y-3 text-sm">
            <div class="flex justify-between">
              <span>Matematika</span>
              <span class="text-gray-500">09:00 – 10:30</span>
            </div>
            <div class="flex justify-between">
              <span>Fisika</span>
              <span class="text-gray-500">11:00 – 12:30</span>
            </div>
            <div class="flex justify-between">
              <span>Kimia</span>
              <span class="text-gray-500">14:00 – 16:00</span>
            </div>
          </div>
        </div>

        <!-- AKTIVITAS -->
        <div class="bg-white rounded-2xl p-6 shadow-sm">
          <h3 class="font-semibold text-gray-900 mb-4">Aktivitas Terakhir</h3>
          <ul class="space-y-3 text-sm text-gray-600">
            <li>✅ Presensi Matematika • 09:02</li>
            <li>📅 Melihat Jadwal</li>
            <li>📊 Cek Riwayat Presensi</li>
          </ul>
        </div>

      </div>

    </div>
  </main>
</div>

<!-- ================= SCRIPT ================= -->
<script>
  function toggleSidebar() {
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('overlay');

    sidebar.classList.toggle('-translate-x-full');
    overlay.classList.toggle('hidden');
  }
</script>

</body>
</html>
