<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MutasiKeluar extends Model
{
    use HasFactory;

    protected $table = 'mutasi_keluar';

    protected $fillable = [
        'lembaga_id',
        'siswa_id',
        'sekolah_tujuan',
        'alamat_sekolah_tujuan',
        'tanggal_mutasi',
        'kelas_tujuan',
        'alasan_mutasi',
        'detail_alasan',
        'nomor_surat_mutasi',
        'surat_permohonan',
        'surat_penerimaan',
        'catatan',
        'status_mutasi',
        'tanggal_verifikasi',
        'verified_by',
        'auto_processed',
    ];

    protected $dates = [
        'tanggal_mutasi',
        'tanggal_verifikasi',
        'created_at',
        'updated_at'
    ];

    /**
     * Relationship dengan Lembaga
     */
    public function lembaga()
    {
        return $this->belongsTo(Lembaga::class);
    }

    /**
     * Relationship dengan Siswa
     */
    public function siswa()
    {
        return $this->belongsTo(Siswa::class);
    }

    /**
     * Relationship dengan User yang memverifikasi
     */
    public function verifiedBy()
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    /**
     * Scope untuk mutasi yang sudah diverifikasi
     */
    public function scopeVerified($query)
    {
        return $query->where('status_mutasi', 'approved');
    }

    /**
     * Scope untuk mutasi yang pending
     */
    public function scopePending($query)
    {
        return $query->where('status_mutasi', 'pending');
    }

    /**
     * Get status badge class
     */
    public function getStatusBadgeClass()
    {
        switch ($this->status_mutasi) {
            case 'approved':
                return 'bg-success';
            case 'rejected':
                return 'bg-danger';
            case 'pending':
            default:
                return 'bg-warning';
        }
    }

    /**
     * Get status label
     */
    public function getStatusLabel()
    {
        switch ($this->status_mutasi) {
            case 'approved':
                return 'Disetujui';
            case 'rejected':
                return 'Ditolak';
            case 'pending':
            default:
                return 'Menunggu Verifikasi';
        }
    }
}
