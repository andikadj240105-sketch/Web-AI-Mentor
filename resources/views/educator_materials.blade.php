<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Training Materials - Educator Portal</title>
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
                <h1 class="text-2xl font-bold text-gray-900">My Training Materials</h1>
                <p class="text-gray-500 text-sm">Manage all your uploaded training materials</p>
            </div>

            <div class="mb-8 bg-white p-2 rounded-2xl border border-gray-100 shadow-sm flex items-center">
                <div class="relative w-full">
                    <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-gray-400">
                        <i class="fas fa-search"></i>
                    </span>
                    <input type="text" placeholder="Search materials..." 
                        class="w-full pl-10 pr-4 py-3 rounded-xl focus:outline-none text-sm text-gray-700 placeholder-gray-400">
                </div>
                <button class="px-6 py-3 bg-gray-50 text-gray-600 rounded-xl font-bold text-sm hover:bg-gray-100 transition border border-gray-100 ml-2">
                    Filter
                </button>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                <div class="bg-white p-5 rounded-2xl border border-gray-100 shadow-sm">
                    <p class="text-xs text-gray-400 font-medium mb-1">Total Materials</p>
                    <h3 class="text-2xl font-bold text-gray-900">5</h3>
                </div>
                <div class="bg-white p-5 rounded-2xl border border-gray-100 shadow-sm">
                    <p class="text-xs text-gray-400 font-medium mb-1">Active</p>
                    <h3 class="text-2xl font-bold text-green-500">4</h3>
                </div>
                <div class="bg-white p-5 rounded-2xl border border-gray-100 shadow-sm">
                    <p class="text-xs text-gray-400 font-medium mb-1">Total Pages</p>
                    <h3 class="text-2xl font-bold text-gray-900">162</h3>
                </div>
                <div class="bg-white p-5 rounded-2xl border border-gray-100 shadow-sm">
                    <p class="text-xs text-gray-400 font-medium mb-1">Total Size</p>
                    <h3 class="text-2xl font-bold text-gray-900">8.8 MB</h3>
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden mb-8">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-50 border-b border-gray-100 text-xs uppercase text-gray-400 font-semibold tracking-wider">
                            <th class="px-6 py-4">File Name</th>
                            <th class="px-6 py-4">Mentor</th>
                            <th class="px-6 py-4">Upload Date</th>
                            <th class="px-6 py-4">Size</th>
                            <th class="px-6 py-4">Pages</th>
                            <th class="px-6 py-4">Status</th>
                            <th class="px-6 py-4 text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
    
    @forelse($materials as $material)
        <tr class="hover:bg-gray-50 transition">
            <td class="px-6 py-4">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 bg-red-50 text-red-500 rounded flex items-center justify-center">
                        <i class="fas fa-file-pdf"></i>
                    </div>
                    <span class="text-sm font-bold text-gray-800">{{ $material->file_name }}</span>
                </div>
            </td>
            <td class="px-6 py-4 text-xs font-medium text-gray-600">
                {{ $material->mentor->name ?? 'AI Mentor' }}
            </td>
            <td class="px-6 py-4 text-xs text-gray-500">
                {{ $material->created_at->format('d/m/Y') }}
            </td>
            <td class="px-6 py-4 text-xs text-gray-500">
                {{ $material->file_size }}
            </td>
            <td class="px-6 py-4 text-xs text-gray-500">
                -
            </td>
            <td class="px-6 py-4">
                @if($material->status == 'active')
                    <span class="bg-green-50 text-green-600 px-2.5 py-1 rounded-full text-[10px] font-bold border border-green-100">Active</span>
                @elseif($material->status == 'processing')
                    <span class="bg-blue-50 text-blue-600 px-2.5 py-1 rounded-full text-[10px] font-bold border border-blue-100">Processing</span>
                @else
                    <span class="bg-red-50 text-red-600 px-2.5 py-1 rounded-full text-[10px] font-bold border border-red-100">Failed</span>
                @endif
            </td>
            <td class="px-6 py-4 text-center">
                <div class="flex justify-center gap-3 text-gray-400">
                    <a href="{{ asset('storage/' . $material->file_path) }}" target="_blank" class="hover:text-indigo-600" title="View PDF">
                        <i class="far fa-eye"></i>
                    </a>
                </div>
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="7" class="px-6 py-10 text-center text-gray-400">
                <div class="flex flex-col items-center justify-center">
                    <i class="far fa-folder-open text-3xl mb-3 opacity-50"></i>
                    <p class="text-sm">Belum ada materi training yang diupload.</p>
                    <a href="/educator/training" class="text-indigo-500 text-xs font-bold mt-2 hover:underline">Upload Sekarang</a>
                </div>
            </td>
        </tr>
    @endforelse

</tbody>
                </table>
            </div>

            <div class="h-10"></div> </main>
    </div>

</body>
</html>