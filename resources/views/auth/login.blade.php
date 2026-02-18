<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Administrator | SMAN 1 Turen</title>
    <link rel="icon" type="image/png" href="{{ asset('img/logo.png') }}">
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            background-color: #030712; 
            color: #f8fafc;
            -webkit-font-smoothing: antialiased;
        }

        /* Latar Belakang Minimalis Konsisten */
        .bg-mesh {
            position: fixed; inset: 0; z-index: -1;
            background: radial-gradient(at 50% 0%, rgba(30, 58, 138, 0.15) 0px, transparent 70%),
                        radial-gradient(at 100% 100%, rgba(15, 23, 42, 0.5) 0px, transparent 50%);
        }

        /* Premium Glass Card */
        .glass-card {
            background: rgba(255, 255, 255, 0.02);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 1.5rem;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
            animation: fadeSlideUp 0.6s cubic-bezier(0.2, 0.8, 0.2, 1) forwards;
        }

        /* Custom Input Styling */
        .input-premium {
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.1);
            color: white;
            transition: all 0.3s ease;
        }
        .input-premium:focus {
            background: rgba(255, 255, 255, 0.05);
            border-color: rgba(255, 255, 255, 0.3);
            outline: none;
            box-shadow: 0 0 0 4px rgba(255, 255, 255, 0.05);
        }

        @keyframes fadeSlideUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4 selection:bg-blue-500/30">
    
    <div class="bg-mesh"></div>

    <div class="w-full max-w-md">
        <div class="glass-card p-8 md:p-10">
            
            <div class="flex flex-col items-center text-center mb-8">
                <img src="{{ asset('img/logo.png') }}" alt="Logo SMAN 1 Turen" class="w-14 h-14 mb-4 opacity-90 drop-shadow-lg">
                <h1 class="text-2xl font-bold text-white tracking-tight mb-1">Administrator</h1>
                <p class="text-slate-500 text-xs font-medium tracking-[0.15em] uppercase">Secure Access Portal</p>
            </div>

            @if ($errors->any())
                <div class="mb-6 p-4 rounded-xl bg-rose-500/10 border border-rose-500/20 flex items-start gap-3">
                    <i data-lucide="alert-circle" class="w-5 h-5 text-rose-400 shrink-0 mt-0.5"></i>
                    <div class="text-sm text-rose-400/90 leading-relaxed">
                        @foreach ($errors->all() as $error)
                            {{ $error }}
                        @endforeach
                    </div>
                </div>
            @endif

            <form action="{{ route('login') }}" method="POST" class="space-y-5">
                @csrf
                
                <div>
                    <label for="email" class="block text-slate-400 text-[10px] uppercase tracking-widest font-semibold mb-2 ml-1">Alamat Email</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <i data-lucide="mail" class="w-4 h-4 text-slate-500"></i>
                        </div>
                        <input type="email" name="email" id="email" value="{{ old('email') }}" required autofocus placeholder="admin@sman1turen.sch.id" 
                            class="input-premium w-full pl-11 pr-4 py-3.5 rounded-xl text-sm placeholder:text-slate-600">
                    </div>
                </div>

                <div>
                    <label for="password" class="block text-slate-400 text-[10px] uppercase tracking-widest font-semibold mb-2 ml-1">Kata Sandi</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <i data-lucide="lock" class="w-4 h-4 text-slate-500"></i>
                        </div>
                        <input type="password" name="password" id="password" required placeholder="••••••••" 
                            class="input-premium w-full pl-11 pr-4 py-3.5 rounded-xl text-sm placeholder:text-slate-600">
                    </div>
                </div>

                <div class="pt-2">
                    <button type="submit" class="w-full flex items-center justify-center gap-2 px-6 py-3.5 font-bold text-slate-900 bg-white rounded-xl hover:bg-slate-200 hover:-translate-y-0.5 transition-all duration-300 text-xs tracking-widest uppercase shadow-[0_0_20px_rgba(255,255,255,0.1)]">
                        <i data-lucide="log-in" class="w-4 h-4"></i>
                        Masuk Sistem
                    </button>
                </div>
            </form>

            <div class="mt-8 pt-6 border-t border-white/[0.05] text-center">
                <a href="{{ route('public.search') }}" class="inline-flex items-center gap-2 text-slate-500 hover:text-slate-300 transition-colors text-xs font-medium">
                    <i data-lucide="arrow-left" class="w-3 h-3"></i>
                    Kembali ke Halaman Depan
                </a>
            </div>

        </div>
    </div>

    <script>
        lucide.createIcons();
    </script>
</body>
</html>