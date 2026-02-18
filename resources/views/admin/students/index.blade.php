@extends('layouts.app')

@section('content')
<div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-8">
    <div>
        <h2 class="text-3xl font-extrabold text-slate-800 tracking-tight">Manajemen Data Siswa</h2>
        <p class="text-slate-500 text-sm font-medium">Kelola data kelulusan siswa XII SMAN 1 Turen.</p>
    </div>
    <div class="flex gap-3 w-full md:w-auto">
        <button onclick="document.getElementById('modal-add').classList.remove('hidden')" class="flex-1 md:flex-none bg-slate-900 text-white px-6 py-3 rounded-2xl font-bold flex items-center justify-center gap-2 hover:bg-slate-800 transition shadow-lg shadow-slate-200">
            <i data-lucide="plus" class="w-5 h-5"></i> Tambah Manual
        </button>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-8">
    <div class="lg:col-span-2 bg-white p-8 rounded-[2rem] shadow-sm border border-slate-200/60">
        <div class="flex items-center gap-3 mb-6">
            <div class="w-10 h-10 bg-blue-50 text-blue-600 rounded-xl flex items-center justify-center">
                <i data-lucide="file-spreadsheet" class="w-6 h-6"></i>
            </div>
            <h3 class="text-lg font-bold text-slate-800">Import Massal via Excel</h3>
        </div>
        
        <form id="importForm" action="{{ route('admin.students.import') }}" method="POST" enctype="multipart/form-data" class="flex flex-col md:flex-row items-center gap-4">
            @csrf
            <div class="relative flex-1 w-full group">
                <input type="file" name="file" id="file-input" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10" required>
                <div id="file-label" class="border-2 border-dashed border-slate-200 p-4 rounded-2xl text-center bg-slate-50 group-hover:border-blue-400 transition">
                    <span class="text-sm text-slate-500 font-medium">Klik untuk pilih file atau drag & drop (.xlsx)</span>
                </div>
            </div>
            <button type="submit" id="btnUpload" class="w-full md:w-auto bg-blue-600 text-white px-8 py-4 rounded-2xl font-bold hover:bg-blue-700 shadow-xl shadow-blue-100 transition-all flex items-center justify-center gap-2">
                <i data-lucide="upload-cloud" id="iconUpload" class="w-5 h-5"></i>
                <span id="textUpload">Upload</span>
            </button>
        </form>
    </div>

    <div class="bg-white p-8 rounded-[2rem] shadow-sm border border-slate-200/60">
        <h3 class="text-lg font-bold text-slate-800 mb-6 italic">Pencarian Cepat</h3>
        <form action="" method="GET" class="space-y-4">
            <input type="text" name="search" placeholder="Nama / NIS..." value="{{ request('search') }}" class="w-full border-slate-200 rounded-xl focus:ring-blue-500 focus:border-blue-500 font-medium">
            <select name="status" class="w-full border-slate-200 rounded-xl font-medium">
                <option value="">Semua Status</option>
                <option value="LULUS" {{ request('status') == 'LULUS' ? 'selected' : '' }}>Lulus</option>
                <option value="TIDAK LULUS" {{ request('status') == 'TIDAK LULUS' ? 'selected' : '' }}>Tidak Lulus</option>
            </select>
            <button type="submit" class="w-full bg-slate-100 text-slate-700 py-3 rounded-xl font-bold hover:bg-slate-200 transition">Terapkan Filter</button>
        </form>
    </div>
</div>

