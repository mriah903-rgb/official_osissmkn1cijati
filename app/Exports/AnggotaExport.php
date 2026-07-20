<?php

namespace App\Exports;

use App\Models\Anggota; // Pastikan 'A' kapital sesuai nama file model kamu
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class AnggotaExport implements FromCollection, WithHeadings, WithMapping
{
    private $rowNumber = 0;

    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        // Mengambil semua data anggota
        return Anggota::all();
    }

    /**
     * Mengatur data apa saja yang muncul di setiap kolom
     */
    public function map($anggota): array
    {
        $this->rowNumber++;
        return [
            $this->rowNumber,
            $anggota->nama,
            $anggota->kelas,
            $anggota->jabatan,
            $anggota->no_hp,
        ];
    }


    public function headings(): array
    {
        return [
            'No',
            'Nama Anngota',
            'Kelas',
            'Jabatan',
            'No. HP',
        ];
    }
}