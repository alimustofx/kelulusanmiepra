@extends('layouts.app')

@section('content')
<div class="mb-8">
    <div class="flex items-center gap-3 mb-2">
        <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">
            <i data-lucide="shield-check" class="w-5 h-5"></i>
        </div>
        <h2 class="text-2xl font-extrabold text-slate-800 tracking-tight">Keamanan Akun</h2>
    </div>
    <p class="text-slate-500 text-sm mt-1 ml-13">Kelola informasi profil dan perbarui kata sandi administrator Anda di sini.</p>
</div>

<div class="max-w-4xl space-y-6">
    
    <div class="p-6 md:p-8 bg-white border border-slate-200 shadow-sm rounded-3xl relative overflow-hidden">
        <div class="absolute top-0 left-0 w-1 h-full bg-blue-500"></div>
        <div class="max-w-xl">
            @include('profile.partials.update-profile-information-form')
        </div>
    </div>

    <div class="p-6 md:p-8 bg-white border border-slate-200 shadow-sm rounded-3xl relative overflow-hidden">
        <div class="absolute top-0 left-0 w-1 h-full bg-slate-800"></div>
        <div class="max-w-xl">
            @include('profile.partials.update-password-form')
        </div>
    </div>

    <div class="p-6 md:p-8 bg-rose-50/50 border border-rose-100 shadow-sm rounded-3xl relative overflow-hidden">
        <div class="absolute top-0 left-0 w-1 h-full bg-rose-500"></div>
        <div class="max-w-xl">
            @include('profile.partials.delete-user-form')
        </div>
    </div>

</div>
@endsection