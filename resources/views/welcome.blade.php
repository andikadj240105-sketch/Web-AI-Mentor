<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="Content-Security-Policy" content="upgrade-insecure-requests">
    <title>AI Mentor - Belajar dari Ahli</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        /* Animasi Modal */
        .modal { opacity: 0; visibility: hidden; transition: all 0.3s ease; }
        .modal.active { opacity: 1; visibility: visible; }
        .modal.active .modal-content { transform: scale(1); }
        .modal-content { transform: scale(0.95); transition: all 0.3s ease; }
    </style>
</head>
<body class="bg-white text-gray-800">

    <nav class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center sticky top-0 bg-white/80 backdrop-blur-md z-40">
        <div class="flex items-center gap-2">
            <div class="w-8 h-8 bg-indigo-600 rounded-lg flex items-center justify-center text-white">
                <i class="fas fa-brain"></i>
            </div>
            <span class="text-xl font-bold text-indigo-900 tracking-tight">AI Mentor</span>
        </div>
        <button onclick="openLoginModal()" class="px-5 py-2 bg-indigo-600 text-white rounded-lg font-semibold text-sm hover:bg-indigo-700 transition shadow-lg shadow-indigo-200">
            Masuk
        </button>
    </nav>

    <section class="text-center pt-16 pb-20 px-6 max-w-4xl mx-auto">
        <div class="inline-block px-4 py-1.5 bg-indigo-50 text-indigo-600 rounded-full text-xs font-bold mb-6 border border-indigo-100">
            ✨ Powered by Advanced AI Technology
        </div>
        
        <h1 class="text-4xl md:text-6xl font-extrabold text-gray-900 leading-tight mb-6">
            Belajar dari <span class="text-transparent bg-clip-text bg-gradient-to-r from-indigo-600 to-purple-600">Mentor AI</span><br>
            yang Dilatih Oleh Ahli
        </h1>
        
        <p class="text-gray-500 text-lg md:text-xl mb-10 max-w-2xl mx-auto leading-relaxed">
            Konsultasi kapan saja dengan AI Mentor yang telah dipelajari dari mentor profesional nyata. Dapatkan bimbingan personal sesuai kebutuhan Anda.
        </p>
        
        <div class="flex flex-col md:flex-row gap-4 justify-center">
            <button onclick="openLoginModal()" class="px-8 py-3.5 bg-indigo-600 text-white rounded-xl font-bold text-lg hover:bg-indigo-700 transition shadow-xl shadow-indigo-200 flex items-center justify-center gap-2">
                Mulai Sekarang <i class="fas fa-arrow-right text-sm"></i>
            </button>
            <button class="px-8 py-3.5 bg-white text-gray-700 border border-gray-200 rounded-xl font-bold text-lg hover:bg-gray-50 transition">
                Pelajari Lebih Lanjut
            </button>
        </div>
    </section>

    <section class="max-w-7xl mx-auto px-6 py-12">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="p-8 rounded-2xl border border-gray-100 hover:shadow-xl transition duration-300 bg-white group">
                <div class="w-12 h-12 bg-indigo-50 rounded-xl flex items-center justify-center text-indigo-600 text-xl mb-6 group-hover:scale-110 transition">
                    <i class="fas fa-database"></i>
                </div>
                <h3 class="text-xl font-bold mb-3">AI Terlatih</h3>
                <p class="text-gray-500 leading-relaxed">AI Mentor kami dilatih langsung oleh mentor profesional dengan pengalaman bertahun-tahun di bidangnya.</p>
            </div>

            <div class="p-8 rounded-2xl border border-gray-100 hover:shadow-xl transition duration-300 bg-white group">
                <div class="w-12 h-12 bg-purple-50 rounded-xl flex items-center justify-center text-purple-600 text-xl mb-6 group-hover:scale-110 transition">
                    <i class="fas fa-clock"></i>
                </div>
                <h3 class="text-xl font-bold mb-3">Konsultasi 24/7</h3>
                <p class="text-gray-500 leading-relaxed">Dapatkan bimbingan kapan saja, di mana saja. AI Mentor siap membantu Anda tanpa batasan waktu.</p>
            </div>

            <div class="p-8 rounded-2xl border border-gray-100 hover:shadow-xl transition duration-300 bg-white group">
                <div class="w-12 h-12 bg-pink-50 rounded-xl flex items-center justify-center text-pink-600 text-xl mb-6 group-hover:scale-110 transition">
                    <i class="fas fa-fingerprint"></i>
                </div>
                <h3 class="text-xl font-bold mb-3">Personal & Adaptif</h3>
                <p class="text-gray-500 leading-relaxed">Setiap saran disesuaikan dengan kebutuhan Anda. AI belajar dari interaksi untuk memberikan hasil terbaik.</p>
            </div>
        </div>
    </section>

    <section class="max-w-7xl mx-auto px-6 pb-20">
        <div class="bg-gradient-to-r from-indigo-600 to-purple-600 rounded-3xl p-10 md:p-16 text-center text-white shadow-2xl shadow-indigo-300 relative overflow-hidden">
            <h2 class="text-3xl md:text-4xl font-bold mb-8 relative z-10">Siap untuk Memulai?</h2>
            <button onclick="openLoginModal()" class="inline-block bg-white text-indigo-600 px-8 py-4 rounded-xl font-bold text-lg hover:bg-gray-100 transition shadow-lg relative z-10">
                Masuk ke Portal
            </button>
        </div>
    </section>

    <footer class="text-center py-8 text-gray-400 text-sm border-t">
        &copy; 2026 AI Mentor. Semua hak dilindungi.
    </footer>


    <div id="loginModal" class="modal fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm p-4">
        
        <div class="absolute inset-0" onclick="closeLoginModal()"></div>

        <div class="modal-content bg-white w-full max-w-[320px] rounded-[20px] shadow-2xl overflow-hidden relative z-10">
            
            <button onclick="closeLoginModal()" class="absolute top-4 right-4 text-white/80 hover:text-white z-20">
                <i class="fas fa-times"></i>
            </button>

            <div class="bg-[#8b5cf6] py-6 px-5 text-center text-white relative">
                <div class="relative z-10 flex flex-col items-center">
                    <div class="w-9 h-9 bg-white/20 backdrop-blur-md rounded-xl flex items-center justify-center text-lg mb-2 border border-white/20 shadow-inner">
                        <i class="fas fa-brain"></i>
                    </div>
                    <h1 class="text-base font-bold tracking-tight">Welcome Back!</h1>
                    <p class="text-[9px] text-purple-100 opacity-90 mt-0.5">Login to select your mentor</p>
                </div>
                <div class="absolute top-0 right-0 w-20 h-20 bg-white opacity-5 rounded-full translate-x-6 -translate-y-6 blur-lg"></div>
            </div>

            <div class="p-5">
                <form action="{{ route('login.process') }}" method="POST">
                    @csrf
                    
                    <div class="mb-2.5">
                        <label class="block text-[9px] font-bold text-gray-400 mb-1 ml-1">Email Address</label>
                        <div class="relative group">
                            <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400 group-focus-within:text-[#8b5cf6] transition text-[10px]">
                                <i class="far fa-envelope"></i>
                            </span>
                            <input type="email" name="email" placeholder="your@email.com" class="w-full pl-8 pr-3 py-1.5 rounded-lg border border-gray-200 focus:outline-none focus:ring-1 focus:ring-[#8b5cf6] focus:border-[#8b5cf6] text-[11px] font-semibold text-gray-700 placeholder-gray-300 transition h-9" required>
                        </div>
                    </div>

                    <div class="mb-2.5">
                        <label class="block text-[9px] font-bold text-gray-400 mb-1 ml-1">Password</label>
                        <div class="relative group">
                            <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400 group-focus-within:text-[#8b5cf6] transition text-[10px]">
                                <i class="fas fa-lock"></i>
                            </span>
                            <input type="password" name="password" placeholder="Enter password" class="w-full pl-8 pr-8 py-1.5 rounded-lg border border-gray-200 focus:outline-none focus:ring-1 focus:ring-[#8b5cf6] focus:border-[#8b5cf6] text-[11px] font-semibold text-gray-700 placeholder-gray-300 transition h-9" required>
                            <span class="absolute inset-y-0 right-0 pr-2.5 flex items-center text-gray-400 cursor-pointer hover:text-gray-600 text-[10px]">
                                <i class="far fa-eye"></i>
                            </span>
                        </div>
                    </div>

                    <div class="flex items-center justify-between mb-4">
                        <label class="flex items-center gap-1.5 text-[9px] text-gray-500 cursor-pointer select-none font-medium">
                            <input type="checkbox" class="rounded border-gray-300 text-[#8b5cf6] focus:ring-[#8b5cf6] w-2.5 h-2.5">
                            Remember me
                        </label>
                        <a href="#" class="text-[9px] text-[#8b5cf6] font-bold hover:underline">Forgot?</a>
                    </div>

                    <button type="submit" class="w-full bg-[#8b5cf6] hover:bg-[#7c3aed] text-white font-bold py-2 rounded-xl shadow-[0_6px_12px_-4px_rgba(139,92,246,0.5)] transition transform active:scale-[0.98] text-[11px] mb-4 h-9">
                        Login
                    </button>

                    <div class="relative flex py-1 items-center mb-4">
                        <div class="flex-grow border-t border-gray-100"></div>
                        <span class="flex-shrink-0 mx-2 text-[8px] text-gray-400 font-bold uppercase tracking-wider">Or continue with</span>
                        <div class="flex-grow border-t border-gray-100"></div>
                    </div>

                    <div class="space-y-2">
                        <button type="button" class="w-full border border-gray-200 bg-white hover:bg-gray-50 text-gray-600 font-bold py-1.5 rounded-lg transition text-[9px] flex items-center justify-center gap-2 h-8">
                            <img src="https://www.svgrepo.com/show/475656/google-color.svg" class="w-3 h-3">
                            <span>Google</span>
                        </button>
                    </div>

                    <div class="mt-4 text-center">
                        <p class="text-[9px] text-gray-400 font-medium">
                            New here? <a href="#" class="text-[#8b5cf6] font-bold hover:underline">Sign Up</a>
                        </p>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function openLoginModal() {
            document.getElementById('loginModal').classList.add('active');
        }

        function closeLoginModal() {
            document.getElementById('loginModal').classList.remove('active');
        }
    </script>

</body>
</html>