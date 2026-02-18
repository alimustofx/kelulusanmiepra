<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SMAN 1 Turen | Portal Kelulusan</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="icon" type="image/png" href="{{ asset('img/logo.png') }}">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;800&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            background-color: #030712;
            color: #f8fafc;
            overflow-x: hidden;
        }

        /* BACKGROUND FOTO ANGKATAN */
        .bg-photo {
            position: fixed;
            inset: 0;
            background-image: url("{{ asset('img/background.png') }}");
            background-size: cover;
            background-position: center;
            background-attachment: fixed; /* Parallax effect halus */
            z-index: -2;
        }

        /* OVERLAY GELAP - Agar teks tetap terbaca sempurna */
        .bg-overlay {
            position: fixed;
            inset: 0;
            /* Gradien dari 60% gelap di atas ke 95% gelap di bawah */
            background: linear-gradient(to bottom, rgba(3, 7, 18, 0.6) 0%, rgba(3, 7, 18, 0.95) 100%);
            backdrop-filter: blur(2px); /* Blur super tipis agar foto sedikit melembut */
            z-index: -1;
        }

        .hero-title {
            font-size: clamp(3rem, 12vw, 8.5rem);
            font-weight: 800;
            line-height: 1.2; 
            letter-spacing: -0.04em;
            padding: 0.1em 0; 
        }

        .glass-card {
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(24px); /* Blur kartu dinaikkan agar kontras dengan foto */
            border-radius: 2.5rem;
            box-shadow: 0 20px 40px -10px rgba(0,0,0,0.5);
        }

        .timer-val {
            font-size: clamp(1.8rem, 5vw, 4rem);
            font-variant-numeric: tabular-nums;
            font-weight: 800;
        }

        .quote-transition { transition: opacity 0.8s ease-in-out; }
        .quote-hidden { opacity: 0; }
        .quote-visible { opacity: 1; }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(40px); filter: blur(10px); }
            to { opacity: 1; transform: translateY(0); filter: blur(0); }
        }

        .reveal { animation: slideUp 1.4s cubic-bezier(0.16, 1, 0.3, 1) forwards; }
        .delay-1 { animation-delay: 0.2s; opacity: 0; }
        .delay-2 { animation-delay: 0.4s; opacity: 0; }
        
        #timer-wrapper { transition: all 0.5s ease-out; }
    </style>
