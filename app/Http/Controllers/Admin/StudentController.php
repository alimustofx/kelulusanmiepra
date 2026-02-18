<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\Setting;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\StudentsImport;

class StudentController extends Controller
{
    public function dashboard()
    {
        $stats = [
            'total' => Student::count(),
            'lulus' => Student::where('status', 'LULUS')->count(),
            'tidak_lulus' => Student::where('status', 'TIDAK LULUS')->count(),
        ];

        // OPTIMASI: Gunakan format ISO agar dibaca benar oleh input datetime-local
        $setting = Setting::where('key', 'announcement_time')->first();
        $announcementTime = $setting ? date('Y-m-d\TH:i', strtotime($setting->value)) : '2026-05-05T10:00';

        return view('dashboard', compact('stats', 'announcementTime'));
    }

    public function updateSettings(Request $request)
    {
        // OPTIMASI: Validasi date format agar tidak ada data sampah masuk
        $request->validate([
            'announcement_time' => 'required|date'
        ]);

        Setting::updateOrCreate(
            ['key' => 'announcement_time'],
            ['value' => $request->announcement_time]
        );

        // OPTIMASI: Gunakan redirect ke named route dashboard agar URL lebih bersih
        return redirect()->route('dashboard')->with('success', 'Waktu pengumuman berhasil diperbarui!');
    }

    public function index(Request $request)
    {
        $query = Student::query();

        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                // Tambahkan pencarian berdasarkan NISN juga jika perlu
                $q->where('nama', 'like', '%' . $request->search . '%')
                  ->orWhere('nis', 'like', '%' . $request->search . '%')
                  ->orWhere('nisn', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $students = $query->latest()->paginate(10)->withQueryString();
        return view('admin.students.index', compact('students'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nis' => 'required|unique:students,nis',
            'nisn' => 'required|numeric', // OPTIMASI: Pastikan numerik
            'nama' => 'required|string|max:255',
            'kelas' => 'required',
            'gender' => 'required|in:L,P',
            'tgl_lahir' => 'required|date',
            'status' => 'required|in:LULUS,TIDAK LULUS',
            'link_skl' => 'nullable|url'
        ]);

        Student::create($data);
        return back()->with('success', 'Siswa berhasil ditambahkan secara manual.');
    }

    public function update(Request $request, Student $student)
    {
        // OPTIMASI: Validasi unik NIS perlu mengecualikan ID siswa ini sendiri
        $data = $request->validate([
            'nis' => 'required|unique:students,nis,' . $student->id,
            'nisn' => 'required|numeric',
            'nama' => 'required|string|max:255',
            'kelas' => 'required',
            'status' => 'required|in:LULUS,TIDAK LULUS',
            'link_skl' => 'nullable|url'
        ]);

        $student->update($data);
        return back()->with('success', 'Data siswa berhasil diperbarui.');
    }

    public function destroy(Student $student)
    {
        $student->delete();
        // OPTIMASI: Mengarahkan kembali ke index adalah pilihan yang lebih aman
        return redirect()->route('admin.students.index')
            ->with('success', 'Data siswa berhasil dihapus secara permanen.');
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv|max:2048' // Tambahkan limit ukuran file
        ]);

        try {
            Excel::import(new StudentsImport, $request->file('file'));
            return redirect()->route('admin.students.index')
                ->with('success', 'Data berhasil diproses!');
                
        } catch (\Exception $e) {
            // Memberikan pesan error yang lebih spesifik jika data di excel tidak valid
            return redirect()->route('admin.students.index')
                ->with('error', 'Cek kembali format file Anda. Pesan: ' . $e->getMessage());
        }
    }
}