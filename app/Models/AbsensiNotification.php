<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * App\Models\AbsensiNotification
 *
 * @property-read \App\Models\AbsensiRecord|null $record
 * @property-read \App\Models\AbsensiSession|null $session
 * @property-read \App\Models\Siswa|null $siswa
 * @method static \Illuminate\Database\Eloquent\Builder|AbsensiNotification byTipe($tipe)
 * @method static \Illuminate\Database\Eloquent\Builder|AbsensiNotification email()
 * @method static \Illuminate\Database\Eloquent\Builder|AbsensiNotification gagal()
 * @method static \Illuminate\Database\Eloquent\Builder|AbsensiNotification hariIni()
 * @method static \Illuminate\Database\Eloquent\Builder|AbsensiNotification newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|AbsensiNotification newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|AbsensiNotification pending()
 * @method static \Illuminate\Database\Eloquent\Builder|AbsensiNotification query()
 * @method static \Illuminate\Database\Eloquent\Builder|AbsensiNotification sms()
 * @method static \Illuminate\Database\Eloquent\Builder|AbsensiNotification terkirim()
 * @method static \Illuminate\Database\Eloquent\Builder|AbsensiNotification whatsApp()
 * @mixin \Eloquent
 */
class AbsensiNotification extends Model
{
    use HasFactory;

    protected $fillable = [
        'absensi_record_id',
        'siswa_id', 
        'type',
        'message',
        'sent_to_parent',
        'sent_to_guru',
        'sent_at',
        'delivery_status'
    ];

    protected $casts = [
        'sent_at' => 'datetime',
        'sent_to_parent' => 'boolean',
        'sent_to_guru' => 'boolean',
        'delivery_status' => 'json'
    ];

    // Relationships
    public function record()
    {
        return $this->belongsTo(AbsensiRecord::class, 'absensi_record_id');
    }

    public function session()
    {
        return $this->hasOneThrough(AbsensiSession::class, AbsensiRecord::class, 'id', 'id', 'absensi_record_id', 'absensi_session_id');
    }

    public function siswa()
    {
        return $this->belongsTo(Siswa::class);
    }

    // Scopes
    public function scopePending($query)
    {
        return $query->where('status_kirim', 'pending');
    }

    public function scopeTerkirim($query)
    {
        return $query->where('status_kirim', 'terkirim');
    }

    public function scopeGagal($query)
    {
        return $query->where('status_kirim', 'gagal');
    }

    public function scopeByTipe($query, $tipe)
    {
        return $query->where('tipe_notifikasi', $tipe);
    }

    public function scopeWhatsApp($query)
    {
        return $query->where('tipe_notifikasi', 'whatsapp');
    }

    public function scopeSms($query)
    {
        return $query->where('tipe_notifikasi', 'sms');
    }

    public function scopeEmail($query)
    {
        return $query->where('tipe_notifikasi', 'email');
    }

    public function scopeHariIni($query)
    {
        return $query->whereDate('created_at', today());
    }

    // Helper methods
    public function isPending()
    {
        return $this->status_kirim === 'pending';
    }

    public function isTerkirim()
    {
        return $this->status_kirim === 'terkirim';
    }

    public function isGagal()
    {
        return $this->status_kirim === 'gagal';
    }

    public function canRetry()
    {
        return $this->isGagal() && $this->retry_count < 3;
    }

    public function markTerkirim()
    {
        $this->update([
            'status_kirim' => 'terkirim',
            'dikirim_pada' => now(),
            'error_message' => null
        ]);
    }

    public function markGagal($errorMessage = null)
    {
        $this->update([
            'status_kirim' => 'gagal',
            'error_message' => $errorMessage,
            'retry_count' => $this->retry_count + 1
        ]);
    }

    public function getTipeLabel()
    {
        return match($this->tipe_notifikasi) {
            'whatsapp' => 'WhatsApp',
            'sms' => 'SMS',
            'email' => 'Email',
            'push' => 'Push Notification',
            default => 'Tidak Diketahui'
        };
    }

    public function getStatusBadgeClass()
    {
        return match($this->status_kirim) {
            'pending' => 'badge-warning',
            'terkirim' => 'badge-success',
            'gagal' => 'badge-danger',
            default => 'badge-light'
        };
    }

    public function getStatusLabel()
    {
        return match($this->status_kirim) {
            'pending' => 'Menunggu',
            'terkirim' => 'Terkirim',
            'gagal' => 'Gagal',
            default => 'Tidak Diketahui'
        };
    }

    // Static methods untuk generate notifikasi
    public static function createHadirNotification($absensiRecord)
    {
        $siswa = $absensiRecord->siswa;
        $session = $absensiRecord->session;
        
        // Ambil data orang tua dari tabel siswa atau tabel terpisah
        $orangTua = $siswa->orang_tua ?? null;
        
        if (!$orangTua || !$orangTua->telepon) {
            return null;
        }

        $pesan = self::generatePesanHadir($siswa, $session, $absensiRecord);
        
        return self::create([
            'session_id' => $session->id,
            'siswa_id' => $siswa->id,
            'tipe_notifikasi' => 'whatsapp', // Default WhatsApp
            'penerima_nama' => $orangTua->nama,
            'penerima_telepon' => $orangTua->telepon,
            'penerima_email' => $orangTua->email,
            'pesan' => $pesan,
            'status_kirim' => 'pending',
            'retry_count' => 0
        ]);
    }

