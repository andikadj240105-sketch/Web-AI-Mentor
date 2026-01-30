<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AI Mentor Management - AI Mentor</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style> body { font-family: 'Plus Jakarta Sans', sans-serif; } </style>
</head>
<body class="bg-gray-50 text-gray-800">

    <div class="flex min-h-screen">

        @include('admin_sidebar')

        <main class="flex-1 ml-64 p-8">
            
            <div class="flex justify-between items-center mb-8">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">AI Mentor Management</h1>
                    <p class="text-gray-500 text-sm">Kelola AI Mentor dan pantau aktivitasnya</p>
                </div>
                <button onclick="toggleModal('addMentorModal')" class="px-5 py-2.5 bg-[#8b5cf6] text-white rounded-xl text-sm font-semibold hover:bg-purple-700 transition shadow-lg shadow-purple-200 flex items-center gap-2">
                    <i class="fas fa-plus"></i> Add New Mentor
                </button>
            </div>

            @if(session('success'))
                <div class="mb-6 bg-green-100 border border-green-200 text-green-700 px-4 py-3 rounded-xl text-sm flex items-center gap-2">
                    <i class="fas fa-check-circle"></i> {{ session('success') }}
                </div>
            @endif
            @if($errors->any())
                <div class="mb-6 bg-red-100 border border-red-200 text-red-700 px-4 py-3 rounded-xl text-sm">
                    <ul class="list-disc pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                <div class="bg-white p-5 rounded-2xl border border-gray-100 shadow-sm">
                    <p class="text-xs text-gray-400 font-medium mb-1">Total Mentors</p>
                    <h3 class="text-2xl font-bold text-gray-800">{{ $mentors->count() }}</h3>
                </div>
                <div class="bg-white p-5 rounded-2xl border border-gray-100 shadow-sm">
                    <p class="text-xs text-gray-400 font-medium mb-1">Active Mentors</p>
                    <h3 class="text-2xl font-bold text-gray-800">{{ $mentors->count() }}</h3> </div>
                <div class="bg-white p-5 rounded-2xl border border-gray-100 shadow-sm">
                    <p class="text-xs text-gray-400 font-medium mb-1">Total Educators</p>
                    <h3 class="text-2xl font-bold text-gray-800">{{ $educators->count() }}</h3>
                </div>
                <div class="bg-white p-5 rounded-2xl border border-gray-100 shadow-sm">
                    <p class="text-xs text-gray-400 font-medium mb-1">Total Sessions</p>
                    <h3 class="text-2xl font-bold text-gray-800">{{ $mentors->sum('chat_sessions_count') }}</h3>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

                @forelse($mentors as $mentor)
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden hover:shadow-md transition group">
                    <div class="h-40 relative bg-gray-100">
                        <img src="{{ $mentor->image ?? 'https://ui-avatars.com/api/?name='.urlencode($mentor->name) }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                        <span class="absolute top-3 right-3 bg-green-500 text-white text-[10px] font-bold px-2 py-0.5 rounded-full shadow-sm">Active</span>
                    </div>
                    
                    <div class="p-5">
                        <h3 class="font-bold text-lg text-gray-900 mb-1">{{ $mentor->name }}</h3>
                        <div class="flex items-center gap-1 text-xs text-gray-500 mb-3">
                            <i class="fas fa-comment-dots text-indigo-400"></i> <span class="font-bold text-gray-800">{{ $mentor->chat_sessions_count }}</span> sessions
                        </div>

                        <div class="mb-4">
                            <div class="flex justify-between text-[10px] font-bold text-gray-500 mb-1">
                                <span>Training Context</span>
                                <span>Ready</span>
                            </div>
                            <div class="w-full bg-gray-100 rounded-full h-1.5">
                                <div class="bg-[#8b5cf6] h-1.5 rounded-full" style="width: 100%"></div>
                            </div>
                        </div>

                        <div class="flex flex-wrap gap-2 mb-4">
                            <span class="px-2 py-1 bg-indigo-50 text-indigo-600 text-[10px] font-bold rounded-md uppercase">{{ $mentor->category }}</span>
                        </div>

                        <div class="flex items-center gap-2 mb-5 border-t border-gray-50 pt-3">
                            <div class="w-8 h-8 rounded-full bg-gray-200 overflow-hidden">
                                <img src="https://ui-avatars.com/api/?name={{ urlencode($mentor->user->name ?? 'Admin') }}" alt="">
                            </div>
                            <div class="text-xs">
                                <p class="text-gray-400 text-[10px]">Trained by</p>
                                <p class="font-bold text-gray-700 truncate w-40">{{ $mentor->user->name ?? 'System Admin' }}</p>
                            </div>
                        </div>

                        <div class="flex gap-2">
                            <a href="#" class="flex-1 py-2 bg-indigo-50 text-indigo-600 text-xs font-bold rounded-lg hover:bg-indigo-100 transition flex items-center justify-center gap-2">
                                <i class="far fa-edit"></i> Edit
                            </a>
                            
                            <form action="{{ route('admin.mentors.delete', $mentor->id) }}" method="POST" onsubmit="return confirm('Hapus mentor ini? Data chat juga akan hilang.');">
                                @csrf @method('DELETE')
                                <button type="submit" class="w-10 h-full bg-red-50 text-red-500 text-xs font-bold rounded-lg hover:bg-red-100 transition flex items-center justify-center">
                                    <i class="far fa-trash-alt"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
                @empty
                <div class="col-span-3 text-center py-20 bg-white rounded-2xl border border-dashed border-gray-300">
                    <i class="fas fa-robot text-4xl text-gray-300 mb-3"></i>
                    <p class="text-gray-500">Belum ada AI Mentor yang dibuat.</p>
                </div>
                @endforelse

            </div>

        </main>
    </div>

    <div id="addMentorModal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" onclick="toggleModal('addMentorModal')"></div>
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen">&#8203;</span>

            <div class="inline-block align-bottom bg-white rounded-2xl text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg w-full">
                <form action="{{ route('admin.mentors.store') }}" method="POST">
                    @csrf
                    <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                        <h3 class="text-lg leading-6 font-bold text-gray-900 mb-4">Tambah AI Mentor Baru</h3>
                        
                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-2">Nama Mentor</label>
                            <input type="text" name="name" placeholder="Contoh: AI Mentor Bisnis" required class="shadow-sm border rounded-xl w-full py-2 px-3 text-gray-700 focus:outline-none focus:ring-2 focus:ring-purple-500">
                        </div>

                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-2">Slug (URL Unik)</label>
                            <input type="text" name="slug" placeholder="ai-mentor-bisnis" required class="shadow-sm border rounded-xl w-full py-2 px-3 text-gray-700 focus:outline-none focus:ring-2 focus:ring-purple-500">
                        </div>

                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-2">Kategori</label>
                            <input type="text" name="category" placeholder="Bisnis / Teknologi / Kesehatan" required class="shadow-sm border rounded-xl w-full py-2 px-3 text-gray-700 focus:outline-none focus:ring-2 focus:ring-purple-500">
                        </div>

                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-2">Bio / Persona AI</label>
                            <textarea name="bio" rows="3" placeholder="Jelaskan keahlian mentor ini..." required class="shadow-sm border rounded-xl w-full py-2 px-3 text-gray-700 focus:outline-none focus:ring-2 focus:ring-purple-500"></textarea>
                        </div>

                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-2">Assign ke Educator</label>
                            <select name="user_id" required class="shadow-sm border rounded-xl w-full py-2 px-3 text-gray-700 focus:outline-none focus:ring-2 focus:ring-purple-500">
                                <option value="">-- Pilih Educator --</option>
                                @foreach($educators as $edu)
                                    <option value="{{ $edu->id }}">{{ $edu->name }} ({{ $edu->email }})</option>
                                @endforeach
                            </select>
                            <p class="text-xs text-gray-400 mt-1">Educator ini yang akan mengupload materi training nanti.</p>
                        </div>

                    </div>
                    <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                        <button type="submit" class="w-full inline-flex justify-center rounded-xl border border-transparent shadow-sm px-4 py-2 bg-purple-600 text-base font-medium text-white hover:bg-purple-700 focus:outline-none sm:ml-3 sm:w-auto sm:text-sm">
                            Simpan Mentor
                        </button>
                        <button type="button" onclick="toggleModal('addMentorModal')" class="mt-3 w-full inline-flex justify-center rounded-xl border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">
                            Batal
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function toggleModal(modalID){
            document.getElementById(modalID).classList.toggle("hidden");
        }
    </script>
</body>
</html>