@extends('layouts.app')

@section('content')
<div class="mb-10">
    <h1 class="text-3xl font-bold text-slate-800">Selamat Datang, {{ explode(' ', Auth::user()->name)[0] }}! 👋</h1>
    <p class="text-slate-500 mt-1 font-medium">Kelola data dan waktu pengumuman dalam satu panel.</p>
</div>

<div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-8">
    <div class="bg-white p-8 rounded-3xl shadow-sm border border-slate-200 flex items-center gap-6">
        <div class="w-14 h-14 bg-blue-100 text-blue-600 rounded-2xl flex items-center justify-center">
            <i data-lucide="users" class="w-8 h-8"></i>
        </div>
        <div>
            <p class="text-slate-500 text-[10px] font-black uppercase tracking-widest">Total Siswa</p>
            <h3 class="text-4xl font-black text-slate-800">{{ $stats['total'] }}</h3>
        </div>
    </div>
    
    <div class="bg-white p-8 rounded-3xl shadow-sm border border-slate-200 flex items-center gap-6">
        <div class="w-14 h-14 bg-emerald-100 text-emerald-600 rounded-2xl flex items-center justify-center">
            <i data-lucide="check-circle" class="w-8 h-8"></i>
        </div>
        <div>
            <p class="text-slate-500 text-[10px] font-black uppercase tracking-widest">Lulus</p>
            <h3 class="text-4xl font-black text-emerald-600">{{ $stats['lulus'] }}</h3>
        </div>
    </div>

    <div class="bg-white p-8 rounded-3xl shadow-sm border border-slate-200 flex items-center gap-6">
        <div class="w-14 h-14 bg-rose-100 text-rose-600 rounded-2xl flex items-center justify-center">
            <i data-lucide="x-circle" class="w-8 h-8"></i>
        </div>
        <div>
            <p class="text-slate-500 text-[10px] font-black uppercase tracking-widest">Tidak Lulus</p>
            <h3 class="text-4xl font-black text-rose-600">{{ $stats['tidak_lulus'] }}</h3>
        </div>
    </div>
</div>

<div class="bg-white p-10 rounded-[2.5rem] shadow-sm border border-slate-200/60">
    <div class="flex items-center gap-4 mb-6">
        <div class="w-10 h-10 bg-slate-100 rounded-xl flex items-center justify-center">
            <i data-lucide="timer" class="w-6 h-6 text-slate-600"></i>
        </div>
        <div>
            <h3 class="text-xl font-bold text-slate-800">Waktu Pengumuman</h3>
            <p class="text-sm text-slate-400">Tentukan kapan tombol "Cek Kelulusan" mulai aktif.</p>
        </div>
    </div>
    
    <form action="{{ route('admin.settings.update') }}" method="POST" class="flex flex-col md:flex-row gap-4">
        @csrf
        <div class="flex-1">
            <input type="datetime-local" name="announcement_time" value="{{ $announcementTime }}" 
                class="w-full bg-slate-50 border-slate-200 rounded-2xl py-4 px-6 font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all outline-none">
        </div>
        <button type="submit" class="bg-slate-900 text-white px-10 py-4 rounded-2xl font-black hover:bg-blue-600 transition-all shadow-xl shadow-slate-200 active:scale-95">
            SIMPAN PERUBAHAN
        </button>
    </form>
</div>
@endsection