    public static function createTidakHadirNotification($session, $siswa)
    {
        // Ambil data orang tua
        $orangTua = $siswa->orang_tua ?? null;
        
        if (!$orangTua || !$orangTua->telepon) {
            return null;
        }

        $pesan = self::generatePesanTidakHadir($siswa, $session);
        
        return self::create([
            'session_id' => $session->id,
            'siswa_id' => $siswa->id,
            'tipe_notifikasi' => 'whatsapp',
            'penerima_nama' => $orangTua->nama,
            'penerima_telepon' => $orangTua->telepon,
            'penerima_email' => $orangTua->email,
            'pesan' => $pesan,
            'status_kirim' => 'pending',
            'retry_count' => 0
        ]);
    }

    public static function createTerlambatNotification($absensiRecord)
    {
        $siswa = $absensiRecord->siswa;
        $session = $absensiRecord->session;
        
        // Ambil data orang tua
        $orangTua = $siswa->orang_tua ?? null;
        
        if (!$orangTua || !$orangTua->telepon) {
            return null;
        }

        $pesan = self::generatePesanTerlambat($siswa, $session, $absensiRecord);
        
        return self::create([
            'session_id' => $session->id,
            'siswa_id' => $siswa->id,
            'tipe_notifikasi' => 'whatsapp',
            'penerima_nama' => $orangTua->nama,
            'penerima_telepon' => $orangTua->telepon,
            'penerima_email' => $orangTua->email,
            'pesan' => $pesan,
            'status_kirim' => 'pending',
            'retry_count' => 0
        ]);
    }

    // Helper methods untuk generate pesan
    private static function generatePesanHadir($siswa, $session, $absensiRecord)
    {
        $namaSekolah = $session->lembaga->nama ?? 'Sekolah';
        $waktuAbsen = $absensiRecord->created_at->format('H:i');
        
        return "Assalamu'alaikum, Bapak/Ibu orang tua {$siswa->nama_lengkap}.\n\n" .
               "Kami informasikan bahwa putra/putri Anda telah hadir di {$namaSekolah} " .
               "pada pukul {$waktuAbsen} untuk mata pelajaran {$session->mata_pelajaran} " .
               "kelas {$session->kelas->nama_kelas}.\n\n" .
               "Terima kasih atas perhatiannya.\n\n" .
               "Salam,\n{$namaSekolah}";
    }

    private static function generatePesanTidakHadir($siswa, $session)
    {
        $namaSekolah = $session->lembaga->nama ?? 'Sekolah';
        $tanggal = $session->tanggal->format('d/m/Y');
        $jamMulai = $session->jam_mulai;
        
        return "Assalamu'alaikum, Bapak/Ibu orang tua {$siswa->nama_lengkap}.\n\n" .
               "Kami informasikan bahwa putra/putri Anda tidak hadir pada pembelajaran " .
               "{$session->mata_pelajaran} kelas {$session->kelas->nama_kelas} " .
               "tanggal {$tanggal} pukul {$jamMulai}.\n\n" .
               "Mohon konfirmasi terkait ketidakhadiran putra/putri Anda.\n\n" .
               "Terima kasih atas perhatiannya.\n\n" .
               "Salam,\n{$namaSekolah}";
    }

    private static function generatePesanTerlambat($siswa, $session, $absensiRecord)
    {
        $namaSekolah = $session->lembaga->nama ?? 'Sekolah';
        $waktuAbsen = $absensiRecord->created_at->format('H:i');
        $jamMulai = $session->jam_mulai;
        $terlambat = $absensiRecord->getTerlambatDurasi();
        
        return "Assalamu'alaikum, Bapak/Ibu orang tua {$siswa->nama_lengkap}.\n\n" .
               "Kami informasikan bahwa putra/putri Anda terlambat hadir di {$namaSekolah} " .
               "pada pukul {$waktuAbsen} (terlambat {$terlambat} menit dari jadwal {$jamMulai}) " .
               "untuk mata pelajaran {$session->mata_pelajaran} kelas {$session->kelas->nama_kelas}.\n\n" .
               "Mohon perhatiannya agar putra/putri Anda dapat hadir tepat waktu.\n\n" .
               "Terima kasih.\n\n" .
               "Salam,\n{$namaSekolah}";
    }

    // Method untuk statistik notifikasi
    public static function getStatistikHarian($tanggal = null)
    {
        $tanggal = $tanggal ?? today();
        
        $query = self::whereDate('created_at', $tanggal);
        
        return [
            'total' => $query->count(),
            'pending' => $query->where('status_kirim', 'pending')->count(),
            'terkirim' => $query->where('status_kirim', 'terkirim')->count(),
            'gagal' => $query->where('status_kirim', 'gagal')->count(),
            'whatsapp' => $query->where('tipe_notifikasi', 'whatsapp')->count(),
            'sms' => $query->where('tipe_notifikasi', 'sms')->count(),
            'email' => $query->where('tipe_notifikasi', 'email')->count(),
        ];
    }

    public static function getPendingNotifications($limit = 50)
    {
        return self::pending()
                   ->where('retry_count', '<', 3)
                   ->orderBy('created_at')
                   ->limit($limit)
                   ->get();
    }
}
