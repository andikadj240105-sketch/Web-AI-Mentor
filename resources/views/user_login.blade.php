<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="Content-Security-Policy" content="upgrade-insecure-requests">
    <title>Login - User</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-[#f8f9ff] min-h-screen w-full flex flex-col items-center justify-center relative overflow-hidden text-gray-800 py-10">

    <a href="/" class="absolute top-6 left-6 text-gray-400 hover:text-gray-600 text-[10px] font-bold flex items-center gap-1.5 transition z-10">
        <i class="fas fa-arrow-left"></i> Back
    </a>

    <div class="bg-white w-full max-w-[320px] rounded-[20px] shadow-[0_15px_35px_-10px_rgba(0,0,0,0.08)] overflow-hidden relative z-20 mx-4">
        
        <div class="bg-[#8b5cf6] py-6 px-5 text-center text-white relative">
            <div class="relative z-10 flex flex-col items-center">
                <div class="w-9 h-9 bg-white/20 backdrop-blur-md rounded-xl flex items-center justify-center text-lg mb-2 border border-white/20 shadow-inner">
                    <i class="fas fa-brain"></i>
                </div>
                
                <h1 class="text-base font-bold tracking-tight">Welcome Back!</h1>
                <p class="text-[9px] text-purple-100 opacity-90 mt-0.5">Login to continue learning</p>
            </div>
            
            <div class="absolute top-0 right-0 w-20 h-20 bg-white opacity-5 rounded-full translate-x-6 -translate-y-6 blur-lg"></div>
        </div>

        <div class="p-5">
            
            <form action="{{ route('login.process') }}" method="POST">
                @csrf
                
                <div class="mb-2.5">
                    <label class="block text-[9px] font-bold text-gray-400 mb-1 ml-1">Email Address</label>
                    <div class="relative group">
                        <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400 group-focus-within:text-[#8b5cf6] transition text-[10px]">
                            <i class="far fa-envelope"></i>
                        </span>
                        <input type="email" name="email" placeholder="your@email.com" 
                            class="w-full pl-8 pr-3 py-1.5 rounded-lg border border-gray-200 focus:outline-none focus:ring-1 focus:ring-[#8b5cf6] focus:border-[#8b5cf6] text-[11px] font-semibold text-gray-700 placeholder-gray-300 transition h-9" required>
                    </div>
                </div>

                <div class="mb-2.5">
                    <label class="block text-[9px] font-bold text-gray-400 mb-1 ml-1">Password</label>
                    <div class="relative group">
                        <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400 group-focus-within:text-[#8b5cf6] transition text-[10px]">
                            <i class="fas fa-lock"></i>
                        </span>
                        <input type="password" name="password" placeholder="Enter password" 
                            class="w-full pl-8 pr-8 py-1.5 rounded-lg border border-gray-200 focus:outline-none focus:ring-1 focus:ring-[#8b5cf6] focus:border-[#8b5cf6] text-[11px] font-semibold text-gray-700 placeholder-gray-300 transition h-9" required>
                        <span class="absolute inset-y-0 right-0 pr-2.5 flex items-center text-gray-400 cursor-pointer hover:text-gray-600 text-[10px]">
                            <i class="far fa-eye"></i>
                        </span>
                    </div>
                </div>

                <div class="flex items-center justify-between mb-4">
                    <label class="flex items-center gap-1.5 text-[9px] text-gray-500 cursor-pointer select-none font-medium">
                        <input type="checkbox" class="rounded border-gray-300 text-[#8b5cf6] focus:ring-[#8b5cf6] w-2.5 h-2.5">
                        Remember me
                    </label>
                    <a href="#" class="text-[9px] text-[#8b5cf6] font-bold hover:underline">Forgot?</a>
                </div>

                <button type="submit" 
                    class="w-full bg-[#8b5cf6] hover:bg-[#7c3aed] text-white font-bold py-2 rounded-xl shadow-[0_6px_12px_-4px_rgba(139,92,246,0.5)] transition transform active:scale-[0.98] text-[11px] mb-4 h-9">
                    Login
                </button>

                <div class="relative flex py-1 items-center mb-4">
                    <div class="flex-grow border-t border-gray-100"></div>
                    <span class="flex-shrink-0 mx-2 text-[8px] text-gray-400 font-bold uppercase tracking-wider">Or continue with</span>
                    <div class="flex-grow border-t border-gray-100"></div>
                </div>

                <div class="space-y-2">
                    <button type="button" class="w-full border border-gray-200 bg-white hover:bg-gray-50 text-gray-600 font-bold py-1.5 rounded-lg transition text-[9px] flex items-center justify-center gap-2 h-8">
                        <img src="https://www.svgrepo.com/show/475656/google-color.svg" class="w-3 h-3">
                        <span>Google</span>
                    </button>
                    
                    <button type="button" class="w-full border border-gray-200 bg-white hover:bg-gray-50 text-gray-600 font-bold py-1.5 rounded-lg transition text-[9px] flex items-center justify-center gap-2 h-8">
                        <i class="fab fa-facebook text-[#1877F2] text-[10px]"></i>
                        <span>Facebook</span>
                    </button>

                    <button type="button" class="w-full border border-gray-200 bg-white hover:bg-gray-50 text-gray-600 font-bold py-1.5 rounded-lg transition text-[9px] flex items-center justify-center gap-2 h-8">
                        <i class="fab fa-apple text-gray-900 text-[11px]"></i>
                        <span>Apple</span>
                    </button>
                </div>

                <div class="mt-4 text-center">
                    <p class="text-[9px] text-gray-400 font-medium">
                        New here? <a href="#" class="text-[#8b5cf6] font-bold hover:underline">Sign Up</a>
                    </p>
                </div>

            </form>
        </div>
    </div>

    <div class="mt-4 flex items-center gap-1 text-[8px] text-gray-400 opacity-60">
        <i class="fas fa-lock text-[7px]"></i>
        <span>Encrypted</span>
    </div>

</body>
</html>