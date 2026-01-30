<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="Content-Security-Policy" content="upgrade-insecure-requests">
    <title>Chat dengan {{ $mentor->name }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .no-scrollbar::-webkit-scrollbar { display: none; }
        input:focus { outline: none !important; box-shadow: 0 0 0 2px rgba(99, 102, 241, 0.3); }
        @keyframes fadeInUp { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
        .animate-fade-in-up { animation: fadeInUp 0.3s ease-out forwards; }
        .cursor-blink::after { content: '|'; animation: blink-cursor 1s infinite; color: #4f46e5; margin-left: 2px; font-weight: bold; }
        @keyframes blink-cursor { 0%, 100% { opacity: 1; } 50% { opacity: 0; } }
    </style>
</head>
<body class="bg-gray-900 h-screen overflow-hidden flex flex-col md:flex-row">

    <aside class="relative h-[35vh] md:h-full w-full md:w-[65%] overflow-hidden group shrink-0 bg-black">
        
        <img id="avatar-img" 
             src="{{ $mentor->image ? asset($mentor->image) : 'https://ui-avatars.com/api/?name='.urlencode($mentor->name) }}" 
             crossorigin="anonymous"
             class="absolute inset-0 w-full h-full object-cover object-top z-10 block">
        
        <video id="avatar-video" 
               class="absolute inset-0 w-full h-full object-cover object-top z-20 hidden" 
               playsinline>
        </video>

        <div id="avatar-loading" class="absolute inset-0 z-30 flex items-center justify-center bg-black/40 backdrop-blur-sm hidden">
            <div class="text-center">
                <div class="inline-block animate-spin rounded-full h-10 w-10 border-4 border-white border-r-transparent mb-2"></div>
                <p id="loading-text" class="text-white text-xs font-semibold tracking-wider">Generating Video...</p>
            </div>
        </div>
        
        <div class="absolute inset-0 bg-gradient-to-t from-gray-900 via-transparent to-black/30 md:bg-gradient-to-r md:from-transparent md:to-gray-900/90 z-30 pointer-events-none"></div>
        <a href="/mentors" class="absolute top-6 left-6 z-40 w-10 h-10 bg-black/20 backdrop-blur-md border border-white/10 rounded-full flex items-center justify-center text-white hover:bg-black/40 transition">
            <i class="fas fa-arrow-left"></i>
        </a>
        <div class="absolute bottom-12 left-12 w-2/3 text-white z-40 drop-shadow-lg">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-green-500/20 border border-green-500/30 backdrop-blur-md text-green-300 text-xs font-bold mb-3">
                <span class="w-2 h-2 rounded-full bg-green-400 animate-pulse"></span> Online (AI Avatar)
            </div>
            <h1 class="text-5xl font-bold leading-tight mb-2">{{ $mentor->name }}</h1>
            <p class="text-gray-200 text-lg opacity-90 line-clamp-2">{{ $mentor->bio }}</p>
        </div>
    </aside>

    <main class="flex-1 flex flex-col bg-white h-full relative z-10 shadow-none overflow-hidden">
        <header class="flex items-center justify-between px-6 py-4 border-b border-gray-100 bg-white/95 backdrop-blur shrink-0">
            <div>
                <h2 class="font-bold text-gray-800 text-lg">Live Chat</h2>
                <p class="text-xs text-gray-400">Powered by ElevenLabs & Wav2Lip</p>
            </div>
            <button class="w-8 h-8 rounded-full bg-yellow-50 text-yellow-500 flex items-center justify-center"><i class="fas fa-star text-sm"></i></button>
        </header>

        <div id="chatContainer" class="flex-1 overflow-y-auto p-5 space-y-6 bg-gray-50/50 scroll-smooth">
            @forelse($messages as $msg)
                @if($msg->sender == 'user')
                    <div class="flex justify-end animate-fade-in-up">
                        <div class="max-w-[85%] bg-gray-900 text-white px-5 py-3 rounded-2xl rounded-tr-sm shadow-md">
                            <p class="text-sm leading-relaxed">{{ $msg->message }}</p>
                        </div>
                    </div>
                @else
                    <div class="flex justify-start gap-3 animate-fade-in-up">
                        <div class="w-8 h-8 rounded-full bg-indigo-600 flex items-center justify-center text-white text-[10px] font-bold shrink-0 mt-1 shadow-md">AI</div>
                        <div class="max-w-[85%] bg-white border border-gray-200 text-gray-800 px-5 py-3 rounded-2xl rounded-tl-sm shadow-sm">
                            <p class="text-sm leading-relaxed whitespace-pre-line">{{ $msg->message }}</p>
                        </div>
                    </div>
                @endif
            @empty
                <div id="emptyState" class="h-full flex flex-col items-center justify-center text-gray-400 opacity-60">
                    <i class="far fa-paper-plane text-4xl mb-3"></i>
                    <p class="text-sm">Silakan mulai percakapan.</p>
                </div>
            @endforelse
        </div>

        <div class="p-4 bg-white border-t border-gray-100 shrink-0">
            <form id="chatForm" action="{{ route('chat.send', $mentor->slug) }}" method="POST" class="relative flex items-center gap-2">
                @csrf
                <input type="text" name="message" id="inputMessage" class="w-full bg-gray-100 border border-transparent rounded-xl px-4 py-3 text-sm transition-all focus:bg-white" placeholder="Tulis pesan..." autocomplete="off" required>
                <button type="submit" id="btnSubmit" class="w-11 h-11 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl flex items-center justify-center shadow-lg transition-transform active:scale-95 shrink-0"><i class="fas fa-paper-plane"></i></button>
            </form>
        </div>
    </main>

    <script>
        // ============================================================
        //  KONFIGURASI INTEGRASI COLAB (GANTI BAGIAN INI)
        // ============================================================
        
        // Opsi 1: Pakai JSONBin (Otomatis ambil link Colab terbaru)
         

        // ============================================================

        const chatContainer = document.getElementById('chatContainer');
        const chatForm = document.getElementById('chatForm');
        const inputMessage = document.getElementById('inputMessage');
        const emptyState = document.getElementById('emptyState');
        const btnSubmit = document.getElementById('btnSubmit');
        const avatarImg = document.getElementById('avatar-img');
        const avatarVideo = document.getElementById('avatar-video');
        const avatarLoading = document.getElementById('avatar-loading');
        const loadingText = document.getElementById('loading-text');

        function scrollToBottom() { if(chatContainer) chatContainer.scrollTop = chatContainer.scrollHeight; }
        
        function typeWriter(element, text, speed = 30) {
            let i = 0; element.innerHTML = ""; element.classList.add('cursor-blink');
            function type() {
                if (i < text.length) {
                    element.innerHTML += (text.charAt(i) === '\n') ? '<br>' : text.charAt(i);
                    i++; scrollToBottom(); setTimeout(type, speed);
                } else { element.classList.remove('cursor-blink'); }
            }
            type();
        }

        // --- HELPER FUNCTION: Get URL Colab ---
        async function getColabUrl() {
            // Jika sudah ada direct url, pakai itu
            if(DIRECT_COLAB_URL) return DIRECT_COLAB_URL;

            // Jika tidak, ambil dari JSONBin
            try {
                const res = await fetch(`https://api.jsonbin.io/v3/b/${BIN_ID}/latest`, {
                    headers: { 'X-Master-Key': API_KEY }
                });
                const data = await res.json();
                return data.record.url;
            } catch (e) {
                console.error("Gagal ambil URL Colab:", e);
                return null;
            }
        }

        // --- HELPER FUNCTION: Kirim ke Colab untuk Render Video ---
        async function generateLipSyncVideo(audioUrl) {
            try {
                loadingText.innerText = "Menghubungkan ke Colab...";
                
                // 1. Dapatkan URL Server Colab
                const baseUrl = await getColabUrl();
                if(!baseUrl) throw new Error("Server Colab tidak ditemukan/offline.");
                
                loadingText.innerText = "Mengirim data...";

                // 2. Siapkan Gambar (Ambil dari tag img src)
                // Kita harus convert URL gambar ke Blob
                const imageRes = await fetch(avatarImg.src);
                const imageBlob = await imageRes.blob();

                // 3. Siapkan Audio (Ambil dari URL Audio yang dikasih Laravel)
                const audioRes = await fetch(audioUrl);
                const audioBlob = await audioRes.blob();

                // 4. Bungkus dalam FormData
                const formData = new FormData();
                formData.append("image", imageBlob, "face.jpg");
                formData.append("audio", audioBlob, "audio.wav");

                loadingText.innerText = "Merender Video (10-20s)...";

                // 5. Kirim ke API Colab
                const response = await fetch(`${baseUrl}/generate`, {
                    method: "POST",
                    body: formData
                });

                if (!response.ok) throw new Error("Gagal render di Colab");

                // 6. Ambil Video Hasil
                const videoBlob = await response.blob();
                return URL.createObjectURL(videoBlob);

            } catch (error) {
                console.error("Error Video:", error);
                return null; // Return null biar fallback ke audio saja
            }
        }

        if (chatForm) {
            chatForm.addEventListener('submit', async function(e) {
                e.preventDefault();
                const msg = inputMessage.value.trim();
                if (!msg) return;

                if (emptyState) emptyState.remove();
                inputMessage.disabled = true; btnSubmit.disabled = true;

                // User Message
                chatContainer.insertAdjacentHTML('beforeend', `<div class="flex justify-end animate-fade-in-up mb-6"><div class="max-w-[85%] bg-gray-900 text-white px-5 py-3 rounded-2xl rounded-tr-sm shadow-md"><p class="text-sm">${msg}</p></div></div>`);
                inputMessage.value = ''; scrollToBottom();

                // Loading Bubble
                const loadingId = 'loading-' + Date.now();
                chatContainer.insertAdjacentHTML('beforeend', `<div id="${loadingId}" class="flex justify-start gap-3 animate-fade-in-up mb-6"><div class="w-8 h-8 rounded-full bg-indigo-600 flex items-center justify-center text-white text-[10px] font-bold shrink-0 mt-1">AI</div><div class="bg-white border border-gray-200 px-4 py-3 rounded-2xl rounded-tl-sm"><span class="text-xs text-gray-500">Mengetik...</span></div></div>`);
                scrollToBottom();

                try {
                    // 1. KIRIM TEKS KE LARAVEL
                    const res = await fetch(chatForm.action, {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': "{{ csrf_token() }}" },
                        body: JSON.stringify({ message: msg })
                    });
                    const data = await res.json();

                    document.getElementById(loadingId).remove();
                    
                    // Siapkan Bubble Balasan AI (Kosong dulu)
                    const aiId = 'ai-' + Date.now();
                    chatContainer.insertAdjacentHTML('beforeend', `<div class="flex justify-start gap-3 animate-fade-in-up mb-6"><div class="w-8 h-8 rounded-full bg-indigo-600 flex items-center justify-center text-white text-[10px] font-bold shrink-0 mt-1">AI</div><div class="max-w-[85%] bg-white border border-gray-200 text-gray-800 px-5 py-3 rounded-2xl rounded-tl-sm shadow-sm"><p id="${aiId}" class="text-sm leading-relaxed whitespace-pre-line"></p></div></div>`);
                    const aiTextEl = document.getElementById(aiId);

                    // 2. CEK AUDIO DARI LARAVEL
                    if (data.audio_url) {
                        // Tampilkan Loading di atas Avatar
                        avatarLoading.classList.remove('hidden');
                        
                        // --- PROSES INTEGRASI KE COLAB ---
                        const videoUrl = await generateLipSyncVideo(data.audio_url);
                        
                        avatarLoading.classList.add('hidden'); // Sembunyikan loading

                        if (videoUrl) {
                            // JIKA VIDEO SUKSES
                            avatarImg.classList.add('hidden');
                            avatarVideo.classList.remove('hidden');
                            avatarVideo.src = videoUrl;
                            
                            await avatarVideo.play();
                            
                            // Typewriter sync
                            typeWriter(aiTextEl, data.ai_message, 40);

                            // Kembalikan ke gambar saat video selesai
                            avatarVideo.onended = () => {
                                avatarVideo.classList.add('hidden');
                                avatarImg.classList.remove('hidden');
                            };
                        } else {
                            // JIKA VIDEO GAGAL (FALLBACK AUDIO SAJA)
                            console.log("Fallback ke Audio Only");
                            new Audio(data.audio_url).play();
                            typeWriter(aiTextEl, data.ai_message, 30);
                        }

                    } else {
                        // Jika tidak ada audio sama sekali
                        typeWriter(aiTextEl, data.ai_message, 20);
                    }

                } catch (err) {
                    console.error(err);
                    const loadEl = document.getElementById(loadingId);
                    if(loadEl) loadEl.remove();
                    avatarLoading.classList.add('hidden');
                } finally {
                    inputMessage.disabled = false; btnSubmit.disabled = false; inputMessage.focus();
                }
            });
        }
        scrollToBottom();
    </script>
</body>
</html>