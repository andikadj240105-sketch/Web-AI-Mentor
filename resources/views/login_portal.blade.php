<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - AI Mentor</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .toggle-anim { transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); }
    </style>
</head>
<body class="bg-[#f8f9ff] h-screen w-full flex flex-col items-center justify-center relative overflow-hidden">

    <a href="/" class="absolute top-8 left-8 text-gray-400 hover:text-gray-600 text-xs font-bold flex items-center gap-2 transition z-10">
        <i class="fas fa-arrow-left"></i> Back to Home
    </a>

    <div class="bg-white w-full max-w-[360px] rounded-[30px] shadow-[0_20px_50px_-12px_rgba(0,0,0,0.1)] overflow-hidden relative z-20">
        
        <div class="bg-[#7c3aed] pt-8 pb-6 px-6 text-center text-white relative">
            <div class="flex flex-col items-center relative z-10">
                <div class="w-12 h-12 bg-white/20 backdrop-blur-md rounded-xl flex items-center justify-center text-2xl mb-3 border border-white/10 shadow-sm">
                    <i class="fas fa-brain"></i>
                </div>
                <h1 class="text-xl font-bold tracking-tight">AI Mentor</h1>
                <p class="text-[11px] text-purple-200 mt-0.5">Login to your account</p>
            </div>
            
            <div class="absolute top-[-50%] left-[-50%] w-[200%] h-[200%] bg-gradient-to-b from-white/5 to-transparent rounded-full pointer-events-none"></div>
        </div>

        <div class="p-6">
            
            <div class="bg-gray-100 p-1 rounded-full flex mb-6 relative h-10 items-center">
                <div id="slider" class="absolute left-1 top-1 w-[calc(50%-4px)] h-8 bg-[#7c3aed] rounded-full shadow-sm toggle-anim z-0"></div>
                
                <button onclick="setRole('educator')" id="btn-educator" class="flex-1 text-[11px] font-bold text-white relative z-10 toggle-anim h-full rounded-full">
                    <i class="far fa-user mr-1"></i> Educator
                </button>
                <button onclick="setRole('admin')" id="btn-admin" class="flex-1 text-[11px] font-bold text-gray-500 relative z-10 toggle-anim h-full rounded-full">
                    <i class="fas fa-shield-alt mr-1"></i> Admin
                </button>
            </div>

            <form action="{{ route('login.process') }}" method="POST">
    @csrf <div class="mb-3">
        <label class="block text-[10px] font-bold text-gray-400 mb-1.5 ml-1">Email Address</label>
        <div class="relative group">
            <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-gray-400 group-focus-within:text-[#7c3aed] transition text-sm">
                <i class="far fa-envelope"></i>
            </span>
            <input type="email" name="email" id="email" placeholder="educator@email.com" 
                class="w-full pl-10 pr-3 py-2.5 rounded-xl border border-gray-200 focus:outline-none focus:ring-1 focus:ring-[#7c3aed] focus:border-[#7c3aed] text-xs font-semibold text-gray-700 placeholder-gray-300 transition h-10" required>
        </div>
    </div>

    <div class="mb-4">
        <label class="block text-[10px] font-bold text-gray-400 mb-1.5 ml-1">Password</label>
        <div class="relative group">
            <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-gray-400 group-focus-within:text-[#7c3aed] transition text-sm">
                <i class="fas fa-lock"></i>
            </span>
            <input type="password" name="password" id="password" placeholder="Enter your password" 
                class="w-full pl-10 pr-3 py-2.5 rounded-xl border border-gray-200 focus:outline-none focus:ring-1 focus:ring-[#7c3aed] focus:border-[#7c3aed] text-xs font-semibold text-gray-700 placeholder-gray-300 transition h-10" required>
        </div>
    </div>

    @error('email')
        <div class="mb-4 text-[10px] text-red-500 font-bold text-center bg-red-50 p-2 rounded-lg">
            {{ $message }}
        </div>
    @enderror

    <div class="flex items-center justify-between mb-6">
        <label class="flex items-center gap-1.5 text-[10px] text-gray-500 cursor-pointer select-none font-medium">
            <input type="checkbox" class="rounded border-gray-300 text-[#7c3aed] focus:ring-[#7c3aed] w-3 h-3">
            Remember me
        </label>
        <a href="#" class="text-[10px] text-[#7c3aed] font-bold hover:underline">Forgot password?</a>
    </div>

    <button type="submit" id="submitBtn" 
        class="w-full bg-[#7c3aed] hover:bg-[#6d28d9] text-white font-bold py-3 rounded-xl shadow-[0_10px_20px_-10px_rgba(124,58,237,0.5)] transition transform active:scale-[0.98] text-xs h-11">
        Login as Educator
    </button>
</form>

        </div>
    </div>

    <p class="mt-6 text-[10px] text-gray-400 font-medium">
        Don't have an account? <a href="#" class="text-[#7c3aed] font-bold hover:underline">Contact Administrator</a>
    </p>

    <script>
        let currentRole = 'educator';

        function setRole(role) {
            currentRole = role;
            const slider = document.getElementById('slider');
            const btnEducator = document.getElementById('btn-educator');
            const btnAdmin = document.getElementById('btn-admin');
            const submitBtn = document.getElementById('submitBtn');
            const emailInput = document.getElementById('email');
            const demoEmail = document.getElementById('demo-email');
            const demoPass = document.getElementById('demo-pass');

            if (role === 'educator') {
                // Slider Animation
                slider.style.transform = 'translateX(0)';
                slider.classList.remove('bg-gray-800');
                slider.classList.add('bg-[#7c3aed]');

                // Text Colors
                btnEducator.classList.remove('text-gray-500');
                btnEducator.classList.add('text-white');
                btnAdmin.classList.remove('text-white');
                btnAdmin.classList.add('text-gray-500');

                // Content
                submitBtn.innerText = 'Login as Educator';
                submitBtn.classList.remove('bg-gray-800', 'hover:bg-gray-900', 'shadow-gray-400/50');
                submitBtn.classList.add('bg-[#7c3aed]', 'hover:bg-[#6d28d9]', 'shadow-[0_10px_20px_-10px_rgba(124,58,237,0.5)]');
                
                emailInput.placeholder = 'educator@email.com';
                demoEmail.innerText = 'sarah@email.com';
                demoPass.innerText = 'educator123';
            } else {
                // Slider Animation
                slider.style.transform = 'translateX(100%)';
                slider.classList.remove('bg-[#7c3aed]');
                slider.classList.add('bg-gray-800');

                // Text Colors
                btnEducator.classList.remove('text-white');
                btnEducator.classList.add('text-gray-500');
                btnAdmin.classList.remove('text-gray-500');
                btnAdmin.classList.add('text-white');

                // Content
                submitBtn.innerText = 'Login as Admin';
                submitBtn.classList.remove('bg-[#7c3aed]', 'hover:bg-[#6d28d9]', 'shadow-[0_10px_20px_-10px_rgba(124,58,237,0.5)]');
                submitBtn.classList.add('bg-gray-800', 'hover:bg-gray-900', 'shadow-gray-400/50');

                emailInput.placeholder = 'admin@aimentor.com';
                demoEmail.innerText = 'admin@aimentor.com';
                demoPass.innerText = 'admin123';
            }
        }

        function handleLogin(e) {
            e.preventDefault();
            const btn = document.getElementById('submitBtn');
            const originalText = btn.innerText;
            
            btn.innerHTML = '<i class="fas fa-circle-notch fa-spin"></i>';
            btn.classList.add('opacity-80', 'cursor-not-allowed');
            
            setTimeout(() => {
                if (currentRole === 'educator') {
                    window.location.href = '/educator';
                } else {
                    window.location.href = '/admin';
                }
            }, 800);
        }
    </script>
</body>
</html>