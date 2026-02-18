<?php

namespace App\Imports;

use App\Models\Student;
use Maatwebsite\Excel\Concerns\OnEachRow;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Row;

class StudentsImport implements OnEachRow, WithHeadingRow
{
    public function onRow(Row $row)
    {
        $data = $row->toArray();

        // Mencari siswa berdasarkan NIS, jika ketemu di-update, jika tidak ada di-buat baru
        Student::updateOrCreate(
            ['nis' => $data['nis']], // Kunci pencarian
            [
                'nisn'      => $data['nisn'],
                'nama'      => $data['nama'],
                'kelas'     => $data['kelas'],
                'gender'    => $data['gender'],
                'tgl_lahir' => is_numeric($data['tanggal_lahir']) 
                                ? \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($data['tanggal_lahir']) 
                                : $data['tanggal_lahir'],
                'status'    => $data['status'],
                'link_skl'  => $data['link_skl'] ?? null,
            ]
        );
    }
}