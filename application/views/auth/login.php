<body class="min-h-screen bg-gradient-to-br from-[#dbf5ff] via-[#eef2ff] to-[#a7e1ff]/60">
    <div class="min-h-screen flex items-center justify-center py-12 px-4">
        <div class="bg-white rounded-[30px] shadow-[4px_4px_10px_3px_rgba(0,0,0,0.25)] w-full max-w-[620px] p-12">
            
            <!-- Title -->
            <h1 class="text-2xl font-bold text-black text-center mb-6">Login</h1>
            
            <!-- Login Sebagai Text -->
            <p class="text-center text-gray-400 text-[15px] mb-4">Login Sebagai</p>
            
            <!-- Role Selection -->
            <div class="flex justify-center gap-6 mb-8">
                <!-- Admin -->
                <div class="flex flex-col items-center">
                    <button type="button" onclick="selectRole('admin')" id="role-admin" class="w-24 h-24 bg-white rounded-[15px] border-2 border-gray-300 hover:border-blue-500 transition-colors flex items-center justify-center">
                        <svg class="w-12 h-12 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        </svg>
                    </button>
                    <span class="text-gray-400 text-[15px] mt-3">Admin</span>
                </div>
                
                <!-- Guru -->
                <div class="flex flex-col items-center">
                    <button type="button" onclick="selectRole('guru')" id="role-guru" class="w-24 h-24 bg-white rounded-[15px] border-2 border-gray-300 hover:border-blue-500 transition-colors flex items-center justify-center">
                        <svg class="w-12 h-12 text-gray-600" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 2L1 7l11 5 9-4.09V17h2V7M5 13.18v4L12 21l7-3.82v-4L12 17l-7-3.82z"/>
                        </svg>
                    </button>
                    <span class="text-gray-400 text-[15px] mt-3">Guru</span>
                </div>
                
                <!-- Siswa -->
                <div class="flex flex-col items-center">
                    <button type="button" onclick="selectRole('siswa')" id="role-siswa" class="w-24 h-24 bg-white rounded-[15px] border-2 border-gray-300 hover:border-blue-500 transition-colors flex items-center justify-center">
                        <svg class="w-12 h-12 text-gray-600" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/>
                        </svg>
                    </button>
                    <span class="text-gray-500 text-[15px] mt-3">Siswa</span>
                </div>
            </div>
            
            <!-- Instruction Text -->
            <p class="text-center text-gray-400 text-base mb-8">
                Masukan Username & Password untuk mengakases halaman selanjutnya!
            </p>
            
            <!-- Form -->
            <form action="<?php echo site_url('admin/index'); ?>" method="POST" id="loginForm">
                <!-- Username Field -->
                <div class="mb-5">
                    <label class="block text-black font-bold text-base mb-2 ml-9">Username</label>
                    <input 
                        type="text" 
                        name="username" 
                        id="username"
                        placeholder="Masukan Username"
                        class="w-full h-[52px] bg-white rounded-[20px] border border-gray-300 px-5 text-base placeholder-gray-400/75 focus:outline-none focus:border-blue-500 transition-colors"
                        required
                    >
                </div>
                
                <!-- Password Field -->
                <div class="mb-8">
                    <label class="block text-black font-bold text-base mb-2 ml-9">Password</label>
                    <input 
                        type="password" 
                        name="password" 
                        id="password"
                        placeholder="Masukan Password"
                        class="w-full h-[52px] bg-white rounded-[20px] border border-gray-300 px-5 text-base placeholder-gray-400/75 focus:outline-none focus:border-blue-500 transition-colors"
                        required
                    >
                </div>
                
                <!-- Hidden Role Input -->
                <input type="hidden" name="role" id="role" value="admin">
                
                <!-- Login Button -->
                <button 
                    type="submit"
                    class="w-full h-[55px] bg-[#0d6fb4] hover:bg-[#0c5a94] text-white font-bold text-base rounded-[20px] shadow-[4px_4px_4px_-1px_rgba(0,0,0,0.25)] transition-colors"
                >
                    Login
                </button>
            </form>
            
            <!-- Help Text -->
            <p class="text-center text-gray-400 text-base mt-6">Ada Masalah?</p>
            
            <!-- Contact Link -->
            <a href="<?php echo site_url('contact'); ?>" class="flex items-center justify-center gap-2 mt-2 text-[#0d6fb4] hover:underline">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M20 4H4c-1.1 0-1.99.9-1.99 2L2 18c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z"/>
                </svg>
                <span class="text-base">Hubungi Kami</span>
            </a>
        </div>
    </div>

    <script>
        // Role selection handler
        function selectRole(role) {
            // Remove active state from all buttons
            document.querySelectorAll('[id^="role-"]').forEach(btn => {
                btn.classList.remove('border-blue-500', 'bg-blue-50');
                btn.classList.add('border-gray-300');
            });
            
            // Add active state to selected button
            const selectedBtn = document.getElementById('role-' + role);
            selectedBtn.classList.remove('border-gray-300');
            selectedBtn.classList.add('border-blue-500', 'bg-blue-50');
            
            // Update hidden input
            document.getElementById('role').value = role;
        }
        
        // Set default role on page load
        document.addEventListener('DOMContentLoaded', function() {
            selectRole('admin');
        });
    </script>
</body>
</html>