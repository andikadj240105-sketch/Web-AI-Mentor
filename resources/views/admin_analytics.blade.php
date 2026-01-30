<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Analytics & Reports - AI Mentor</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; overscroll-behavior: none; }
        @keyframes growWidth { from { width: 0; } }
        .animate-grow { animation: growWidth 1s ease-out forwards; }
    </style>
</head>
<body class="bg-gray-50 text-gray-800 h-screen overflow-hidden">

    <div class="flex h-full">

        @include('admin_sidebar')

        <main class="flex-1 ml-64 h-full overflow-y-auto p-8 relative">
            
            <div class="mb-8">
                <h1 class="text-2xl font-bold text-gray-900">Analytics & Reports</h1>
                <p class="text-gray-500 text-sm">Laporan performa platform dan interaksi user (Real-time)</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                <div class="bg-white p-5 rounded-2xl border border-gray-100 shadow-sm">
                    <div class="flex justify-between items-start mb-4">
                        <div class="w-10 h-10 bg-indigo-50 rounded-lg flex items-center justify-center text-indigo-600">
                            <i class="fas fa-users"></i>
                        </div>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900">{{ $totalUsers }}</h3>
                    <p class="text-xs text-gray-400 mt-1">Total Users</p>
                </div>

                <div class="bg-white p-5 rounded-2xl border border-gray-100 shadow-sm">
                    <div class="flex justify-between items-start mb-4">
                        <div class="w-10 h-10 bg-purple-50 rounded-lg flex items-center justify-center text-purple-600">
                            <i class="far fa-comment-dots"></i>
                        </div>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900">{{ $totalSessions }}</h3>
                    <p class="text-xs text-gray-400 mt-1">Total Sesi Chat</p>
                </div>

                <div class="bg-white p-5 rounded-2xl border border-gray-100 shadow-sm">
                    <div class="flex justify-between items-start mb-4">
                        <div class="w-10 h-10 bg-pink-50 rounded-lg flex items-center justify-center text-pink-600">
                            <i class="far fa-clock"></i>
                        </div>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900">~ 5 min</h3>
                    <p class="text-xs text-gray-400 mt-1">Est. Avg Duration</p>
                </div>

                <div class="bg-white p-5 rounded-2xl border border-gray-100 shadow-sm">
                    <div class="flex justify-between items-start mb-4">
                        <div class="w-10 h-10 bg-green-50 rounded-lg flex items-center justify-center text-green-600">
                            <i class="fas fa-chart-line"></i>
                        </div>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900">98%</h3>
                    <p class="text-xs text-gray-400 mt-1">System Uptime</p>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
                
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                    <h3 class="font-bold text-lg text-gray-800 mb-6">Aktivitas Chat 7 Hari Terakhir</h3>
                    
                    <div class="space-y-4">
                        @foreach($weeklyStats as $stat)
                        <div class="flex items-center gap-3">
                            <span class="w-8 text-xs text-gray-400 font-medium">{{ $stat['day'] }}</span>
                            <div class="flex-1 h-8 bg-gray-50 rounded-lg relative overflow-hidden">
                                {{-- Jika count 0, tampilkan bar minimalis agar tidak hilang --}}
                                @php $width = $stat['count'] == 0 ? '5px' : $stat['percentage'].'%'; @endphp
                                
                                <div class="absolute top-0 left-0 h-full bg-[#8b5cf6] rounded-lg flex items-center justify-end pr-3 text-[10px] text-white font-bold animate-grow" 
                                     style="width: {{ $width }}">
                                    @if($stat['count'] > 0) {{ $stat['count'] }} @endif
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>

                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                    <h3 class="font-bold text-lg text-gray-800 mb-6">Top Mentors Performance</h3>
                    
                    <div class="space-y-6">
                        @forelse($topMentors as $mentor)
                        <div class="flex justify-between items-center pb-4 border-b border-gray-50 last:border-0">
                            <div>
                                <h4 class="font-bold text-sm text-gray-800">{{ $mentor->name }}</h4>
                                <p class="text-xs text-gray-500 mt-1">{{ $mentor->chat_sessions_count }} total sessions</p>
                            </div>
                            <div class="text-right">
                                <div class="flex items-center gap-1 justify-end text-yellow-500 text-sm font-bold">
                                    <i class="fas fa-star text-xs"></i> 4.9
                                </div>
                                <span class="text-[10px] text-green-500 font-bold bg-green-50 px-2 py-0.5 rounded-full mt-1 inline-block">Popular</span>
                            </div>
                        </div>
                        @empty
                        <div class="text-center py-10 text-gray-400 text-sm">Belum ada data mentor.</div>
                        @endforelse
                    </div>
                </div>
            </div>

            <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 mb-8">
                <h3 class="font-bold text-lg text-gray-800 mb-6">User Engagement Metrics</h3>
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <div>
                        <p class="text-sm text-gray-500 font-medium mb-2">New Users (This Month)</p>
                        <h4 class="text-3xl font-bold text-gray-900 mb-4">{{ $newUsersThisMonth }}</h4>
                        <div class="w-full bg-gray-100 h-2 rounded-full mb-2">
                            <div class="bg-green-500 h-2 rounded-full" style="width: 100%"></div>
                        </div>
                        <p class="text-xs text-gray-400">Pertumbuhan user baru bulan ini</p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500 font-medium mb-2">Total Messages Sent</p>
                        <h4 class="text-3xl font-bold text-gray-900 mb-4">{{ \App\Models\ChatMessage::count() }}</h4>
                        <div class="w-full bg-gray-100 h-2 rounded-full mb-2">
                            <div class="bg-blue-500 h-2 rounded-full" style="width: 100%"></div>
                        </div>
                        <p class="text-xs text-gray-400">Total pesan tersimpan di database</p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500 font-medium mb-2">Avg. Messages per Session</p>
                        <h4 class="text-3xl font-bold text-gray-900 mb-4">{{ $avgMessagesPerSession }}</h4>
                        <div class="w-full bg-gray-100 h-2 rounded-full mb-2">
                            <div class="bg-[#a855f7] h-2 rounded-full" style="width: 85%"></div>
                        </div>
                        <p class="text-xs text-gray-400">Rata-rata panjang percakapan</p>
                    </div>
                </div>
            </div>

            <div class="h-10"></div> 
        </main>
    </div>

</body>
</html>