<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\Setting;

class SearchController extends Controller
{
    /**
     * Menampilkan Halaman Pencarian (search.blade.php)
     */
    public function index()
    {
        // Opsional: Anda bisa tambahkan proteksi di sini agar halaman search 
        // hanya bisa dibuka jika waktu pengumuman sudah lewat.
        
        return view('search'); // Pastikan nama view sesuai (search.blade.php)
    }

    /**
     * Memproses Inputan NIS/NISN dan Menampilkan Hasil (result.blade.php)
     */
    public function check(Request $request)
    {
        // 1. Validasi inputan tidak boleh kosong
        $request->validate([
            'keyword' => 'required'
        ]);

        // 2. Cari data siswa berdasarkan NIS ATAU NISN
        $student = Student::where('nis', $request->keyword)
                          ->orWhere('nisn', $request->keyword)
                          ->first();

        // 3. Logika Pengecekan
        if ($student) {
            // Jika data DITEMUKAN, arahkan ke halaman result yang mewah tadi
            return view('result', compact('student')); 
        } else {
            // Jika data TIDAK DITEMUKAN, kembalikan ke halaman search dengan notifikasi merah
            return back()->with('error', 'Nomor Identitas (NIS/NISN) tidak ditemukan dalam sistem kami. Silakan periksa kembali.');
        }
    }
}