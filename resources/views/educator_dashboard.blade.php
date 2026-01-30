<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Educator Portal - AI Mentor</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        body { overscroll-behavior: none; }
    </style>
</head>
<body class="bg-gray-50 text-gray-800 h-screen overflow-hidden">

    <div class="flex h-full">

        @include('educator_sidebar')

        <main class="flex-1 ml-64 h-full overflow-y-auto p-8 relative">
            
            <div class="mb-8">
                <h1 class="text-2xl font-bold text-gray-900 flex items-center gap-2">
                    Welcome back, {{ explode(' ', $user->name)[0] }}! <span class="text-2xl">👋</span>
                </h1>
                <p class="text-gray-500 text-sm">
                    @if($mentor)
                        Here's how your <strong>{{ $mentor->name }}</strong> is performing
                    @else
                        You haven't been assigned an AI Mentor yet.
                    @endif
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                <div class="bg-white p-5 rounded-2xl border border-gray-100 shadow-sm hover:shadow-md transition">
                    <div class="w-10 h-10 bg-indigo-50 rounded-lg flex items-center justify-center text-indigo-600 mb-4">
                        <i class="far fa-file-alt"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900">{{ $totalMaterials }}</h3>
                    <p class="text-xs text-gray-400 mt-1">Training Materials</p>
                </div>

                <div class="bg-white p-5 rounded-2xl border border-gray-100 shadow-sm hover:shadow-md transition">
                    <div class="w-10 h-10 bg-green-50 rounded-lg flex items-center justify-center text-green-600 mb-4">
                        <i class="far fa-check-circle"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900">{{ $aiAccuracy }}%</h3>
                    <p class="text-xs text-gray-400 mt-1">AI Accuracy (Est)</p>
                </div>

                <div class="bg-white p-5 rounded-2xl border border-gray-100 shadow-sm hover:shadow-md transition">
                    <div class="w-10 h-10 bg-purple-50 rounded-lg flex items-center justify-center text-purple-600 mb-4">
                        <i class="fas fa-users"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900">{{ $totalSessions }}</h3>
                    <p class="text-xs text-gray-400 mt-1">Total Sessions</p>
                </div>

                <div class="bg-white p-5 rounded-2xl border border-gray-100 shadow-sm hover:shadow-md transition">
                    <div class="w-10 h-10 bg-yellow-50 rounded-lg flex items-center justify-center text-yellow-600 mb-4">
                        <i class="far fa-star"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900">{{ $avgRating }}</h3>
                    <p class="text-xs text-gray-400 mt-1">Avg. Rating</p>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
                
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="font-bold text-lg text-gray-800">Recent Uploads</h3>
                        <a href="{{ route('materials.index') }}" class="text-xs text-indigo-600 font-bold hover:underline">View All</a>
                    </div>
                    
                    <div class="space-y-4">
                        @forelse($recentUploads as $material)
                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-xl border border-gray-100">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 bg-red-100 text-red-500 rounded flex items-center justify-center text-sm">
                                    <i class="fas fa-file-pdf"></i>
                                </div>
                                <div class="overflow-hidden">
                                    <p class="text-sm font-bold text-gray-800 truncate w-48" title="{{ basename($material->file_path) }}">
                                        {{ basename($material->file_path) }}
                                    </p>
                                    <p class="text-[10px] text-gray-400">{{ $material->created_at->format('d M Y') }}</p>
                                </div>
                            </div>
                            <span class="text-[10px] bg-green-100 text-green-600 px-2 py-1 rounded-full font-bold">active</span>
                        </div>
                        @empty
                        <div class="text-center py-8 text-gray-400 text-sm">
                            <p>Belum ada materi yang diupload.</p>
                        </div>
                        @endforelse
                    </div>
                </div>

                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="font-bold text-lg text-gray-800">AI Performance Overview</h3>
                        <i class="fas fa-chart-line text-gray-400"></i>
                    </div>

                    <div class="space-y-6">
                        <div>
                            <div class="flex justify-between text-sm mb-2">
                                <span class="font-bold text-gray-700">Response Accuracy</span>
                                <span class="font-bold text-[#8b5cf6]">{{ $aiAccuracy }}%</span>
                            </div>
                            <div class="w-full bg-gray-100 rounded-full h-2">
                                <div class="bg-[#8b5cf6] h-2 rounded-full" style="width: {{ $aiAccuracy }}%"></div>
                            </div>
                            <p class="text-[10px] text-gray-400 mt-1">Based on material coverage</p>
                        </div>
                        
                        <div>
                            <div class="flex justify-between text-sm mb-2">
                                <span class="font-bold text-gray-700">User Satisfaction</span>
                                <span class="font-bold text-[#8b5cf6]">92%</span>
                            </div>
                            <div class="w-full bg-gray-100 rounded-full h-2">
                                <div class="bg-[#8b5cf6] h-2 rounded-full" style="width: 92%"></div>
                            </div>
                            <p class="text-[10px] text-gray-400 mt-1">Target: 85%</p>
                        </div>

                        <div>
                            <div class="flex justify-between text-sm mb-2">
                                <span class="font-bold text-gray-700">Training Completeness</span>
                                @php 
                                    // Simulasi: Max 20 materi dianggap 100%
                                    $completeness = min(($totalMaterials / 20) * 100, 100); 
                                @endphp
                                <span class="font-bold text-[#8b5cf6]">{{ round($completeness) }}%</span>
                            </div>
                            <div class="w-full bg-gray-100 rounded-full h-2">
                                <div class="bg-[#8b5cf6] h-2 rounded-full" style="width: {{ $completeness }}%"></div>
                            </div>
                            <p class="text-[10px] text-gray-400 mt-1">Upload more PDFs to increase</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-gradient-to-r from-[#8b5cf6] to-[#a855f7] rounded-2xl p-6 mb-8 text-white shadow-xl shadow-purple-200">
                <h3 class="font-bold text-lg mb-4">Quick Actions</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    
                    <a href="{{ route('training.create') }}" class="bg-white/20 hover:bg-white/30 backdrop-blur-sm p-4 rounded-xl text-left transition flex items-center gap-4 group">
                        <div class="w-10 h-10 bg-white/20 rounded-lg flex items-center justify-center group-hover:bg-white group-hover:text-purple-600 transition">
                            <i class="fas fa-cloud-upload-alt"></i>
                        </div>
                        <div>
                            <p class="font-bold text-sm">Upload New Material</p>
                            <p class="text-[10px] opacity-80">Add training PDF</p>
                        </div>
                    </a>

                    <a href="{{ route('materials.index') }}" class="bg-white/20 hover:bg-white/30 backdrop-blur-sm p-4 rounded-xl text-left transition flex items-center gap-4 group">
                        <div class="w-10 h-10 bg-white/20 rounded-lg flex items-center justify-center group-hover:bg-white group-hover:text-purple-600 transition">
                            <i class="fas fa-book-open"></i>
                        </div>
                        <div>
                            <p class="font-bold text-sm">View Materials</p>
                            <p class="text-[10px] opacity-80">Manage uploads</p>
                        </div>
                    </a>

                    <a href="{{ route('educator.my_mentor') }}" class="bg-white/20 hover:bg-white/30 backdrop-blur-sm p-4 rounded-xl text-left transition flex items-center gap-4 group">
                        <div class="w-10 h-10 bg-white/20 rounded-lg flex items-center justify-center group-hover:bg-white group-hover:text-purple-600 transition">
                            <i class="far fa-star"></i>
                        </div>
                        <div>
                            <p class="font-bold text-sm">My AI Mentor</p>
                            <p class="text-[10px] opacity-80">Configure AI</p>
                        </div>
                    </a>

                </div>
            </div>

            <div class="bg-blue-50 border border-blue-100 rounded-2xl p-6 flex items-start gap-4">
                <div class="w-10 h-10 bg-blue-500 rounded-lg flex items-center justify-center text-white text-lg shrink-0">
                    <i class="fas fa-book-reader"></i>
                </div>
                <div>
                    <h3 class="font-bold text-lg text-gray-900 mb-2">Tips for Better AI Training</h3>
                    <ul class="space-y-1 text-sm text-gray-600">
                        <li class="flex items-center gap-2"><span class="text-blue-500">•</span> Upload materi yang lengkap mencakup berbagai skenario.</li>
                        <li class="flex items-center gap-2"><span class="text-blue-500">•</span> Sertakan contoh percakapan nyata dan format Q&A.</li>
                        <li class="flex items-center gap-2"><span class="text-blue-500">•</span> Perbarui materi secara berkala agar respons AI tetap relevan.</li>
                    </ul>
                </div>
            </div>

            <div class="h-10"></div>

        </main>
    </div>

</body>
</html>