<div class="bg-white rounded-[2rem] shadow-xl shadow-slate-200/50 border border-slate-200/60 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left">
            <thead class="bg-slate-50/50">
                <tr>
                    <th class="px-8 py-6 text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">Profil Siswa</th>
                    <th class="px-8 py-6 text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">Kelas</th>
                    <th class="px-8 py-6 text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">Status</th>
                    <th class="px-8 py-6 text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 font-medium">
                @forelse($students as $student)
                <tr class="group hover:bg-blue-50/30 transition-all duration-300">
                    <td class="px-8 py-6">
                        <div class="flex items-center gap-4">
                            <div class="w-10 h-10 bg-slate-100 rounded-xl flex items-center justify-center font-bold text-slate-400 group-hover:bg-blue-600 group-hover:text-white transition-all">
                                {{ substr($student->nama, 0, 1) }}
                            </div>
                            <div>
                                <p class="font-bold text-slate-800 tracking-tight">{{ $student->nama }}</p>
                                <p class="text-[11px] text-slate-400 font-bold uppercase tracking-wider">NIS: {{ $student->nis }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-8 py-6 text-sm text-slate-600">{{ $student->kelas }}</td>
                    <td class="px-8 py-6">
                        @if($student->status == 'LULUS')
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-emerald-50 text-emerald-600 text-[10px] font-black rounded-lg ring-1 ring-inset ring-emerald-600/20 uppercase">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-600 animate-pulse"></span>{{ $student->status }}
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-rose-50 text-rose-600 text-[10px] font-black rounded-lg ring-1 ring-inset ring-rose-600/20 uppercase">
                                <span class="w-1.5 h-1.5 rounded-full bg-rose-600"></span>{{ $student->status }}
                            </span>
                        @endif
                    </td>
                    <td class="px-8 py-6 text-center">
                        <form action="{{ route('admin.students.destroy', $student->id) }}" method="POST" class="form-delete inline">
                            @csrf 
                            @method('DELETE')
                            <button type="button" class="btn-delete p-2 text-slate-400 hover:text-rose-600 hover:bg-rose-50 rounded-lg transition">
                                <i data-lucide="trash-2" class="w-5 h-5"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="py-20 text-center text-slate-400 italic">Belum ada data siswa.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="p-8 bg-slate-50/50">
        {{ $students->links() }}
    </div>
</div>

<div id="modal-add" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-[100] flex items-center justify-center hidden p-4">
    <div class="bg-white w-full max-w-2xl rounded-[2.5rem] shadow-2xl overflow-hidden animate-in fade-in zoom-in duration-300">
        <div class="p-8 border-b border-slate-100 flex justify-between items-center">
            <h3 class="text-xl font-bold text-slate-800">Tambah Data Siswa</h3>
            <button onclick="document.getElementById('modal-add').classList.add('hidden')" class="text-slate-400 hover:text-slate-600">
                <i data-lucide="x" class="w-6 h-6"></i>
            </button>
        </div>
        <form action="{{ route('admin.students.store') }}" method="POST" class="p-8 grid grid-cols-1 md:grid-cols-2 gap-6">
            @csrf
            <div>
                <label class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-2">Nama Lengkap</label>
                <input type="text" name="nama" class="w-full border-slate-200 rounded-xl" required>
            </div>
            <div>
                <label class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-2">NIS</label>
                <input type="text" name="nis" class="w-full border-slate-200 rounded-xl" required>
            </div>
            <div>
                <label class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-2">NISN</label>
                <input type="text" name="nisn" class="w-full border-slate-200 rounded-xl" required>
            </div>
            <div>
                <label class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-2">Kelas</label>
                <input type="text" name="kelas" class="w-full border-slate-200 rounded-xl" placeholder="Contoh: XII MIPA 1" required>
            </div>
            <div>
                <label class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-2">Gender</label>
                <select name="gender" class="w-full border-slate-200 rounded-xl font-bold">
                    <option value="L">Laki-laki</option>
                    <option value="P">Perempuan</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-2">Tanggal Lahir</label>
                <input type="date" name="tgl_lahir" class="w-full border-slate-200 rounded-xl" required>
            </div>
            <div>
                <label class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-2">Status</label>
                <select name="status" class="w-full border-slate-200 rounded-xl font-bold">
                    <option value="LULUS" class="text-emerald-600">LULUS</option>
                    <option value="TIDAK LULUS" class="text-rose-600">TIDAK LULUS</option>
                </select>
            </div>
            <div class="md:col-span-2">
                <label class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-2">Link SKL (Google Drive)</label>
                <input type="url" name="link_skl" class="w-full border-slate-200 rounded-xl" placeholder="https://drive.google.com/...">
            </div>
            <div class="md:col-span-2 mt-4">
                <button type="submit" class="w-full bg-blue-600 text-white py-4 rounded-2xl font-bold shadow-xl shadow-blue-100 hover:bg-blue-700 transition-all">
                    Simpan Data Siswa
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    // 1. Script ganti label saat file dipilih
    document.getElementById('file-input').addEventListener('change', function(e) {
        if(e.target.files.length > 0) {
            let fileName = e.target.files[0].name;
            let label = document.getElementById('file-label');
            label.classList.replace('border-slate-200', 'border-blue-400');
            label.classList.replace('bg-slate-50', 'bg-blue-50');
            label.innerHTML = `<span class="text-sm text-blue-600 font-bold italic">Terpilih: ${fileName}</span>`;
        }
    });

    // 2. Script Loading State saat tombol upload diklik
    document.getElementById('importForm').addEventListener('submit', function() {
        const btn = document.getElementById('btnUpload');
        const text = document.getElementById('textUpload');
        const icon = document.getElementById('iconUpload');

        // Nonaktifkan tombol agar tidak klik dua kali
        btn.disabled = true;
        btn.classList.add('opacity-70', 'cursor-not-allowed');
        
        // Ubah teks & sembunyikan ikon
        text.innerText = 'Memproses...';
        icon.classList.add('hidden');
    });
</script>

<script>
    // Menangani klik tombol hapus
    document.querySelectorAll('.btn-delete').forEach(button => {
        button.addEventListener('click', function(e) {
            const form = this.closest('.form-delete');
            
            Swal.fire({
                title: 'Apakah Anda yakin?',
                text: "Data siswa ini akan dihapus permanen dari sistem!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#e11d48', // Warna rose-600
                cancelButtonColor: '#64748b',  // Warna slate-500
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal',
                customClass: {
                    popup: 'rounded-[2rem]',
                    confirmButton: 'rounded-xl font-bold px-6 py-3',
                    cancelButton: 'rounded-xl font-bold px-6 py-3'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    });
</script>
@endsection