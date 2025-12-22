<!-- application/views/admin/header.php -->
<header class="bg-white shadow-sm p-4">
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-bold text-gray-800"><?= $page_title ?? 'Dashboard Admin'; ?></h1>
            <p class="text-gray-600"><?= $page_subtitle ?? 'Selamat datang di halaman admin.'; ?></p>
        </div>
        <div class="flex items-center space-x-4">
            <!-- Notification Bell -->
            <button class="relative text-gray-600 hover:text-gray-800 transition" id="notificationBtn">
                <i class="fas fa-bell text-xl"></i>
                <span class="absolute -top-1 -right-1 bg-red-500 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center">3</span>
            </button>
            
            <!-- User Avatar -->
            <div class="relative" id="userMenuBtn">
                <button class="w-8 h-8 rounded-full bg-blue-100 flex items-center justify-center hover:bg-blue-200 transition">
                    <i class="fas fa-user text-blue-600"></i>
                </button>
                
                <!-- Dropdown Menu -->
                <div id="userDropdown" class="hidden absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg py-2 z-50 border border-gray-200">
                    <a href="<?= base_url('admin/profile'); ?>" class="block px-4 py-2 text-gray-700 hover:bg-gray-100 transition">
                        <i class="fas fa-user-circle mr-2"></i> Profile
                    </a>
                    <a href="<?= base_url('admin/pengaturan'); ?>" class="block px-4 py-2 text-gray-700 hover:bg-gray-100 transition">
                        <i class="fas fa-cog mr-2"></i> Pengaturan
                    </a>
                    <hr class="my-2">
                    <a href="<?= base_url('auth/logout'); ?>" class="block px-4 py-2 text-red-600 hover:bg-red-50 transition">
                        <i class="fas fa-sign-out-alt mr-2"></i> Logout
                    </a>
                </div>
            </div>
        </div>
    </div>
</header>