<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Panel | SMAN 1 Turen</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; overflow-x: hidden; }
        .wrapper { display: flex; min-height: 100vh; }
        /* Sidebar responsive logic */
        .sidebar-container { 
            width: 18rem; 
            flex-shrink: 0; 
            transition: all 0.3s ease-in-out;
        }
        .main-container { flex-grow: 1; display: flex; flex-direction: column; min-width: 0; }
        
        @media (max-width: 768px) {
            .sidebar-container {
                position: fixed;
                left: 0;
                top: 0;
                bottom: 0;
                z-index: 100;
                transform: translateX(-100%);
            }
            .sidebar-container.active {
                transform: translateX(0);
            }
        }
    </style>
</head>
<body class="bg-[#F8FAFC]">

    <div class="md:hidden bg-slate-900 text-white p-4 flex justify-between items-center sticky top-0 z-[60]">
        <div class="flex items-center gap-3">
            <img src="{{ asset('img/logo.png') }}" alt="Logo" class="w-8 h-8 object-contain">
            <span class="font-bold tracking-tight uppercase text-xs">SMAN 1 TUREN</span>
        </div>
        <button id="mobile-menu-button" class="p-2 bg-slate-800 rounded-xl text-white">
            <i data-lucide="menu" class="w-6 h-6"></i>
        </button>
    </div>

    <div id="sidebar-overlay" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-[90] hidden transition-opacity duration-300"></div>

    <div class="wrapper">
        <aside id="sidebar" class="sidebar-container bg-slate-900 text-white flex flex-col h-screen sticky top-0">
            <div class="p-8 flex justify-between items-center">
                <div class="flex items-center gap-3">
                    <div class="flex items-center gap-3">
                        <img src="{{ asset('img/logo.png') }}" alt="Logo SMAN 1 Turen" class="w-12 h-12 object-contain drop-shadow-md">
                        <div>
                            <h1 class="text-lg font-extrabold tracking-tight">SMAN 1 TUREN</h1>
                            <p class="text-[10px] text-blue-400 font-bold tracking-[0.2em]">ADMIN PANEL</p>
                        </div>
                    </div>
                </div>
                <button id="close-sidebar" class="md:hidden text-slate-400 hover:text-white">
                    <i data-lucide="x" class="w-6 h-6"></i>
                </button>
            </div>
            
            <nav class="flex-1 px-4 space-y-2 mt-4">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-4 py-3.5 rounded-2xl transition-all {{ request()->routeIs('dashboard') ? 'bg-blue-600 text-white shadow-lg shadow-blue-600/30' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                    <i data-lucide="layout-dashboard" class="w-5 h-5"></i>
                    <span class="font-bold">Dashboard</span>
                </a>
                <a href="{{ route('admin.students.index') }}" class="flex items-center gap-3 px-4 py-3.5 rounded-2xl transition-all {{ request()->routeIs('admin.students.*') ? 'bg-blue-600 text-white shadow-lg shadow-blue-600/30' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                    <i data-lucide="users" class="w-5 h-5"></i>
                    <span class="font-bold">Data Siswa</span>
                </a>
                <a href="{{ route('profile.edit') }}" class="flex items-center gap-3 px-4 py-3 text-slate-400 hover:text-white hover:bg-white/5 rounded-xl transition-all duration-300 group">
                    <i data-lucide="key-round" class="w-5 h-5 group-hover:scale-110 transition-transform duration-300"></i>
                    <span class="text-sm font-medium tracking-wide">Profil & Sandi</span>
                </a>
            </nav>

            <div class="p-6 bg-slate-800/40 m-4 rounded-2xl border border-slate-700/50">
                <p class="text-[10px] text-slate-500 font-bold uppercase tracking-wider">Developer</p>
                <p class="text-sm font-bold text-white italic">Ali Mustofa</p>
            </div>
        </aside>

        <div class="main-container">
            <header class="bg-white/80 backdrop-blur-md border-b border-slate-200 px-8 py-4 flex justify-between items-center sticky top-0 z-40">
                <div>
                    <h2 class="text-slate-400 text-[10px] font-black uppercase tracking-[0.2em]" id="current-date"></h2>
                    <h3 class="text-xl font-bold text-slate-800" id="current-time">00:00</h3>
                </div>

                <div class="flex items-center gap-4">
                    <div class="text-right hidden sm:block">
                        <p class="text-sm font-black text-slate-800 leading-none mb-1">{{ Auth::user()->name }}</p>
                        <span class="text-[10px] bg-emerald-100 text-emerald-600 px-2 py-0.5 rounded font-black uppercase tracking-widest">Online</span>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="w-10 h-10 flex items-center justify-center bg-rose-50 text-rose-500 rounded-xl hover:bg-rose-500 hover:text-white transition-all shadow-sm">
                            <i data-lucide="log-out" class="w-5 h-5"></i>
                        </button>
                    </form>
                </div>
            </header>

            <main class="p-4 md:p-8">
                @yield('content')
            </main>

            <footer class="bg-white border-t border-slate-200 p-8 mt-auto">
                <div class="flex flex-col md:flex-row justify-between items-center gap-6">
                    <div class="text-center md:text-left">
                        <h4 class="font-bold text-slate-800">SMA Negeri 1 Turen</h4>
                        <p class="text-xs text-slate-500 mt-1 font-medium tracking-widest text-[10px]">Personality, Integrity, Teamwork, Excellence, Respect</p>
                    </div>
                    <div class="flex gap-3">
                        <a href="https://www.instagram.com/sman1turen" class="w-9 h-9 rounded-xl bg-slate-50 flex items-center justify-center text-slate-400 hover:bg-blue-600 hover:text-white transition-all border border-slate-100"><i data-lucide="instagram" class="w-4 h-4"></i></a>
                        <a href="https://www.smanegeri1turen.sch.id" class="w-9 h-9 rounded-xl bg-slate-50 flex items-center justify-center text-slate-400 hover:bg-blue-600 hover:text-white transition-all border border-slate-100"><i data-lucide="globe" class="w-4 h-4"></i></a>
                    </div>
                </div>
                <div class="mt-8 pt-8 border-t border-slate-100 text-center">
                    <p class="text-[10px] text-slate-400 font-black uppercase tracking-[0.3em]">
                        &copy; 2026 SMAN 1 TUREN. All rights reserved.
                    </p>
                </div>
            </footer>
        </div>
    </div>

    <script>
        // Inisialisasi Lucide Icons
        lucide.createIcons();

        // Update Waktu & Tanggal
        function updateTime() {
            const now = new Date();
            const dateOptions = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
            document.getElementById('current-date').innerText = now.toLocaleDateString('id-ID', dateOptions);
            document.getElementById('current-time').innerText = now.toLocaleTimeString('id-ID');
        }
        setInterval(updateTime, 1000);
        updateTime();

        // Sidebar Mobile Logic
        const btnMenu = document.getElementById('mobile-menu-button');
        const btnClose = document.getElementById('close-sidebar');
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('sidebar-overlay');

        function toggleSidebar() {
            sidebar.classList.toggle('active');
            overlay.classList.toggle('hidden');
        }

        btnMenu.addEventListener('click', toggleSidebar);
        if(btnClose) btnClose.addEventListener('click', toggleSidebar);
        overlay.addEventListener('click', toggleSidebar);
    </script>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    @if(session('success'))
    <script>
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: "{{ session('success') }}",
            timer: 3000,
            showConfirmButton: false,
            customClass: { popup: 'rounded-[2rem]' }
        });
    </script>
    @endif

    @if(session('error'))
    <script>
        Swal.fire({
            icon: 'error',
            title: 'Waduh!',
            text: "{{ session('error') }}",
            confirmButtonColor: '#e11d48',
            customClass: { popup: 'rounded-[2rem]' }
        });
    </script>
    @endif
</body>
</html>