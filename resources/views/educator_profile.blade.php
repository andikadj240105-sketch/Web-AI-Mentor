<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile - Educator Portal</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; overscroll-behavior: none; }
    </style>
</head>
<body class="bg-gray-50 text-gray-800 h-screen overflow-hidden">

    <div class="flex h-full">

        @include('educator_sidebar')

        <main class="flex-1 ml-64 h-full overflow-y-auto p-8 relative">
            
            <div class="mb-6">
                <h1 class="text-2xl font-bold text-gray-900">My Profile</h1>
                <p class="text-gray-500 text-sm">Kelola informasi pribadi dan kredensial Anda</p>

                @if(session('success'))
                    <div class="mt-4 bg-green-100 border border-green-200 text-green-700 px-4 py-3 rounded-xl text-sm flex items-center gap-2">
                        <i class="fas fa-check-circle"></i> {{ session('success') }}
                    </div>
                @endif
                @if(session('error'))
                    <div class="mt-4 bg-red-100 border border-red-200 text-red-700 px-4 py-3 rounded-xl text-sm flex items-center gap-2">
                        <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
                    </div>
                @endif
                 @if($errors->any())
                    <div class="mt-4 bg-red-100 border border-red-200 text-red-700 px-4 py-3 rounded-xl text-sm">
                        <ul class="list-disc pl-5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>

            <div class="bg-white rounded-2xl border border-gray-100 p-6 mb-6 shadow-sm flex items-center gap-6">
                <div class="w-20 h-20 bg-[#8b5cf6] rounded-full flex items-center justify-center text-white text-3xl font-bold shadow-lg shadow-purple-200 relative shrink-0 overflow-hidden">
                    <img src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&background=8b5cf6&color=fff" alt="{{ $user->name }}" class="w-full h-full object-cover">
                </div>
                <div>
                    <h2 class="text-xl font-bold text-gray-900">{{ $user->name }}</h2>
                    <p class="text-sm text-gray-500 mb-3">{{ $user->title ?? 'Educator' }}</p>
                    <div class="flex gap-2">
                        <span class="px-2.5 py-1 bg-blue-50 text-blue-600 text-[10px] font-bold rounded-md border border-blue-100">Educator</span>
                        <span class="px-2.5 py-1 bg-green-50 text-green-600 text-[10px] font-bold rounded-md border border-green-100 flex items-center gap-1"><i class="fas fa-check-circle"></i> Active</span>
                        @if($user->years_experience)
                        <span class="px-2.5 py-1 bg-purple-50 text-purple-600 text-[10px] font-bold rounded-md border border-purple-100">{{ $user->years_experience }}+ years exp</span>
                        @endif
                    </div>
                </div>
            </div>

            <form action="{{ route('educator.profile.update') }}" method="POST">
                @csrf
                @method('PUT')

                <div class="bg-white rounded-2xl border border-gray-100 p-6 mb-6 shadow-sm">
                    <div class="flex items-center gap-3 mb-6">
                        <div class="w-8 h-8 bg-indigo-50 rounded-lg flex items-center justify-center text-indigo-600">
                            <i class="far fa-user"></i>
                        </div>
                        <h3 class="text-lg font-bold text-gray-900">Personal Information</h3>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-xs font-bold text-gray-500 mb-1">Full Name</label>
                            <input type="text" name="name" value="{{ old('name', $user->name) }}" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-[#8b5cf6] text-sm font-semibold text-gray-800">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-500 mb-1">Email Address</label>
                            <input type="email" name="email" value="{{ old('email', $user->email) }}" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-[#8b5cf6] text-sm font-semibold text-gray-800">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-500 mb-1">Phone Number</label>
                            <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" placeholder="+62..." class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-[#8b5cf6] text-sm font-semibold text-gray-800">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-500 mb-1">Location</label>
                            <input type="text" name="location" value="{{ old('location', $user->location) }}" placeholder="City, Country" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-[#8b5cf6] text-sm font-semibold text-gray-800">
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-2xl border border-gray-100 p-6 mb-6 shadow-sm">
                    <div class="flex items-center gap-3 mb-6">
                        <div class="w-8 h-8 bg-purple-50 rounded-lg flex items-center justify-center text-purple-600">
                            <i class="fas fa-briefcase"></i>
                        </div>
                        <h3 class="text-lg font-bold text-gray-900">Professional Information</h3>
                    </div>

                    <div class="space-y-5">
                        <div>
                            <label class="block text-xs font-bold text-gray-500 mb-1">Professional Title</label>
                            <input type="text" name="title" value="{{ old('title', $user->title) }}" placeholder="e.g. Senior Career Coach" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-[#8b5cf6] text-sm font-semibold text-gray-800">
                        </div>
                        
                        <div>
                            <label class="block text-xs font-bold text-gray-500 mb-1">Years of Experience</label>
                            <input type="number" name="years_experience" value="{{ old('years_experience', $user->years_experience) }}" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-[#8b5cf6] text-sm font-semibold text-gray-800">
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-gray-500 mb-2">Specialization (Pisahkan dengan koma)</label>
                            <input type="text" name="specialization" value="{{ old('specialization', $user->specialization) }}" placeholder="Career Development, Interview Coaching, HR Consulting" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-[#8b5cf6] text-sm font-semibold text-gray-800">
                            
                            @if($user->specialization)
                            <div class="flex flex-wrap gap-2 mt-3">
                                @foreach(explode(',', $user->specialization) as $spec)
                                    <div class="px-3 py-1.5 bg-indigo-50 text-indigo-600 text-xs font-bold rounded-full border border-indigo-100">
                                        {{ trim($spec) }}
                                    </div>
                                @endforeach
                            </div>
                            @endif
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-gray-500 mb-1">Bio</label>
                            <textarea name="bio" rows="4" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-[#8b5cf6] text-sm font-medium text-gray-700 resize-none">{{ old('bio', $user->bio) }}</textarea>
                        </div>
                    </div>
                </div>
                
                <button type="submit" class="w-full bg-[#8b5cf6] hover:bg-[#7c3aed] text-white font-bold py-3.5 rounded-xl shadow-lg shadow-purple-200 transition transform active:scale-95 flex items-center justify-center gap-2 mb-8">
                    <i class="fas fa-save"></i> Save Profile Changes
                </button>
            </form>
            <form action="{{ route('educator.password.update') }}" method="POST">
                @csrf
                @method('PUT')
                
                <div class="bg-white rounded-2xl border border-gray-100 p-6 mb-8 shadow-sm">
                    <div class="flex items-center gap-3 mb-6">
                        <div class="w-8 h-8 bg-red-50 rounded-lg flex items-center justify-center text-red-500">
                            <i class="fas fa-lock"></i>
                        </div>
                        <h3 class="text-lg font-bold text-gray-900">Security (Change Password)</h3>
                    </div>

                    <div class="space-y-4">
                        <div>
                            <label class="block text-xs font-bold text-gray-500 mb-1">Current Password</label>
                            <input type="password" name="current_password" required placeholder="Enter current password" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-red-500 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-500 mb-1">New Password</label>
                            <input type="password" name="new_password" required placeholder="Enter new password" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-red-500 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-500 mb-1">Confirm New Password</label>
                            <input type="password" name="new_password_confirmation" required placeholder="Confirm new password" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-red-500 text-sm">
                        </div>
                        
                        <div class="pt-2 text-right">
                            <button type="submit" class="px-6 py-2.5 border border-red-200 bg-red-50 text-red-600 rounded-xl text-sm font-bold hover:bg-red-100 transition">
                                Update Password
                            </button>
                        </div>
                    </div>
                </div>
            </form>
            <div class="h-4"></div> 
        </main>
    </div>

</body>
</html>