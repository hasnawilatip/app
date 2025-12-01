<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Siswa;
use App\Models\Guru;
use App\Models\Kelas;
use App\Models\PenerimaanSiswaBaru;

class GlobalSearchController extends Controller
{
    public function search(Request $request)
    {
        $query = $request->get('q', '');
        $lembagaId = session('lembaga_id');
        
        if (!$lembagaId || strlen($query) < 2) {
            return response()->json([
                'siswa' => [],
                'guru' => [],
                'kelas' => [],
                'pendaftaran' => []
            ]);
        }
        
        // Search Siswa
        $siswa = Siswa::where('lembaga_id', $lembagaId)
            ->where(function($q) use ($query) {
                $q->where('nama', 'LIKE', "%{$query}%")
                  ->orWhere('nis', 'LIKE', "%{$query}%")
                  ->orWhere('nisn', 'LIKE', "%{$query}%");
            })
            ->where('deleted_at', null) // Exclude soft deleted records
            ->leftJoin('kelas', 'siswa.kelas_id', '=', 'kelas.id')
            ->select('siswa.id', 'siswa.nama', 'siswa.nis', 'siswa.kelas_id', 'siswa.lembaga_id', 'kelas.nama_kelas')
            ->limit(5)
            ->get()
            ->map(function($siswa) {
                return [
                    'id' => $siswa->id,
                    'nama' => $siswa->nama,
                    'nis' => $siswa->nis,
                    'kelas_nama' => $siswa->nama_kelas ?? 'Belum ada kelas',
                    'lembaga_id' => $siswa->lembaga_id
                ];
            });
        
        // Search Guru
        $guru = Guru::where('lembaga_id', $lembagaId)
            ->where(function($q) use ($query) {
                $q->where('nama', 'LIKE', "%{$query}%")
                  ->orWhere('nip', 'LIKE', "%{$query}%")
                  ->orWhere('mata_pelajaran', 'LIKE', "%{$query}%");
            })
            ->select('id', 'nama', 'nip', 'mata_pelajaran', 'lembaga_id')
            ->limit(5)
            ->get()
            ->map(function($guru) {
                return [
                    'id' => $guru->id,
                    'nama' => $guru->nama,
                    'nip' => $guru->nip,
                    'mata_pelajaran' => $guru->mata_pelajaran,
                    'lembaga_id' => $guru->lembaga_id
                ];
            });
        
        // Search Kelas
        $kelas = Kelas::where('lembaga_id', $lembagaId)
            ->where(function($q) use ($query) {
                $q->where('nama_kelas', 'LIKE', "%{$query}%");
            })
            ->with(['jenjang' => function($q) {
                $q->select('id', 'nama_jenjang');
            }])
            ->withCount('siswa as jumlah_siswa')
            ->select('id', 'nama_kelas', 'jenjang_id', 'lembaga_id')
            ->limit(5)
            ->get()
            ->map(function($kelas) {
                return [
                    'id' => $kelas->id,
                    'nama_kelas' => $kelas->nama_kelas,
                    'jenjang_nama' => $kelas->jenjang ? $kelas->jenjang->nama_jenjang : 'Tidak ada jenjang',
                    'jumlah_siswa' => $kelas->jumlah_siswa,
                    'lembaga_id' => $kelas->lembaga_id
                ];
            });
        
        // Search Pendaftaran PPDB
        $pendaftaran = PenerimaanSiswaBaru::where('lembaga_id', $lembagaId)
            ->where(function($q) use ($query) {
                $q->where('nama_lengkap', 'LIKE', "%{$query}%")
                  ->orWhere('nik', 'LIKE', "%{$query}%");
            })
            ->select('id', 'nama_lengkap', 'status', 'lembaga_id')
            ->limit(5)
            ->get()
            ->map(function($pendaftaran) {
                return [
                    'id' => $pendaftaran->id,
                    'nama_lengkap' => $pendaftaran->nama_lengkap,
                    'status' => ucfirst($pendaftaran->status),
                    'lembaga_id' => $pendaftaran->lembaga_id
                ];
            });
        
        return response()->json([
            'siswa' => $siswa,
            'guru' => $guru,
            'kelas' => $kelas,
            'pendaftaran' => $pendaftaran
        ]);
    }
}
