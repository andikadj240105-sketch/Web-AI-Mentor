<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AI Training - Educator Portal</title>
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
                <h1 class="text-2xl font-bold text-gray-900">Upload Training Materials</h1>
                <p class="text-gray-500 text-sm">Upload PDF files to train your AI Mentor with your knowledge and expertise</p>
            </div>

            @if($errors->any())
                <div class="bg-red-50 text-red-500 p-4 rounded-xl mb-6 font-bold text-sm border border-red-100 flex items-center gap-2">
                    <i class="fas fa-exclamation-circle"></i> {{ $errors->first() }}
                </div>
            @endif
            @if(session('success'))
                <div class="bg-green-50 text-green-600 p-4 rounded-xl mb-6 font-bold text-sm border border-green-100 flex items-center gap-2">
                    <i class="fas fa-check-circle"></i> {{ session('success') }}
                </div>
            @endif

            <form action="{{ route('training.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="bg-white rounded-2xl border border-gray-100 p-6 mb-6 shadow-sm">
                    <label class="block text-sm font-bold text-gray-700 mb-2">Select AI Mentor to Train</label>
                    <div class="relative">
                        <select name="mentor_id" class="w-full appearance-none bg-gray-50 border border-gray-200 text-gray-700 py-3 px-4 pr-8 rounded-xl leading-tight focus:outline-none focus:bg-white focus:border-[#8b5cf6] font-medium">
                            <option value="1">AI Mentor Karir - Career Coach</option>
                            <option value="2">AI Mentor Bisnis - Startup Strategy</option>
                        </select>
                        <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-gray-500">
                            <i class="fas fa-chevron-down text-xs"></i>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-3xl border-2 border-dashed border-gray-200 p-12 mb-6 flex flex-col items-center justify-center text-center hover:border-[#8b5cf6] hover:bg-purple-50/30 transition cursor-pointer group shadow-sm min-h-[300px] relative">
                    
                    <input type="file" name="file" accept=".pdf" 
                        class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-20"
                        onchange="document.getElementById('fileNameDisplay').innerText = this.files[0].name; document.getElementById('fileNameDisplay').classList.add('text-[#8b5cf6]');">

                    <div class="relative z-10 flex flex-col items-center">
                        <div class="w-20 h-20 bg-[#8b5cf6] text-white rounded-full flex items-center justify-center text-3xl mb-6 shadow-lg shadow-purple-200 group-hover:scale-110 transition">
                            <i class="fas fa-cloud-upload-alt"></i>
                        </div>
                        
                        <h3 class="text-2xl font-bold text-gray-900 mb-2 transition" id="fileNameDisplay">Drop your PDF files here</h3>
                        <p class="text-gray-500 mb-8">or click to browse from your computer</p>
                        
                        <div class="px-8 py-3 bg-[#8b5cf6] text-white rounded-xl font-bold text-sm shadow-lg shadow-purple-200 hover:bg-[#7c3aed] transition transform active:scale-95">
                            Browse Files
                        </div>
                        
                        <div class="flex gap-6 mt-8 text-xs text-gray-400 font-medium">
                            <span class="flex items-center gap-1"><i class="fas fa-check-circle text-green-500"></i> PDF format only</span>
                            <span class="flex items-center gap-1"><i class="fas fa-check-circle text-green-500"></i> Max 10MB per file</span>
                        </div>
                    </div>
                </div>

                <div class="flex justify-end mb-8">
                    <button type="submit" class="bg-green-500 hover:bg-green-600 text-white font-bold py-3 px-8 rounded-xl shadow-lg shadow-green-200 transition transform active:scale-95 flex items-center gap-2">
                        <i class="fas fa-rocket"></i> Upload & Start Training
                    </button>
                </div>

            </form>
            <div class="bg-gradient-to-br from-[#8b5cf6] to-[#a855f7] rounded-3xl p-8 text-white shadow-xl shadow-purple-200">
                <div class="flex items-center gap-3 mb-6 border-b border-white/20 pb-4">
                    <i class="fas fa-book-open text-xl"></i>
                    <h3 class="font-bold text-lg">Content Guidelines for Best Results</h3>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div class="bg-white/10 rounded-2xl p-5 backdrop-blur-sm border border-white/10">
                        <h4 class="font-bold text-base mb-4 flex items-center gap-2">
                            <i class="fas fa-check-circle text-green-300"></i> What to Include:
                        </h4>
                        <ul class="space-y-2 text-sm text-white/90">
                            <li class="flex items-start gap-2 text-xs leading-relaxed opacity-90">• Common questions and detailed answers</li>
                            <li class="flex items-start gap-2 text-xs leading-relaxed opacity-90">• Real case studies and examples</li>
                            <li class="flex items-start gap-2 text-xs leading-relaxed opacity-90">• Step-by-step guides and frameworks</li>
                            <li class="flex items-start gap-2 text-xs leading-relaxed opacity-90">• Best practices and recommendations</li>
                        </ul>
                    </div>

                    <div class="bg-white/10 rounded-2xl p-5 backdrop-blur-sm border border-white/10">
                        <h4 class="font-bold text-base mb-4 flex items-center gap-2">
                            <i class="fas fa-lightbulb text-yellow-300"></i> Tips:
                        </h4>
                        <ul class="space-y-2 text-sm text-white/90">
                            <li class="flex items-start gap-2 text-xs leading-relaxed opacity-90">• Use clear, conversational language</li>
                            <li class="flex items-start gap-2 text-xs leading-relaxed opacity-90">• Include diverse scenarios</li>
                            <li class="flex items-start gap-2 text-xs leading-relaxed opacity-90">• Update content regularly</li>
                            <li class="flex items-start gap-2 text-xs leading-relaxed opacity-90">• Ensure text is searchable (not scanned images)</li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="h-10"></div> 
            
        </main>
    </div>

</body>
</html>