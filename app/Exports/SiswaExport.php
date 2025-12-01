<?php

namespace App\Exports;

use App\Models\Siswa;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class SiswaExport implements FromCollection, WithHeadings, WithMapping, WithStyles, ShouldAutoSize
{
    protected $lembagaId;

    public function __construct($lembagaId)
    {
        $this->lembagaId = $lembagaId;
    }

    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        return Siswa::where('lembaga_id', $this->lembagaId)
            ->with(['kelas', 'user'])
            ->get();
    }

    /**
     * @return array
     */
    public function headings(): array
    {
        return [
            'Nama Lengkap',
            'NISN',
            'NIS',
            'Jenis Kelamin',
            'Tempat Lahir',
            'Tanggal Lahir',
            'Alamat',
            'No HP',
            'Email',
            'Kelas',
            'Nama Ayah',
            'Nama Ibu',
            'Pekerjaan Ayah',
            'Pekerjaan Ibu',
            'Status'
        ];
    }

    /**
     * @param mixed $siswa
     * @return array
     */
    public function map($siswa): array
    {
        return [
            $siswa->nama,
            $siswa->nisn,
            $siswa->nis,
            $siswa->jenis_kelamin,
            $siswa->tempat_lahir,
            $siswa->tanggal_lahir ? $siswa->tanggal_lahir->format('d/m/Y') : '',
            $siswa->alamat,
            $siswa->no_hp,
            $siswa->user ? $siswa->user->email : '',
            $siswa->kelasRelation ? $siswa->kelasRelation->nama : '',
            $siswa->nama_ayah,
            $siswa->nama_ibu,
            $siswa->pekerjaan_ayah,
            $siswa->pekerjaan_ibu,
            $siswa->status ? 'Aktif' : 'Tidak Aktif'
        ];
    }

    /**
     * @param Worksheet $sheet
     * @return array
     */
    public function styles(Worksheet $sheet)
    {
        return [
            // Style the first row as bold text.
            1 => ['font' => ['bold' => true]],
        ];
    }
}
