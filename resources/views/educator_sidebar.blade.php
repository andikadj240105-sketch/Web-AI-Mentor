<aside class="w-64 bg-white border-r border-gray-100 flex flex-col fixed h-full z-10 transition-all duration-300">
    <div class="p-6 flex items-center gap-3">
        <div class="w-8 h-8 bg-[#8b5cf6] rounded-lg flex items-center justify-center text-white">
            <i class="fas fa-brain"></i>
        </div>
        <div>
            <h1 class="font-bold text-lg text-[#8b5cf6] leading-tight">AI Mentor</h1>
            <p class="text-[10px] text-gray-400 font-medium">Educator Portal</p>
        </div>
    </div>

    <div class="px-6 mb-6">
        <a href="/" class="flex items-center gap-2 text-xs text-gray-400 hover:text-gray-600 transition">
            <i class="fas fa-arrow-left"></i> Back to Site
        </a>
    </div>

    <nav class="flex-1 px-4 space-y-2">
        
        <a href="{{ route('educator.dashboard') }}" class="{{ Request::is('educator') ? 'bg-[#8b5cf6] text-white shadow-lg shadow-purple-200' : 'text-gray-500 hover:bg-gray-50 hover:text-[#8b5cf6]' }} flex items-center gap-3 px-4 py-3 rounded-xl transition group">
            <i class="fas fa-th-large w-5"></i>
            <span class="font-semibold text-sm">Overview</span>
        </a>

        <a href="{{ route('training.create') }}" class="{{ Request::is('educator/training*') ? 'bg-[#8b5cf6] text-white shadow-lg shadow-purple-200' : 'text-gray-500 hover:bg-gray-50 hover:text-[#8b5cf6]' }} flex items-center gap-3 px-4 py-3 rounded-xl transition group">
            <i class="fas fa-cloud-upload-alt w-5 group-hover:text-[#8b5cf6]"></i>
            <span class="font-semibold text-sm">AI Training</span>
        </a>

        <a href="{{ route('materials.index') }}" class="{{ Request::is('educator/materials*') ? 'bg-[#8b5cf6] text-white shadow-lg shadow-purple-200' : 'text-gray-500 hover:bg-gray-50 hover:text-[#8b5cf6]' }} flex items-center gap-3 px-4 py-3 rounded-xl transition group">
            <i class="fas fa-file-alt w-5 group-hover:text-[#8b5cf6]"></i>
            <span class="font-semibold text-sm">Training Materials</span>
        </a>

        <a href="{{ route('educator.my_mentor') }}" class="{{ Request::is('educator/my-mentor*') ? 'bg-[#8b5cf6] text-white shadow-lg shadow-purple-200' : 'text-gray-500 hover:bg-gray-50 hover:text-[#8b5cf6]' }} flex items-center gap-3 px-4 py-3 rounded-xl transition group">
            <i class="fas fa-robot w-5 group-hover:text-[#8b5cf6]"></i>
             <span class="font-semibold text-sm">My AI Mentor</span>
        </a>

        <a href="{{ route('educator.profile') }}" class="{{ Request::is('educator/profile*') ? 'bg-[#8b5cf6] text-white shadow-lg shadow-purple-200' : 'text-gray-500 hover:bg-gray-50 hover:text-[#8b5cf6]' }} flex items-center gap-3 px-4 py-3 rounded-xl transition group">
            <i class="fas fa-user w-5 group-hover:text-[#8b5cf6]"></i>
            <span class="font-semibold text-sm">Profile</span>
        </a>
    </nav>

    <div class="p-4 border-t border-gray-100">
        <div class="flex items-center justify-between gap-2">
            <div class="flex items-center gap-3 overflow-hidden">
                <div class="w-9 h-9 bg-[#8b5cf6] rounded-full flex items-center justify-center text-white font-bold text-xs uppercase shrink-0">
                    {{ substr(Auth::user()->name, 0, 1) }}
                </div>
                <div class="flex flex-col overflow-hidden">
                    <p class="text-xs font-bold text-gray-800 truncate leading-tight w-24">
                        {{ Auth::user()->name }}
                    </p>
                    <p class="text-[10px] text-gray-400 truncate leading-tight w-24">
                        {{ Auth::user()->email }}
                    </p>
                </div>
            </div>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-8 h-8 flex items-center justify-center text-gray-400 hover:text-red-500 hover:bg-red-50 rounded-lg transition" title="Logout">
                    <i class="fas fa-sign-out-alt"></i>
                </button>
            </form>
        </div>
    </div>
</aside>