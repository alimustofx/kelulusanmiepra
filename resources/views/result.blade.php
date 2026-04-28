<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Hasil Kelulusan | SMAN 1 Turen</title>
    <link rel="icon" type="image/png" href="{{ asset('img/logo.png') }}">
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        /* Warna Dasar Sama dengan Halaman Pencarian */
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            background-color: #030712; 
            color: #f8fafc;
            overflow-x: hidden;
            -webkit-font-smoothing: antialiased;
        }

        /* Latar Belakang Minimalis yang Sama */
        .bg-mesh {
            position: fixed; inset: 0; z-index: -1;
            background: radial-gradient(at 50% 0%, rgba(30, 58, 138, 0.15) 0px, transparent 70%),
                        radial-gradient(at 100% 100%, rgba(15, 23, 42, 0.5) 0px, transparent 50%);
        }

        /* Frost Glass Card (Sesuai dengan kotak login/search) */
        .glass-card {
            background: rgba(255, 255, 255, 0.02);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 1.5rem;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
        }

        /* Loader Animation */
        #loader-screen { transition: opacity 0.5s ease; }
        
        /* Main Screen Container Animation */
        #result-screen { 
            display: none;
            opacity: 0; 
            transform: translateY(15px);
            transition: opacity 0.6s ease-out, transform 0.6s cubic-bezier(0.2, 0.8, 0.2, 1);
        }
        #result-screen.show { opacity: 1; transform: translateY(0); }

        /* --- STAGGERED FADE-IN ANIMATIONS (Elegan & Berurutan) --- */
        @keyframes fadeSlideUp {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-item {
            opacity: 0; /* Mulai dari tidak terlihat */
        }
        .show .animate-item {
            animation: fadeSlideUp 0.6s cubic-bezier(0.2, 0.8, 0.2, 1) forwards;
        }
        
        /* Pengaturan Delay agar muncul berurutan layaknya presentasi pro */
        .delay-1 { animation-delay: 0.1s; } /* Header */
        .delay-2 { animation-delay: 0.25s; } /* Nama Siswa */
        .delay-3 { animation-delay: 0.4s; } /* Kotak Status Lulus/Tidak */
        .delay-4 { animation-delay: 0.55s; } /* Tombol Aksi */

    </style>
</head>

@php
    // ASUMSI DATA DARI CONTROLLER
    $isLulus = strtoupper($student->status ?? 'LULUS') === 'LULUS';
    $hasLink = !empty($student->link_skl);
    
    // Teks & Tema
    $statusTitle = $isLulus ? 'LULUS' : 'TIDAK LULUS';
    $statusDesc = $isLulus 
        ? 'Selamat! Anda telah memenuhi kriteria kelulusan di SMAN 1 Turen.' 
        : 'Mohon maaf, Anda belum memenuhi kriteria kelulusan tahun ini.';
    $todayDate = \Carbon\Carbon::now()->translatedFormat('d F Y');
@endphp

<body class="min-h-screen flex flex-col justify-center items-center relative selection:bg-blue-500/30">
    
    <div class="bg-mesh"></div>

    <div id="loader-screen" class="absolute inset-0 flex flex-col items-center justify-center z-50 bg-[#030712]">
        <div class="w-10 h-10 rounded-full border-[2px] border-slate-800 border-t-slate-200 animate-spin mb-4"></div>
        <p class="text-slate-400 text-xs font-medium tracking-widest uppercase">Memuat Dokumen</p>
    </div>

    <main id="result-screen" class="w-full max-w-xl px-4 py-8 z-10">
        
        <div class="glass-card p-8 md:p-10 relative overflow-hidden">
            
            <div class="animate-item delay-1 flex items-center gap-4 mb-8 pb-6 border-b border-white/[0.05]">
                <img src="{{ asset('img/logo.png') }}" alt="Logo SMAN 1 Turen" class="w-10 h-10 opacity-90">
                <div>
                    <h3 class="text-slate-200 text-sm font-semibold tracking-wide">SMAN 1 TUREN</h3>
                    <p class="text-slate-500 text-[10px] uppercase tracking-[0.15em] font-medium mt-0.5">Pengumuman Kelulusan</p>
                </div>
            </div>

            <div class="animate-item delay-2 mb-8">
                <p class="text-slate-500 text-[10px] uppercase tracking-widest font-semibold mb-2">Nama Peserta Didik</p>
                <h1 class="text-2xl md:text-3xl font-bold text-white tracking-tight mb-6">
                    {{ $student->nama ?? 'Nama Siswa' }}
                </h1>
                
                <div class="grid grid-cols-2 gap-4 p-4 rounded-xl bg-white/[0.02] border border-white/[0.05]">
                    <div>
                        <p class="text-slate-500 text-[9px] uppercase tracking-widest font-semibold mb-1">NIS / NISN</p>
                        <p class="text-slate-200 text-sm font-medium">{{ $student->nis ?? '-' }} / {{ $student->nisn ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-slate-500 text-[9px] uppercase tracking-widest font-semibold mb-1">Kelas</p>
                        <p class="text-slate-200 text-sm font-medium">{{ $student->kelas ?? '-' }}</p>
                    </div>
                </div>
            </div>

            <div class="animate-item delay-3 mb-6 p-6 rounded-2xl bg-white/[0.02] border border-white/[0.08] relative overflow-hidden">
                <div class="absolute left-0 top-0 bottom-0 w-1 {{ $isLulus ? 'bg-emerald-500' : 'bg-rose-500' }}"></div>
                
                <div class="flex items-center gap-2 mb-3">
                    <i data-lucide="{{ $isLulus ? 'check-circle-2' : 'x-circle' }}" 
                       class="w-5 h-5 {{ $isLulus ? 'text-emerald-400' : 'text-rose-400' }}"></i>
                    <p class="text-slate-400 text-[10px] font-bold uppercase tracking-widest">Status Penetapan</p>
                </div>

                <h2 class="text-3xl font-extrabold tracking-tight {{ $isLulus ? 'text-emerald-400' : 'text-slate-200' }} mb-2">
                    {{ $statusTitle }}
                </h2>
                <p class="text-slate-400 text-sm leading-relaxed">{{ $statusDesc }}</p>
                <div class="mt-4 pt-4 border-t border-white/[0.05] flex items-start gap-3">
                    <i data-lucide="info" class="w-4 h-4 text-blue-400 mt-0.5"></i>
                    <p class="text-slate-400 text-[11px] leading-relaxed italic">
                        Surat Keterangan Lulus (SKL) diberikan kepada orang tua pada tanggal <br> <span class="text-slate-200 font-semibold shadow-sm">7 Mei 2026</span>.
                    </p>
                </div>
            </div>

            

            <div class="animate-item delay-3 flex justify-end">
                <p class="text-right text-slate-500 text-[10px] uppercase tracking-widest font-semibold">
                    Ditetapkan <br>
                    <span class="text-slate-300">{{ $todayDate }}</span>
                </p>
            </div>
        </div>

        <div class="animate-item delay-4 mt-6 flex flex-col sm:flex-row gap-3 justify-center">
            
            @if($isLulus)
                @if($hasLink)
                    <a href="{{ $student->link_skl }}" target="_blank" rel="noopener noreferrer" 
                        class="flex items-center justify-center gap-2 px-6 py-3.5 font-bold text-slate-900 bg-white rounded-xl hover:bg-slate-200 hover:-translate-y-0.5 transition-all duration-300 text-xs tracking-widest uppercase w-full sm:w-auto">
                        <i data-lucide="external-link" class="w-4 h-4"></i>
                        Unduh SKL (Drive)
                    </a>
                @else
                    <button disabled 
                        class="flex items-center justify-center gap-2 px-6 py-3.5 font-bold text-slate-500 bg-white/5 border border-white/10 rounded-xl cursor-not-allowed text-xs tracking-widest uppercase w-full sm:w-auto">
                        <i data-lucide="lock" class="w-4 h-4 opacity-50"></i>
                        SKL Belum Tersedia
                    </button>
                @endif
            @endif

            <a href="{{ route('public.search') }}" 
                class="flex items-center justify-center gap-2 px-6 py-3.5 font-bold text-slate-300 bg-transparent border border-white/10 rounded-xl hover:bg-white/5 hover:-translate-y-0.5 transition-all duration-300 text-xs tracking-widest uppercase w-full sm:w-auto">
                <i data-lucide="arrow-left" class="w-4 h-4"></i>
                Kembali
            </a>
        </div>
    </main>

    <script>
        lucide.createIcons();

        document.addEventListener('DOMContentLoaded', () => {
            const loader = document.getElementById('loader-screen');
            const result = document.getElementById('result-screen');

            // Timeout loader dibuat singkat agar tidak membuang waktu
            setTimeout(() => {
                loader.style.opacity = '0';
                setTimeout(() => {
                    loader.style.display = 'none';
                    result.style.display = 'block';
                    
                    // Trigger reflow untuk mengaktifkan animasi staggered
                    void result.offsetWidth; 
                    result.classList.add('show');
                }, 500); 
            }, 800); 
        });
    </script>
</body>
</html>