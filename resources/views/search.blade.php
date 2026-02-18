<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cari Data Siswa | Portal Kelulusan</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="icon" type="image/png" href="{{ asset('img/logo.png') }}">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;800&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            background-color: #030712;
            color: #f8fafc;
            overflow-x: hidden;
        }

        /* TEXTURE OVERLAY DIPERTAHANKAN UNTUK HALAMAN SEARCH */
        .texture-overlay {
            position: fixed;
            inset: 0;
            background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 200 200' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.8' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)' opacity='0.08'/%3E%3C/svg%3E");
            pointer-events: none;
            z-index: 99;
        }

        .mesh {
            position: fixed;
            inset: 0;
            background: 
                radial-gradient(at 50% 0%, rgba(30, 64, 175, 0.15) 0px, transparent 60%),
                radial-gradient(at 100% 100%, rgba(30, 58, 138, 0.1) 0px, transparent 50%);
            z-index: -1;
        }

        .glass-panel {
            background: rgba(255, 255, 255, 0.02);
            border: 1px solid rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(20px);
            border-radius: 1.5rem;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
        }

        .input-glow {
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.1);
            transition: all 0.3s ease;
        }
        .input-glow:focus {
            background: rgba(255, 255, 255, 0.05);
            border-color: rgba(59, 130, 246, 0.5);
            box-shadow: 0 0 20px rgba(37, 99, 235, 0.2);
            outline: none;
        }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(30px); filter: blur(10px); }
            to { opacity: 1; transform: translateY(0); filter: blur(0); }
        }
        .reveal { animation: slideUp 1s cubic-bezier(0.16, 1, 0.3, 1) forwards; }
        .delay-1 { animation-delay: 0.15s; opacity: 0; }
        .delay-2 { animation-delay: 0.3s; opacity: 0; }

        .spinner { animation: spin 1s linear infinite; }
        @keyframes spin { 100% { transform: rotate(360deg); } }
    </style>
</head>
<body class="min-h-screen flex flex-col justify-between selection:bg-blue-500/30">
    <div class="texture-overlay"></div>
    <div class="mesh"></div>

    <nav class="w-full p-6 absolute top-0 left-0 z-20 reveal">
        <a href="{{ route('public.welcome') }}" class="inline-flex items-center gap-2 text-xs font-semibold uppercase tracking-widest text-slate-400 hover:text-white transition-colors">
            <i data-lucide="arrow-left" class="w-4 h-4"></i>
            Kembali
        </a>
    </nav>

    <main class="flex-grow flex flex-col items-center justify-center px-4 py-20 z-10 w-full max-w-xl mx-auto relative">
        
        <div class="text-center mb-10 reveal delay-1">
            <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-blue-500/10 border border-blue-500/20 mb-6 relative">
                <div class="absolute inset-0 bg-blue-500/20 blur-xl rounded-full"></div>
                <i data-lucide="file-search" class="w-8 h-8 text-blue-400 relative z-10"></i>
            </div>
            <h1 class="text-3xl md:text-4xl font-bold tracking-tight text-white mb-3">Pencarian Data Siswa</h1>
            <p class="text-slate-400 text-sm md:text-base font-light">Masukkan NIS atau NISN Anda untuk melihat dokumen hasil kelulusan.</p>
        </div>

        @if(session('error'))
        <div class="w-full mb-6 p-4 rounded-xl bg-red-500/10 border border-red-500/20 flex items-start gap-3 reveal delay-1 text-left">
            <i data-lucide="alert-circle" class="w-5 h-5 text-red-400 shrink-0 mt-0.5"></i>
            <div>
                <h3 class="text-red-400 font-semibold text-sm mb-1">Data Tidak Ditemukan</h3>
                <p class="text-red-300/80 text-xs leading-relaxed">{{ session('error') }}</p>
            </div>
        </div>
        @endif

        <div class="w-full glass-panel p-6 md:p-8 reveal delay-2">
            <form id="search-form" action="{{ route('public.check') }}" method="POST" class="flex flex-col gap-6">
                @csrf
                
                <div class="flex flex-col gap-2 relative">
                    <label for="keyword" class="text-[10px] md:text-xs font-semibold tracking-widest uppercase text-slate-400 ml-1">
                        Nomor Identitas (NIS/NISN)
                    </label>
                    <div class="relative">
                        <i data-lucide="search" class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-slate-500"></i>
                        <input type="text" id="keyword" name="keyword" required autocomplete="off"
                            class="w-full input-glow text-white text-lg md:text-xl py-4 pl-12 pr-4 rounded-xl placeholder:text-slate-600 tracking-wider font-medium"
                            placeholder="Contoh: 123456789">
                    </div>
                </div>

                <button type="submit" id="btn-submit" class="group relative w-full flex items-center justify-center gap-3 px-8 py-4 font-bold tracking-widest text-white bg-blue-600 rounded-xl hover:bg-blue-500 transition-all duration-300 overflow-hidden text-xs md:text-sm uppercase mt-2">
                    <span id="btn-text" class="relative z-10 flex items-center gap-2">
                        Cari Data Kelulusan
                        <i data-lucide="arrow-right" class="w-4 h-4"></i>
                    </span>
                    <i id="btn-spinner" data-lucide="loader-2" class="w-5 h-5 spinner hidden relative z-10"></i>
                </button>
            </form>
        </div>

        <div class="mt-8 text-center reveal delay-2 flex flex-col items-center gap-2">
            <i data-lucide="graduation-cap" class="w-5 h-5 text-blue-500/50"></i>
            <p class="text-[10px] text-slate-500 uppercase tracking-widest font-semibold">Pengumuman Resmi SMA Negeri 1 Turen</p>
        </div>
    </main>

    <script>
        lucide.createIcons();

        const form = document.getElementById('search-form');
        const btnSubmit = document.getElementById('btn-submit');
        const btnText = document.getElementById('btn-text');
        const btnSpinner = document.getElementById('btn-spinner');

        form.addEventListener('submit', function() {
            btnSubmit.classList.add('cursor-not-allowed', 'opacity-80');
            btnSubmit.classList.remove('hover:bg-blue-500');
            btnText.classList.add('hidden');
            btnSpinner.classList.remove('hidden');
        });
    </script>
</body>
</html>