<?php

namespace App\Imports;

use App\Models\Kelas;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class KelasImport implements ToModel, WithHeadingRow
{
    /**
     * @param array $row
     */
    public function model(array $row)
    {
        $namaKelas = $row['nama_kelas'] ?? null;

        // Abaikan baris kosong atau tanpa nama_kelas
        if (empty($namaKelas)) {
            return null;
        }

        return new Kelas([
            'kelas' => $namaKelas,
        ]);
    }
}