<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>PRESENCE.ID — Presensi Sekolah dengan QR Code</title>
  <!-- Tailwind CSS -->
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <!-- Font Awesome for icons -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    * {
      box-sizing: border-box;
    }
    
    body {
      font-family: 'Poppins', sans-serif;
      color: #0b2540;
      background: #fff;
    }
    
    /* Modal Styles */
    .modal {
      display: none;
      position: fixed;
      z-index: 1000;
      left: 0;
      top: 0;
      width: 100%;
      height: 100%;
      background-color: rgba(0, 0, 0, 0.5);
      align-items: center;
      justify-content: center;
    }
    
    .modal.show {
      display: flex;
    }
    
    .modal-dialog {
      background: white;
      border-radius: 12px;
      max-width: 400px;
      width: 90%;
      box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
    }

    .modal-header {
      padding: 20px 24px;
      border-bottom: 1px solid #e5e7eb;
      display: flex;
      justify-content: space-between;
      align-items: center;
      font-weight: 600;
    }
    
    .modal-body {
      padding: 24px;
      text-align: center;
    }
    
    .btn-close {
      background: none;
      border: none;
      font-size: 24px;
      cursor: pointer;
      color: #6b7280;
    }
    
    .btn-close:hover {
      color: #374151;
    }
    
    /* Hero background gradient */
    .hero-bg {
      background: radial-gradient(600px 360px at 2% 15%, rgba(13, 111, 180, 0.06), transparent 22%),
                  radial-gradient(500px 300px at 95% 30%, rgba(13, 111, 180, 0.04), transparent 18%),
                  linear-gradient(135deg, #EEF2FF 0%, #F8FCFF 42%, #DBF2FB 100%);
    }
    
    /* Steps section background */
    .steps-bg {
      background: radial-gradient(600px 360px at 2% 15%, rgba(13, 111, 180, 0.06), transparent 22%),
                  radial-gradient(500px 300px at 95% 30%, rgba(13, 111, 180, 0.04), transparent 18%),
                  linear-gradient(135deg, #EEF2FF 0%, #F8FCFF 42%, #DBF2FB 100%);
    }
    
    /* Custom button styles to match design */
    .cta-play {
      display: inline-flex;
      align-items: center;
      gap: 10px;
      background: #0D6FB4;
      color: #fff;
      padding: 12px 18px;
      border-radius: 10px;
      text-decoration: none;
      font-weight: 500;
    }
    
    .cta-demo {
      display: inline-flex;
      align-items: center;
      gap: 12px;
      padding: 10px 20px;
      border-radius: 14px;
      border: 2px solid #0D6FB4;
      color: #0D6FB4;
      background: #EAF8FF;
      font-weight: 500;
      text-decoration: none;
    }
    
    .cta-demo .demo-icon {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      width: 20px;
      height: 20px;
      background: transparent;
      color: #0D6FB4;
      border-radius: 4px;
      font-size: 16px;
    }
    
    .cta-demo .demo-label {
      display: inline-block;
      padding-left: 6px;
    }
    
    /* Card feature styles */
    .card-feature {
      background: #ffffff;
      border-radius: 12px;
      padding: 22px;
      box-shadow: 0 10px 30px rgba(9, 30, 60, 0.06);
      width: 100%;
    }
    
    .card-feature .icon {
      width: 44px;
      height: 44px;
      border-radius: 10px;
      background: #e8f6ff;
      display: flex;
      align-items: center;
      justify-content: center;
      color: #0D6FB4;
      font-size: 18px;
      margin-bottom: 12px;
    }
    
    .feature-list {
      list-style: none;
      padding: 10px 0 0;
      margin: 10px 0 0;
    }
    
    .feature-list li {
      display: flex;
      align-items: center;
      gap: 8px;
      padding: 6px 0;
      color: #6b7280;
      font-size: 14px;
    }
    
    .feature-list li .check {
      color: #0FB070;
      flex: 0 0 18px;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      font-size: 16px;
    }
    
    /* Step circle styles */
    .step-circle {
      width: 62px;
      height: 62px;
      border-radius: 9999px;
      background: #0D6FB4;
      display: flex;
      align-items: center;
      justify-content: center;
      color: #fff;
      font-weight: 600;
      margin: 0 auto 12px;
    }
    
    /* Plan card styles */
    .plan-card {
      background: #fff;
      border-radius: 12px;
      padding: 20px 26px;
      width: 100%;
      box-shadow: 0 10px 30px rgba(9, 30, 60, 0.06);
    }
    
    .plan-card.featured {
      border: 2px solid #0D6FB4;
      box-shadow: 0 28px 60px rgba(11, 99, 165, 0.12);
    }

    .logo-img {
      display: block;
      height: 110px; 
      width: auto;
      object-fit: contain;
      transform: scale(1.6); /* visual enlargement without affecting layout box */
      transform-origin: left center;
      transition: transform 120ms ease;
    }

    @media (max-width: 768px) {
      .logo-img {
        height: 44px;
        transform: scale(1.25);
      }
    }
    
    .site-header {
      height: 64px;
    }

    .site-header .container {
      height: 100%;
      padding-top: 0;
      padding-bottom: 0;
      display: flex;
      align-items: center;
    }
  </style>
</head>
<body>
  <!-- Header -->
  <header class="bg-white border-b border-blue-50 site-header">
    <div class="container mx-auto px-4 md:px-6 flex justify-between items-center">
      <a class="logo flex items-center gap-2" aria-label="Presence.ID">
        <?php
          $logo_path = 'assets/logopres.png';
          if (file_exists(FCPATH . $logo_path) || file_exists($logo_path)) {
            $src = $logo_path;
            echo '<img src="' . $src . '" alt="Presence.ID" class="logo-img" />';
          } else {
            echo '<svg viewBox="0 0 120 28" xmlns="http://www.w3.org/2000/svg" class="h-8"><path d="M6 14c0-6 10-10 30-10s30 4 30 10-10 10-30 10S6 20 6 14z" fill="#e6f6ff"/></svg>';
          }
        ?>
      </a>
      
      <nav class="hidden md:flex items-center gap-6 text-gray-700">
        <a href="#" class="text-sm hover:text-blue-600 transition">Beranda</a>
        <a href="#fitur" class="text-sm hover:text-blue-600 transition">Fitur</a>
        <a href="#cara" class="text-sm hover:text-blue-600 transition">Tentang</a>
        <a href="#harga" class="text-sm hover:text-blue-600 transition">Harga</a>
        <a href="#kontak" class="text-sm hover:text-blue-600 transition">Kontak</a>
      </nav>
      
      <div class="flex items-center space-x-4">
        <a href="<?= base_url('auth/login'); ?>" class="text-[#0D6FB4] font-medium hover:text-[#0D6FB4] transition text-sm">Masuk</a>
        <a href="<?= base_url('auth/register'); ?>" class="bg-[#0D6FB4] text-white px-4 py-2 rounded-lg shadow hover:bg-[#0B5F9A] transition text-sm">
          Daftar
        </a>
      </div>
      
      <!-- Mobile menu button -->
      <button id="mobileMenuBtn" class="md:hidden text-gray-700">
        <i class="bi bi-list text-xl"></i>
      </button>
    </div>
    
    <!-- Mobile menu -->
    <div id="mobileMenu" class="md:hidden bg-white border-t border-gray-100 px-4 py-4 hidden">
      <div class="flex flex-col space-y-4">
        <a href="#" class="text-gray-700 hover:text-blue-600 transition">Beranda</a>
        <a href="#fitur" class="text-gray-700 hover:text-blue-600 transition">Fitur</a>
        <a href="#cara" class="text-gray-700 hover:text-blue-600 transition">Tentang</a>
        <a href="#harga" class="text-gray-700 hover:text-blue-600 transition">Harga</a>
        <a href="#kontak" class="text-gray-700 hover:text-blue-600 transition">Kontak</a>
      </div>
    </div>
  </header>

  <!-- Hero Section -->
  <section class="hero-bg pt-16 pb-16 md:pt-24 md:pb-20">
    <div class="container mx-auto px-4 md:px-6">
      <div class="max-w-4xl mx-auto text-center">
        <h1 class="text-3xl md:text-4xl lg:text-5xl font-bold text-gray-900 mb-4 md:mb-6">
          Presensi Siswa Jadi <span class="text-[#0D6FB4]">Lebih Mudah</span><br class="hidden md:block"/> dengan QR Code
        </h1>
        <p class="text-gray-600 text-base md:text-lg mb-8 md:mb-10 max-w-3xl mx-auto">
          Platform presensi digital berbasis QR Code yang memudahkan sekolah mengelola kehadiran siswa secara real-time, akurat, dan efisien.
        </p>
        
        <div class="flex flex-col sm:flex-row justify-center items-center gap-4 mb-8 md:mb-10">
          <a href="#" class="cta-play">
            <i class="bi bi-play-fill"></i> Mulai Gratis Sekarang
          </a>
          <a href="#" id="showDemo" class="cta-demo">
            <span class="demo-icon"><i class="bi bi-camera-video-fill"></i></span>
            <span class="demo-label">Lihat Demo</span>
          </a>
        </div>
        
        <div class="flex flex-wrap justify-center items-center gap-6 md:gap-8 text-green-600 text-sm md:text-base">
          <div class="flex items-center gap-2">
            <i class="bi bi-check-circle-fill"></i>
            <span>Setup 5 menit</span>
          </div>
          <div class="flex items-center gap-2">
            <!-- Refined outlined split-color shield -->
            <svg width="20" height="20" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
              <defs>
                <clipPath id="split-left"><rect x="0" y="0" width="12" height="24" /></clipPath>
              </defs>
              <path d="M12 2c-1 0-2 .2-2.9.5C7.4 3 6.3 3.4 5.4 4c-1.2.8-2 2.2-2 3.6v3.2c0 5 3.5 9.5 8.6 11 5.1-1.5 8.6-6 8.6-11V7.6c0-1.4-.8-2.8-2-3.6-.9-.6-1.9-1-3.1-1.5C14 2.2 13 2 12 2z" fill="#FFFFFF" />
              <path clip-path="url(#split-left)" d="M12 2c-1 0-2 .2-2.9.5C7.4 3 6.3 3.4 5.4 4c-1.2.8-2 2.2-2 3.6v3.2c0 5 3.5 9.5 8.6 11 5.1-1.5 8.6-6 8.6-11V7.6c0-1.4-.8-2.8-2-3.6-.9-.6-1.9-1-3.1-1.5C14 2.2 13 2 12 2z" fill="#0FB070" />
              <path d="M12 2c-1 0-2 .2-2.9.5C7.4 3 6.3 3.4 5.4 4c-1.2.8-2 2.2-2 3.6v3.2c0 5 3.5 9.5 8.6 11 5.1-1.5 8.6-6 8.6-11V7.6c0-1.4-.8-2.8-2-3.6-.9-.6-1.9-1-3.1-1.5C14 2.2 13 2 12 2z" fill="none" stroke="#0FB070" stroke-width="1" stroke-linejoin="round" />
            </svg>
            <span>Data aman</span>
          </div>
          <div class="flex items-center gap-2">
            <i class="bi bi-headset"></i>
            <span>Support 24/7</span>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Features Section -->
  <section id="fitur" class="py-16 md:py-20 bg-white">
    <div class="container mx-auto px-4 md:px-6">
      <div class="text-center mb-12 md:mb-16">
        <h3 class="text-2xl md:text-3xl font-bold text-gray-900 mb-4">Fitur Unggulan PRESENCE.ID</h3>
        <p class="text-gray-600 max-w-2xl mx-auto">
          Solusi lengkap untuk mengelola presensi siswa dengan teknologi QR Code yang modern dan mudah digunakan.
        </p>
      </div>
      
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 md:gap-8 max-w-6xl mx-auto">
        <div class="card-feature">
          <div class="icon"><i class="bi bi-qr-code"></i></div>
          <h6 class="text-lg font-semibold text-gray-900 mb-2">QR Code Generator</h6>
          <p class="text-gray-600 text-sm mb-4">Generate QR Code unik untuk setiap kelas dan mata pelajaran secara otomatis.</p>
          <ul class="feature-list">
            <li><span class="check">✓</span><span>QR Code dinamis</span></li>
            <li><span class="check">✓</span><span>Keamanan tinggi</span></li>
          </ul>
        </div>
        
        <div class="card-feature">
          <div class="icon"><i class="bi bi-phone"></i></div>
          <h6 class="text-lg font-semibold text-gray-900 mb-2">Mobile Friendly</h6>
          <p class="text-gray-600 text-sm mb-4">Akses mudah melalui smartphone untuk scan QR Code presensi.</p>
          <ul class="feature-list">
            <li><span class="check">✓</span><span>Responsive design</span></li>
            <li><span class="check">✓</span><span>Offline capable</span></li>
          </ul>
        </div>
        
        <div class="card-feature">
          <div class="icon"><i class="bi bi-graph-up"></i></div>
          <h6 class="text-lg font-semibold text-gray-900 mb-2">Real-time Analytics</h6>
          <p class="text-gray-600 text-sm mb-4">Dashboard analitik real-time untuk monitoring kehadiran siswa.</p>
          <ul class="feature-list">
            <li><span class="check">✓</span><span>Laporan otomatis</span></li>
            <li><span class="check">✓</span><span>Export data</span></li>
          </ul>
        </div>
      </div>
    </div>
  </section>

  <!-- Steps Section -->
  <section id="cara" class="steps-bg py-16 md:py-20">
    <div class="container mx-auto px-4 md:px-6">
      <div class="text-center mb-12 md:mb-16">
        <h2 class="text-2xl md:text-3xl font-bold text-gray-900 mb-4">Cara Kerja</h2>
        <p class="text-gray-600 max-w-2xl mx-auto">
          Tiga langkah mudah untuk memulai presensi digital
        </p>
      </div>
      
      <div class="grid grid-cols-1 md:grid-cols-3 gap-8 md:gap-12 max-w-4xl mx-auto">
        <div class="text-center">
          <div class="step-circle">1</div>
          <h4 class="text-xl font-semibold text-gray-900 mb-3">Daftar Akun</h4>
          <p class="text-gray-600 text-sm md:text-base">
            Buat akun sekolah dan tambahkan data siswa ke dalam sistem
          </p>
        </div>
        
        <div class="text-center">
          <div class="step-circle">2</div>
          <h4 class="text-xl font-semibold text-gray-900 mb-3">Generate QR Code</h4>
          <p class="text-gray-600 text-sm md:text-base">
            Sistem akan membuat QR Code unik untuk setiap kelas dan jadwal
          </p>
        </div>
        
        <div class="text-center">
          <div class="step-circle">3</div>
          <h4 class="text-xl font-semibold text-gray-900 mb-3">Scan & Hadir</h4>
          <p class="text-gray-600 text-sm md:text-base">
            Siswa scan QR Code dan kehadiran tercatat otomatis
          </p>
        </div>
      </div>
    </div>
  </section>

  <!-- Pricing Section -->
  <section id="harga" class="py-16 md:py-20 bg-white">
    <div class="container mx-auto px-4 md:px-6">
      <div class="text-center mb-12 md:mb-16">
        <h2 class="text-2xl md:text-3xl font-bold text-gray-900 mb-4">
          Solusi <span class="text-[#0D6FB4]">Presensi</span> Anti Ribet<br>
          Harga Nggak Bikin <span class="text-[#0D6FB4]">Nyesek</span>
        </h2>
        <p class="text-gray-600 max-w-2xl mx-auto">
          Pilih paket yang sesuai dengan kebutuhan sekolah Anda
        </p>
      </div>
      
      <div class="grid grid-cols-1 md:grid-cols-3 gap-6 md:gap-8 max-w-6xl mx-auto">
        <!-- Basic Plan -->
        <div class="plan-card">
          <h3 class="text-xl font-semibold text-gray-900 mb-1">Basic</h3>
          <p class="text-3xl font-bold text-[#0D6FB4] mb-4">FREE</p>
          <p class="text-gray-500 mb-6 text-sm">Untuk sekolah dengan 1-7 kelas</p>
          
          <ul class="text-left space-y-3 mb-8">
            <li class="flex items-center gap-2 text-gray-700"><span class="text-green-500"><i class="fas fa-check"></i></span> Hingga 6 kelas</li>
            <li class="flex items-center gap-2 text-gray-700"><span class="text-green-500"><i class="fas fa-check"></i></span> 250 siswa</li>
            <li class="flex items-center gap-2 text-gray-700"><span class="text-green-500"><i class="fas fa-check"></i></span> QR Code Scanner</li>
            <li class="flex items-center gap-2 text-gray-700"><span class="text-green-500"><i class="fas fa-check"></i></span> Laporan Basic</li>
            <li class="flex items-center gap-2 text-gray-700"><span class="text-green-500"><i class="fas fa-check"></i></span> Support Email</li>
          </ul>
          
          <button class="w-full bg-gray-100 hover:bg-gray-200 text-gray-800 py-3 rounded-lg font-medium transition duration-300">
            Pilih Paket
          </button>
        </div>
        
        <!-- Pro Plan -->
        <div class="plan-card featured md:transform md:scale-105">
          <div class="absolute -top-3 left-1/2 transform -translate-x-1/2">
            <span class="bg-[#0D6FB4] text-white text-xs px-4 py-1 rounded-full font-medium">
              Terpopuler
            </span>
          </div>
          
          <h3 class="text-xl font-semibold text-gray-900 mb-1">Pro</h3>
          <p class="text-3xl font-bold text-[#0D6FB4] mb-1">Rp 300K<span class="text-base font-normal text-gray-500">/bulan</span></p>
          <p class="text-gray-500 mb-6 text-sm">Untuk sekolah dengan 7-18 kelas</p>
          
          <ul class="text-left space-y-3 mb-8">
            <li class="flex items-center gap-2 text-gray-700"><span class="text-green-500"><i class="fas fa-check"></i></span> Hingga 18 kelas</li>
            <li class="flex items-center gap-2 text-gray-700"><span class="text-green-500"><i class="fas fa-check"></i></span> 650 siswa</li>
            <li class="flex items-center gap-2 text-gray-700"><span class="text-green-500"><i class="fas fa-check"></i></span> Semua fitur Basic</li>
            <li class="flex items-center gap-2 text-gray-700"><span class="text-green-500"><i class="fas fa-check"></i></span> Laporan Advanced</li>
            <li class="flex items-center gap-2 text-gray-700"><span class="text-green-500"><i class="fas fa-check"></i></span> Support Priority</li>
          </ul>
          
          <button class="w-full bg-[#0D6FB4] hover:bg-[#0b5f9a] text-white py-3 rounded-lg font-medium transition duration-300">
            Pilih Paket
          </button>
        </div>
        
        <!-- Enterprise Plan -->
        <div class="plan-card">
          <h3 class="text-xl font-semibold text-gray-900 mb-1">Enterprise</h3>
          <p class="text-3xl font-bold text-[#0D6FB4] mb-4">CUSTOM</p>
          <p class="text-gray-500 mb-6 text-sm">Untuk sekolah besar</p>
          
          <ul class="text-left space-y-3 mb-8">
            <li class="flex items-center gap-2 text-gray-700"><span class="text-green-500"><i class="fas fa-check"></i></span> Unlimited kelas</li>
            <li class="flex items-center gap-2 text-gray-700"><span class="text-green-500"><i class="fas fa-check"></i></span> Unlimited siswa</li>
            <li class="flex items-center gap-2 text-gray-700"><span class="text-green-500"><i class="fas fa-check"></i></span> Semua fitur Pro</li>
            <li class="flex items-center gap-2 text-gray-700"><span class="text-green-500"><i class="fas fa-check"></i></span> Custom Branding</li>
            <li class="flex items-center gap-2 text-gray-700"><span class="text-green-500"><i class="fas fa-check"></i></span> Dedicated Support</li>
          </ul>
          
          <button class="w-full bg-gray-100 hover:bg-gray-200 text-gray-800 py-3 rounded-lg font-medium transition duration-300">
            Pilih Paket
          </button>
        </div>
      </div>
    </div>
  </section>

  <!-- Footer -->
  <footer class="bg-[#2B3E65] text-gray-200">
    <div class="max-w-7xl mx-auto px-6 md:px-8 py-10">
      <div class="grid grid-cols-1 md:grid-cols-5 gap-8 items-start">
        <div class="md:col-span-2">
          <h4 class="text-white font-semibold mb-3">Presence.ID</h4>
          <p class="text-gray-300 text-sm max-w-md">Sistem presensi QR Code terdepan untuk sekolah modern di Indonesia.</p>
        </div>

        <div>
          <h5 class="text-white font-semibold mb-3">Produk</h5>
          <ul class="text-gray-300 text-sm space-y-2">
            <li>Fitur</li>
            <li>Harga</li>
            <li>Demo</li>
          </ul>
        </div>

        <div>
          <h5 class="text-white font-semibold mb-3">Dukungan</h5>
          <ul class="text-gray-300 text-sm space-y-2">
            <li>Bantuan</li>
            <li>Dokumentasi</li>
            <li>Kontak</li>
          </ul>
        </div>

        <div class="flex flex-col md:items-end">
          <div>
            <h5 class="text-white font-semibold mb-3">Kontak</h5>
            <div class="text-gray-300 text-sm space-y-2 mb-4">
              <div class="flex items-center gap-3"><i class="bi bi-envelope-fill"></i><span>info@presence.id</span></div>
              <div class="flex items-center gap-3"><i class="bi bi-telephone-fill"></i><span>+62 21 1234 5678</span></div>
              <div class="flex items-center gap-3"><i class="bi bi-geo-alt-fill"></i><span>Yogyakarta, Indonesia</span></div>
            </div>
          </div>

          <!-- Ikuti Kami block removed per request -->
        </div>
      </div>

      <div class="border-t border-[#223142] mt-8 pt-6">
        <p class="text-center text-gray-400 text-sm">© 2024 Presence.ID. Semua hak dilindungi.</p>
      </div>
    </div>
  </footer>

  <!-- Modal -->
  <div id="qrModal" class="modal" role="dialog">
    <div class="modal-dialog">
      <div>
        <div class="modal-header">
          <strong class="text-lg">QR Code Demo</strong>
          <button class="btn-close" aria-label="Close">×</button>
        </div>
        <div class="modal-body">
          <img src="index.php/qr/generate?data=DemoQR" alt="QR Demo" class="w-56 h-56 object-contain mx-auto" />
          <p class="text-gray-600 mt-4">Scan QR ini untuk melihat alur demo presensi.</p>
        </div>
      </div>
    </div>
  </div>

  <script>
    // Mobile menu toggle
    document.getElementById('mobileMenuBtn').addEventListener('click', function() {
      const mobileMenu = document.getElementById('mobileMenu');
      mobileMenu.classList.toggle('hidden');
    });
    
    // Modal functionality
    const showDemoBtn = document.getElementById('showDemo');
    const qrModal = document.getElementById('qrModal');
    const closeModalBtn = qrModal.querySelector('.btn-close');
    
    if (showDemoBtn) {
      showDemoBtn.addEventListener('click', function(e) {
        e.preventDefault();
        qrModal.classList.add('show');
      });
    }
    
    if (closeModalBtn) {
      closeModalBtn.addEventListener('click', function() {
        qrModal.classList.remove('show');
      });
    }
    
    // Close modal when clicking outside
    qrModal.addEventListener('click', function(e) {
      if (e.target === qrModal) {
        qrModal.classList.remove('show');
      }
    });
    
    // Close mobile menu when clicking on a link
    document.querySelectorAll('#mobileMenu a').forEach(link => {
      link.addEventListener('click', function() {
        document.getElementById('mobileMenu').classList.add('hidden');
      });
    });
  </script>
</body>
</html>