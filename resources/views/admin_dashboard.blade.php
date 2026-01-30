<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - AI Mentor</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style> body { font-family: 'Plus Jakarta Sans', sans-serif; } </style>
</head>
<body class="bg-gray-50 text-gray-800">

    <div class="flex min-h-screen">

        @include('admin_sidebar')

        <main class="flex-1 ml-64 p-8">
            
            <div class="mb-8 flex justify-between items-end">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">Dashboard Overview</h1>
                    <p class="text-gray-500 text-sm">Selamat datang kembali! Berikut ringkasan aktivitas AI Mentor hari ini.</p>
                </div>
                <button onclick="location.reload()" class="text-sm text-[#8b5cf6] font-semibold hover:underline cursor-pointer">
                    <i class="fas fa-sync-alt mr-1"></i> Refresh Data
                </button>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 hover:shadow-md transition">
                    <div class="flex justify-between items-start mb-4">
                        <div class="w-10 h-10 bg-indigo-50 rounded-lg flex items-center justify-center text-indigo-600">
                            <i class="fas fa-users"></i>
                        </div>
                        <span class="text-green-500 text-xs font-bold bg-green-50 px-2 py-1 rounded-full">Real-time</span>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900">{{ $totalUsers }}</h3>
                    <p class="text-xs text-gray-400 mt-1">Total Users</p>
                </div>

                <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 hover:shadow-md transition">
                    <div class="flex justify-between items-start mb-4">
                        <div class="w-10 h-10 bg-purple-50 rounded-lg flex items-center justify-center text-purple-600">
                            <i class="fas fa-robot"></i>
                        </div>
                        <span class="text-green-500 text-xs font-bold bg-green-50 px-2 py-1 rounded-full">+New</span>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900">{{ $totalMentors }}</h3>
                    <p class="text-xs text-gray-400 mt-1">AI Mentors</p>
                </div>

                <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 hover:shadow-md transition">
                    <div class="flex justify-between items-start mb-4">
                        <div class="w-10 h-10 bg-pink-50 rounded-lg flex items-center justify-center text-pink-600">
                            <i class="fas fa-comment-alt"></i>
                        </div>
                        <span class="text-green-500 text-xs font-bold bg-green-50 px-2 py-1 rounded-full">Active</span>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900">{{ $totalSessions }}</h3>
                    <p class="text-xs text-gray-400 mt-1">Total Sessions</p>
                </div>

                <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 hover:shadow-md transition">
                    <div class="flex justify-between items-start mb-4">
                        <div class="w-10 h-10 bg-green-50 rounded-lg flex items-center justify-center text-green-600">
                            <i class="fas fa-bolt"></i>
                        </div>
                        <span class="text-gray-500 text-xs font-bold bg-gray-50 px-2 py-1 rounded-full">24h</span>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900">{{ $activeUsers }}</h3>
                    <p class="text-xs text-gray-400 mt-1">Active (Last 24h)</p>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
                
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="font-bold text-lg text-gray-800">New Users Activity</h3>
                        <a href="{{ route('admin.users') }}" class="text-xs text-purple-600 font-bold hover:underline">View All</a>
                    </div>
                    
                    <div class="space-y-6">
                        @forelse($recentUsers as $user)
                        <div class="flex gap-4 relative">
                            <div class="w-2 h-2 bg-indigo-500 rounded-full mt-2 shrink-0"></div>
                            <div>
                                <p class="text-sm text-gray-700">
                                    <span class="font-bold">{{ $user->name }}</span> 
                                    joined the platform as 
                                    <span class="px-1.5 py-0.5 bg-gray-100 text-gray-600 text-[10px] rounded uppercase font-bold">{{ $user->role }}</span>
                                </p>
                                <p class="text-xs text-gray-400 mt-1"><i class="far fa-clock"></i> {{ $user->created_at->diffForHumans() }}</p>
                            </div>
                        </div>
                        @empty
                        <p class="text-sm text-gray-400 text-center py-4">Belum ada aktivitas user baru.</p>
                        @endforelse
                    </div>
                </div>

                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="font-bold text-lg text-gray-800">Top Performing Mentors</h3>
                        <a href="{{ route('admin.mentors') }}" class="text-xs text-purple-600 font-bold hover:underline">View All</a>
                    </div>

                    <div class="space-y-4">
                        @forelse($topMentors as $mentor)
                        <div class="flex items-center justify-between p-3 hover:bg-gray-50 rounded-xl transition cursor-default">
                            <div>
                                <h4 class="font-bold text-sm text-gray-800">{{ $mentor->name }}</h4>
                                <div class="flex items-center gap-2 mt-1">
                                    <span class="text-xs text-gray-500">{{ $mentor->chat_sessions_count }} sessions</span>
                                    <span class="text-[10px] bg-yellow-100 text-yellow-700 px-1.5 rounded"><i class="fas fa-star text-[8px]"></i> 5.0</span>
                                </div>
                            </div>
                            <span class="text-green-500 font-bold text-xs bg-green-50 px-2 py-1 rounded-full">Popular</span>
                        </div>
                        @empty
                        <p class="text-sm text-gray-400 text-center py-4">Belum ada mentor aktif.</p>
                        @endforelse
                    </div>
                </div>
            </div>

            <div class="bg-[#8b5cf6] rounded-3xl p-6 text-white shadow-xl shadow-purple-200">
                <h3 class="font-bold text-lg mb-4">Quick Actions</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    
                    <a href="{{ route('admin.training') }}" class="bg-white/20 hover:bg-white/30 backdrop-blur-sm p-4 rounded-xl text-left transition flex items-center gap-4 group">
                        <div class="w-10 h-10 bg-white/20 rounded-lg flex items-center justify-center group-hover:bg-white group-hover:text-purple-600 transition">
                            <i class="fas fa-file-pdf"></i>
                        </div>
                        <div>
                            <p class="font-bold text-sm">Upload Training Data</p>
                            <p class="text-[10px] opacity-80">Add new PDF materials</p>
                        </div>
                    </a>

                    <a href="{{ route('admin.mentors') }}" class="bg-white/20 hover:bg-white/30 backdrop-blur-sm p-4 rounded-xl text-left transition flex items-center gap-4 group">
                        <div class="w-10 h-10 bg-white/20 rounded-lg flex items-center justify-center group-hover:bg-white group-hover:text-purple-600 transition">
                            <i class="fas fa-plus-circle"></i>
                        </div>
                        <div>
                            <p class="font-bold text-sm">Create New Mentor</p>
                            <p class="text-[10px] opacity-80">Setup AI mentor profile</p>
                        </div>
                    </a>

                    <a href="{{ route('admin.users') }}" class="bg-white/20 hover:bg-white/30 backdrop-blur-sm p-4 rounded-xl text-left transition flex items-center gap-4 group">
                        <div class="w-10 h-10 bg-white/20 rounded-lg flex items-center justify-center group-hover:bg-white group-hover:text-purple-600 transition">
                            <i class="fas fa-users-cog"></i>
                        </div>
                        <div>
                            <p class="font-bold text-sm">Manage Users</p>
                            <p class="text-[10px] opacity-80">View all users</p>
                        </div>
                    </a>
                </div>
            </div>

        </main>
    </div>

</body>
</html>