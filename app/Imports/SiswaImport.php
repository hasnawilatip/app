<?php

namespace App\Imports;

use App\Models\Siswa;
use App\Models\User;
use App\Models\Kelas;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Concerns\SkipsOnError;
use Maatwebsite\Excel\Concerns\SkipsErrors;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class SiswaImport implements ToModel, WithHeadingRow, WithValidation, SkipsOnError
{
    use SkipsErrors;

    protected $lembagaId;
    protected $updateExisting;

    public function __construct($lembagaId, $updateExisting = false)
    {
        $this->lembagaId = $lembagaId;
        $this->updateExisting = $updateExisting;
    }

    /**
     * @param array $row
     * @return \Illuminate\Database\Eloquent\Model|null
     */
    public function model(array $row)
    {
        // Cari kelas berdasarkan nama
        $kelas = null;
        if (isset($row['kelas']) && !empty($row['kelas'])) {
            $kelas = Kelas::where('nama', $row['kelas'])
                ->where('lembaga_id', $this->lembagaId)
                ->first();
        }

        // Parse tanggal lahir
        $tanggalLahir = null;
        if (isset($row['tanggal_lahir']) && !empty($row['tanggal_lahir'])) {
            try {
                $tanggalLahir = Carbon::createFromFormat('d/m/Y', $row['tanggal_lahir']);
            } catch (\Exception $e) {
                try {
                    $tanggalLahir = Carbon::parse($row['tanggal_lahir']);
                } catch (\Exception $e) {
                    $tanggalLahir = null;
                }
            }
        }

        // Cek apakah siswa sudah ada
        $existingSiswa = Siswa::where('nisn', $row['nisn'])
            ->where('lembaga_id', $this->lembagaId)
            ->first();

        if ($existingSiswa && !$this->updateExisting) {
            return null; // Skip jika sudah ada dan tidak update
        }

        // Create atau update user
        $user = null;
        if (isset($row['email']) && !empty($row['email'])) {
            $user = User::where('email', $row['email'])->first();
            
            if (!$user) {
                $user = User::create([
                    'name' => $row['nama_lengkap'],
                    'email' => $row['email'],
                    'password' => Hash::make('password123'), // Default password
                    'email_verified_at' => now(),
                ]);

                // Assign role siswa
                $user->roles()->attach(3); // Assuming role ID 3 is for siswa
            }
        }

        $siswaData = [
            'nama' => $row['nama_lengkap'],
            'nisn' => $row['nisn'],
            'nis' => $row['nis'] ?? null,
            'jenis_kelamin' => $row['jenis_kelamin'],
            'tempat_lahir' => $row['tempat_lahir'] ?? null,
            'tanggal_lahir' => $tanggalLahir,
            'alamat' => $row['alamat'] ?? null,
            'no_hp' => $row['no_hp'] ?? null,
            'kelas_id' => $kelas ? $kelas->id : null,
            'nama_ayah' => $row['nama_ayah'] ?? null,
            'nama_ibu' => $row['nama_ibu'] ?? null,
            'pekerjaan_ayah' => $row['pekerjaan_ayah'] ?? null,
            'pekerjaan_ibu' => $row['pekerjaan_ibu'] ?? null,
            'user_id' => $user ? $user->id : null,
            'lembaga_id' => $this->lembagaId,
            'status' => 1, // Default aktif
        ];

        if ($existingSiswa && $this->updateExisting) {
            $existingSiswa->update($siswaData);
            return $existingSiswa;
        } else {
            return new Siswa($siswaData);
        }
    }

    /**
     * @return array
     */
    public function rules(): array
    {
        return [
            'nama_lengkap' => 'required|string|max:255',
            'nisn' => 'required|string|max:20',
            'jenis_kelamin' => 'required|in:L,P',
            'email' => 'nullable|email|max:255',
        ];
    }

    /**
     * @return array
     */
    public function customValidationMessages()
    {
        return [
            'nama_lengkap.required' => 'Nama lengkap wajib diisi',
            'nisn.required' => 'NISN wajib diisi',
            'jenis_kelamin.required' => 'Jenis kelamin wajib diisi',
            'jenis_kelamin.in' => 'Jenis kelamin harus L atau P',
            'email.email' => 'Format email tidak valid',
        ];
    }
}