</head>
<body class="min-h-screen flex flex-col justify-between">
    
    <div class="bg-photo"></div>
    <div class="bg-overlay"></div>

    @php
        $announcementTime = \App\Models\Setting::where('key', 'announcement_time')->first()->value ?? '2026-05-05T10:00';
    @endphp

    <main class="flex-grow flex flex-col items-center justify-center px-6 py-16 text-center z-10">
        <header class="reveal">
            <div class="relative inline-block mb-10">
                <div class="absolute inset-0 bg-blue-600/40 blur-3xl rounded-full"></div>
                <img src="{{ asset('img/logo.png') }}" alt="Logo" class="relative w-20 h-20 md:w-24 md:h-24 mx-auto drop-shadow-2xl">
            </div>
            
            <p class="text-blue-400 font-bold tracking-[0.6em] text-[10px] md:text-xs uppercase mb-4">Pengumuman Resmi</p>
            <h1 class="hero-title text-white">
                KELULUSAN <br>
                <span class="text-transparent bg-clip-text bg-gradient-to-b from-white to-white/20">2026</span>
            </h1>
            
            <div class="mt-4 mb-10 md:mb-16 min-h-[60px] flex items-center justify-center">
                <p id="quote-text" class="text-slate-300 max-w-lg mx-auto text-sm md:text-lg font-light leading-relaxed italic quote-transition quote-visible">
                    Memuat sistem...
                </p>
            </div>
        </header>

        <div id="timer-wrapper" class="reveal delay-1 grid grid-cols-4 gap-4 md:gap-8 w-full max-w-3xl mx-auto mb-20">
            <div class="glass-card py-6 md:py-10">
                <span id="days" class="timer-val block text-white">00</span>
                <span class="text-[9px] uppercase tracking-[0.3em] text-slate-400 font-bold mt-2">Hari</span>
            </div>
            <div class="glass-card py-6 md:py-10">
                <span id="hours" class="timer-val block text-white">00</span>
                <span class="text-[9px] uppercase tracking-[0.3em] text-slate-400 font-bold mt-2">Jam</span>
            </div>
            <div class="glass-card py-6 md:py-10">
                <span id="minutes" class="timer-val block text-white">00</span>
                <span class="text-[9px] uppercase tracking-[0.3em] text-slate-400 font-bold mt-2 text-blue-400">Menit</span>
            </div>
            <div class="glass-card py-6 md:py-10 border-blue-500/30 bg-blue-500/10">
                <span id="seconds" class="timer-val block text-blue-400">00</span>
                <span class="text-[9px] uppercase tracking-[0.3em] text-blue-400/60 font-bold mt-2">Detik</span>
            </div>
        </div>

        <div id="button-wrapper" class="reveal delay-2">
            <a id="btn-cek" href="javascript:void(0)" 
                class="group relative inline-flex items-center justify-center px-16 py-6 font-bold tracking-[0.2em] text-white bg-white/10 rounded-full border border-white/20 transition-all duration-700 cursor-not-allowed overflow-hidden backdrop-blur-md">
                <div id="btn-fill" class="absolute inset-0 bg-blue-600 translate-y-full transition-transform duration-700"></div>
                <span id="btn-text" class="relative flex items-center gap-4 text-xs uppercase">
                    Jadwal Belum Tiba
                    <i data-lucide="lock-keyhole" class="w-4 h-4 opacity-50"></i>
                </span>
            </a>
        </div>
    </main>

    <footer class="reveal delay-2 w-full px-12 py-12 flex flex-col md:flex-row justify-between items-center gap-8 border-t border-white/10 mt-auto z-10">
        <p class="text-[10px] text-slate-400 font-bold uppercase tracking-[0.4em]">
            &copy; 2026 SMA NEGERI 1 TUREN
        </p>
        <div class="flex gap-10">
            <a href="https://www.instagram.com/sman1turen" class="text-slate-400 hover:text-white transition-all"><i data-lucide="instagram" class="w-4 h-4"></i></a>
            <a href="https://www.facebook.com/people/sman1turen/100067795156435" class="text-slate-400 hover:text-white transition-all"><i data-lucide="facebook" class="w-4 h-4"></i></a>
            <a href="https://www.smanegeri1turen.sch.id" class="text-slate-400 hover:text-white transition-all"><i data-lucide="globe" class="w-4 h-4"></i></a>
        </div>
    </footer>

    <script>
        lucide.createIcons();

        const quotes = [
            '"Selamat datang di portal resmi. Gunakan nomor identitas Anda untuk melihat hasil kelulusan."',
            '"Pendidikan adalah senjata paling ampuh yang bisa kamu gunakan untuk mengubah dunia." - Nelson Mandela',
            '"Masa depan adalah milik mereka yang percaya pada keindahan mimpi-mimpi mereka." - Eleanor Roosevelt',
            '"Perjalanan ribuan mil selalu dimulai dengan satu langkah pertama." - Lao Tzu',
            '"Sukses bukanlah akhir, kegagalan bukanlah hal yang fatal. Keberanian untuk melanjutkanlah yang terpenting."'
        ];

        const quoteElement = document.getElementById("quote-text");
        let currentQuoteIndex = 0;

        function changeQuote() {
            quoteElement.classList.remove('quote-visible');
            quoteElement.classList.add('quote-hidden');
            setTimeout(() => {
                currentQuoteIndex = (currentQuoteIndex + 1) % quotes.length;
                quoteElement.innerText = quotes[currentQuoteIndex];
                quoteElement.classList.remove('quote-hidden');
                quoteElement.classList.add('quote-visible');
            }, 800);
        }

        quoteElement.innerText = quotes[0];
        setInterval(changeQuote, 6000);

        const targetDate = new Date("{{ $announcementTime }}").getTime();
        const btnCek = document.getElementById("btn-cek");
        const btnText = document.getElementById("btn-text");
        const btnFill = document.getElementById("btn-fill");
        const timerWrapper = document.getElementById("timer-wrapper");

        function update() {
            const now = new Date().getTime();
            const diff = targetDate - now;

            if (diff > 0) {
                document.getElementById("days").innerText = Math.floor(diff / 864e5).toString().padStart(2, '0');
                document.getElementById("hours").innerText = Math.floor((diff % 864e5) / 36e5).toString().padStart(2, '0');
                document.getElementById("minutes").innerText = Math.floor((diff % 36e5) / 6e4).toString().padStart(2, '0');
                document.getElementById("seconds").innerText = Math.floor((diff % 6e4) / 1e3).toString().padStart(2, '0');
            } else {
                if (timerWrapper) {
                    timerWrapper.style.opacity = '0';
                    setTimeout(() => { timerWrapper.style.display = 'none'; }, 500);
                }
                
                btnCek.href = "{{ route('public.search') }}";
                btnCek.classList.remove('cursor-not-allowed', 'bg-white/10');
                btnCek.classList.add('border-blue-500/50', 'shadow-[0_0_40px_rgba(37,99,235,0.4)]', 'hover:scale-105');
                btnFill.classList.remove('translate-y-full'); 
                
                btnText.innerHTML = `Lihat Hasil Kelulusan <i data-lucide="chevron-right" class="w-4 h-4 ml-2"></i>`;
                lucide.createIcons();
                clearInterval(int);
            }
        }
        
        const int = setInterval(update, 1000);
        update();
    </script>
</body>
</html>