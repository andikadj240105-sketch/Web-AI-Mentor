<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My AI Mentor - Educator Portal</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style> body { font-family: 'Plus Jakarta Sans', sans-serif; } </style>
</head>
<body class="bg-gray-50 text-gray-800 h-screen overflow-hidden">

    <div class="flex h-full">
        @include('educator_sidebar')

        <main class="flex-1 ml-64 h-full overflow-y-auto p-8 relative">
            
            <div class="mb-6">
                <h1 class="text-2xl font-bold text-gray-900">My AI Mentor</h1>
                <p class="text-gray-500 text-sm">Kelola profil dan kepribadian AI Mentor Anda</p>
                
                @if(session('success'))
                    <div class="mt-4 bg-green-100 border border-green-200 text-green-700 px-4 py-3 rounded-xl text-sm flex items-center gap-2">
                        <i class="fas fa-check-circle"></i> {{ session('success') }}
                    </div>
                @endif
            </div>

            @if($mentor)
                <form action="{{ route('educator.my_mentor.update', $mentor->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="relative h-48 rounded-2xl overflow-hidden mb-8 shadow-sm group bg-gray-900">
                        <img id="preview-img" src="{{ $mentor->image ?? 'https://ui-avatars.com/api/?name='.urlencode($mentor->name) }}" class="w-full h-full object-cover opacity-80">
                        <div class="absolute inset-0 bg-gradient-to-r from-black/80 via-black/40 to-transparent"></div>
                        
                        <div class="absolute bottom-6 left-8 text-white">
                            <h2 class="text-2xl font-bold mb-1">{{ $mentor->name }}</h2>
                            <p class="text-sm opacity-90">Managed by {{ Auth::user()->name }}</p>
                        </div>

                        <input type="file" name="image" id="file-input" class="hidden" accept="image/*" onchange="previewImage(event)">

                        <button type="button" onclick="document.getElementById('file-input').click()" class="absolute bottom-6 right-6 bg-white/20 hover:bg-white/30 backdrop-blur-md text-white px-4 py-2 rounded-lg text-xs font-bold transition flex items-center gap-2 border border-white/30 cursor-pointer">
                            <i class="fas fa-camera"></i> Change Photo
                        </button>
                    </div>

                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
                        
                        <div class="space-y-5">
                            <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm">
                                <h3 class="font-bold text-gray-800 mb-4">General Information</h3>
                                
                                <div class="mb-4">
                                    <label class="block text-xs font-bold text-gray-500 mb-1">AI Mentor Name</label>
                                    <input type="text" name="name" value="{{ old('name', $mentor->name) }}" class="w-full px-4 py-3 rounded-xl border border-gray-200 bg-gray-50 text-gray-700 text-sm font-semibold focus:outline-none focus:bg-white focus:border-[#8b5cf6] transition">
                                </div>
                                
                                <div class="mb-4">
                                    <label class="block text-xs font-bold text-gray-500 mb-1">Category / Expertise</label>
                                    <input type="text" name="category" value="{{ old('category', $mentor->category) }}" class="w-full px-4 py-3 rounded-xl border border-gray-200 bg-gray-50 text-gray-700 text-sm font-semibold focus:outline-none focus:bg-white focus:border-[#8b5cf6] transition">
                                </div>

                                <div>
                                    <label class="block text-xs font-bold text-gray-500 mb-1">Bio / Persona Description</label>
                                    <textarea name="bio" rows="4" class="w-full px-4 py-3 rounded-xl border border-gray-200 bg-gray-50 text-gray-700 text-sm font-medium focus:outline-none focus:bg-white focus:border-[#8b5cf6] transition resize-none">{{ old('bio', $mentor->bio) }}</textarea>
                                </div>

                                <div class="mt-6 text-right">
                                    <button type="submit" class="px-6 py-2 bg-[#8b5cf6] text-white text-sm font-bold rounded-xl hover:bg-purple-700 transition shadow-lg shadow-purple-200">
                                        Save Changes
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div>
                            <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm mb-6">
                                <h3 class="font-bold text-gray-800 mb-4">Performance Overview</h3>
                                <div class="mb-6">
                                    <div class="flex justify-between items-end mb-2">
                                        <div>
                                            <p class="text-xs font-bold text-gray-500">Total Sessions</p>
                                            <h3 class="text-2xl font-bold text-[#8b5cf6]">{{ $mentor->chat_sessions_count }}</h3>
                                        </div>
                                        <span class="text-xs text-green-500 font-bold bg-green-50 px-2 py-1 rounded-lg">Active</span>
                                    </div>
                                    <div class="w-full bg-gray-100 rounded-full h-2.5 mb-2">
                                        <div class="bg-[#8b5cf6] h-2.5 rounded-full" style="width: 100%"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>

            @else
                <div class="flex flex-col items-center justify-center h-[60vh] text-center">
                    <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mb-6 text-gray-400 text-4xl">
                        <i class="fas fa-robot"></i>
                    </div>
                    <h2 class="text-xl font-bold text-gray-900 mb-2">Belum Ada Mentor Ditugaskan</h2>
                    <p class="text-gray-500 max-w-md mb-6">Silakan hubungi Admin.</p>
                </div>
            @endif
            <div class="h-10"></div> 
        </main>
    </div>

    <script>
        function previewImage(event) {
            const reader = new FileReader();
            reader.onload = function(){
                const output = document.getElementById('preview-img');
                output.src = reader.result;
            }
            reader.readAsDataURL(event.target.files[0]);
        }
    </script>
</body>
</html>