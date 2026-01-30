<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="Content-Security-Policy" content="upgrade-insecure-requests">
    <title>Pilih Mentor AI Anda</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-gray-50 min-h-screen">

    <nav class="bg-white border-b border-gray-100 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
            <div class="flex items-center gap-2">
                <a href="/" class="flex items-center gap-2 hover:opacity-80 transition">
                    <div class="w-8 h-8 bg-indigo-600 rounded-lg flex items-center justify-center text-white">
                        <i class="fas fa-brain"></i>
                    </div>
                    <span class="text-xl font-bold text-indigo-900 tracking-tight">AI Mentor</span>
                </a>
            </div>

            <div class="flex items-center gap-4">
                <div class="hidden md:flex bg-indigo-50 text-indigo-600 px-3 py-1 rounded-full text-xs font-bold items-center gap-1 border border-indigo-100">
                    <i class="fas fa-crown text-yellow-500"></i> Premium Member
                </div>
                
                <div class="relative group">
                    <div class="w-9 h-9 bg-purple-600 rounded-full text-white flex items-center justify-center font-bold text-sm shadow-md cursor-pointer hover:bg-purple-700 transition">
                        {{ substr(Auth::user()->name ?? 'U', 0, 1) }}
                    </div>
                    
                    <form action="{{ route('logout') }}" method="POST" class="absolute right-0 top-10 hidden group-hover:block bg-white shadow-lg rounded-xl p-2 border border-gray-100 min-w-[120px]">
                        @csrf
                        <button type="submit" class="w-full text-left px-4 py-2 text-xs text-red-500 hover:bg-red-50 rounded-lg font-bold transition">
                            Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <div class="max-w-7xl mx-auto px-6 py-10">
        
        <div class="mb-10">
            <h1 class="text-3xl font-bold text-gray-900 mb-2">Pilih AI Mentor Anda</h1>
            <p class="text-gray-500">Pilih mentor sesuai dengan kebutuhan Anda dan mulai konsultasi sekarang.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-10">
            <div class="bg-white p-4 rounded-xl border border-gray-100 shadow-sm flex items-center gap-4">
                <div class="w-10 h-10 bg-blue-50 text-blue-600 rounded-lg flex items-center justify-center text-lg">
                    <i class="fas fa-robot"></i>
                </div>
                <div>
                    <h3 class="font-bold text-gray-800 text-lg">{{ $mentors->count() }}</h3>
                    <p class="text-xs text-gray-400">AI Mentor Tersedia</p>
                </div>
            </div>
            <div class="bg-white p-4 rounded-xl border border-gray-100 shadow-sm flex items-center gap-4">
                <div class="w-10 h-10 bg-purple-50 text-purple-600 rounded-lg flex items-center justify-center text-lg">
                    <i class="fas fa-clock"></i>
                </div>
                <div>
                    <h3 class="font-bold text-gray-800 text-lg">24/7</h3>
                    <p class="text-xs text-gray-400">Siap Membantu</p>
                </div>
            </div>
            <div class="bg-white p-4 rounded-xl border border-gray-100 shadow-sm flex items-center gap-4">
                <div class="w-10 h-10 bg-pink-50 text-pink-600 rounded-lg flex items-center justify-center text-lg">
                    <i class="fas fa-star"></i>
                </div>
                <div>
                    <h3 class="font-bold text-gray-800 text-lg">4.9</h3>
                    <p class="text-xs text-gray-400">Rating Rata-rata</p>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            
            @forelse($mentors as $mentor)
            <div class="bg-white rounded-2xl border border-gray-100 overflow-hidden hover:shadow-xl transition-all duration-300 group">
                <div class="h-48 overflow-hidden relative">
                    <img src="{{ $mentor->image ?? 'https://ui-avatars.com/api/?name='.urlencode($mentor->name).'&background=random' }}" 
                         alt="{{ $mentor->name }}" 
                         class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                    
                    <div class="absolute top-3 right-3 bg-white/90 backdrop-blur-sm px-2 py-1 rounded-md text-xs font-bold flex items-center gap-1 shadow-sm">
                        <i class="fas fa-star text-yellow-400"></i> 5.0
                    </div>
                </div>
                <div class="p-6">
                    <h3 class="text-xl font-bold text-gray-900 mb-1">{{ $mentor->name }}</h3>
                    <div class="flex gap-2 mb-4 flex-wrap">
                        <span class="bg-blue-50 text-blue-600 text-[10px] px-2 py-1 rounded-md font-bold uppercase">{{ $mentor->category }}</span>
                        <span class="bg-blue-50 text-blue-600 text-[10px] px-2 py-1 rounded-md font-bold uppercase">AI MENTOR</span>
                    </div>
                    <p class="text-sm text-gray-500 mb-6 leading-relaxed line-clamp-3">
                        {{ $mentor->bio }}
                    </p>
                    
                    <div class="flex items-center justify-between border-t border-gray-50 pt-4 mb-4">
                        <div>
                            <p class="text-[10px] text-gray-400">Dibuat oleh</p>
                            <p class="text-xs font-bold text-gray-700">Expert Educator</p>
                        </div>
                        <div class="text-right">
                            <p class="text-[10px] text-gray-400">Sesi</p>
                            <p class="text-xs font-bold text-gray-700">{{ rand(100, 2000) }}</p>
                        </div>
                    </div>

                    <a href="{{ route('chat.show', $mentor->slug) }}" class="block w-full text-center bg-indigo-600 text-white py-3 rounded-xl font-bold hover:bg-indigo-700 transition shadow-lg shadow-indigo-100">
                        Mulai Konsultasi
                    </a>
                </div>
            </div>
            @empty
            <div class="col-span-3 text-center py-20">
                <p class="text-gray-500">Belum ada mentor yang tersedia saat ini.</p>
            </div>
            @endforelse

        </div>
    </div>

</body>
</html>