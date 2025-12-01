<?php

namespace App\Http\Controllers\Lembaga;

use App\Http\Controllers\Controller;
use App\Models\AbsensiNotification;
use App\Traits\HasTableFilters;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AbsensiNotificationController extends Controller
{
    use HasTableFilters;

    public function index(Request $request)
    {
        $user = Auth::user();
        $lembagaId = $user->lembaga_id;

        $query = AbsensiNotification::with(['session.kelas', 'siswa'])
                                   ->whereHas('session', function($q) use ($lembagaId) {
                                       $q->where('lembaga_id', $lembagaId);
                                   });

        // Apply filters
        $this->applyDateFilter($query, $request, 'created_at');
        $this->applySelectFilter($query, $request, 'status_kirim');
        $this->applySelectFilter($query, $request, 'tipe_notifikasi');
        $this->applySearch($query, $request, ['penerima_nama', 'penerima_telepon', 'siswa.nama_lengkap']);
        $this->applySorting($query, $request, 'created_at', 'desc');

        $notifications = $query->paginate(15);

        // Data untuk filter dropdown
        $statusList = [
            'pending' => 'Menunggu',
            'terkirim' => 'Terkirim',
            'gagal' => 'Gagal'
        ];

        $tipeList = [
            'whatsapp' => 'WhatsApp',
            'sms' => 'SMS',
            'email' => 'Email',
            'push' => 'Push Notification'
        ];

        // Statistik notifikasi
        $statistik = [
            'total' => $query->count(),
            'pending' => AbsensiNotification::whereHas('session', function($q) use ($lembagaId) {
                           $q->where('lembaga_id', $lembagaId);
                       })->where('status_kirim', 'pending')->count(),
            'terkirim' => AbsensiNotification::whereHas('session', function($q) use ($lembagaId) {
                            $q->where('lembaga_id', $lembagaId);
                        })->where('status_kirim', 'terkirim')->count(),
            'gagal' => AbsensiNotification::whereHas('session', function($q) use ($lembagaId) {
                         $q->where('lembaga_id', $lembagaId);
                       })->where('status_kirim', 'gagal')->count(),
        ];

        return view('lembaga.absensi.notifications.index', compact(
            'notifications', 'statusList', 'tipeList', 'statistik'
        ));
    }

    public function retry(AbsensiNotification $notification)
    {
        // Check authorization
        if ($notification->session->lembaga_id !== Auth::user()->lembaga_id) {
            abort(403);
        }

        if (!$notification->canRetry()) {
            return response()->json(['error' => 'Notifikasi tidak dapat diulang lagi.'], 400);
        }

        // Reset status to pending for retry
        $notification->update([
            'status_kirim' => 'pending',
            'error_message' => null
        ]);

        // Queue the notification for sending
        $this->queueNotification($notification);

        return response()->json([
            'success' => true,
            'message' => 'Notifikasi berhasil dijadwalkan ulang.'
        ]);
    }

    public function bulkRetry(Request $request)
    {
        $request->validate([
            'notification_ids' => 'required|array',
            'notification_ids.*' => 'exists:absensi_notifications,id'
        ]);

        $user = Auth::user();
        $lembagaId = $user->lembaga_id;

        $notifications = AbsensiNotification::whereIn('id', $request->notification_ids)
                                           ->whereHas('session', function($q) use ($lembagaId) {
                                               $q->where('lembaga_id', $lembagaId);
                                           })
                                           ->where('status_kirim', 'gagal')
                                           ->where('retry_count', '<', 3)
                                           ->get();

        $retried = 0;
        foreach ($notifications as $notification) {
            $notification->update([
                'status_kirim' => 'pending',
                'error_message' => null
            ]);
            
            $this->queueNotification($notification);
            $retried++;
        }

        return response()->json([
            'success' => true,
            'message' => "Berhasil menjadwalkan ulang {$retried} notifikasi."
        ]);
    }

    public function destroy(AbsensiNotification $notification)
    {
        // Check authorization
        if ($notification->session->lembaga_id !== Auth::user()->lembaga_id) {
            abort(403);
        }

        $notification->delete();

        return response()->json([
            'success' => true,
            'message' => 'Notifikasi berhasil dihapus.'
        ]);
    }

    public function bulkDelete(Request $request)
    {
        $request->validate([
            'notification_ids' => 'required|array',
            'notification_ids.*' => 'exists:absensi_notifications,id'
        ]);

        $user = Auth::user();
        $lembagaId = $user->lembaga_id;

        $deleted = AbsensiNotification::whereIn('id', $request->notification_ids)
                                     ->whereHas('session', function($q) use ($lembagaId) {
                                         $q->where('lembaga_id', $lembagaId);
                                     })
                                     ->delete();

        return response()->json([
            'success' => true,
            'message' => "Berhasil menghapus {$deleted} notifikasi."
        ]);
    }

    public function settings()
    {
        $user = Auth::user();
        $lembaga = $user->lembaga;

        // Load notification settings from database or config
        $settings = [
            'whatsapp_enabled' => $lembaga->getSetting('whatsapp_enabled', true),
            'whatsapp_api_url' => $lembaga->getSetting('whatsapp_api_url', ''),
            'whatsapp_api_token' => $lembaga->getSetting('whatsapp_api_token', ''),
            'sms_enabled' => $lembaga->getSetting('sms_enabled', false),
            'sms_api_url' => $lembaga->getSetting('sms_api_url', ''),
            'sms_api_key' => $lembaga->getSetting('sms_api_key', ''),
            'email_enabled' => $lembaga->getSetting('email_enabled', true),
            'auto_notify_hadir' => $lembaga->getSetting('auto_notify_hadir', true),
            'auto_notify_terlambat' => $lembaga->getSetting('auto_notify_terlambat', true),
            'auto_notify_tidak_hadir' => $lembaga->getSetting('auto_notify_tidak_hadir', true),
        ];

        return view('lembaga.absensi.notifications.settings', compact('settings'));
    }

    public function updateSettings(Request $request)
    {
        $request->validate([
            'whatsapp_enabled' => 'boolean',
            'whatsapp_api_url' => 'nullable|url',
            'whatsapp_api_token' => 'nullable|string',
            'sms_enabled' => 'boolean',
            'sms_api_url' => 'nullable|url',
            'sms_api_key' => 'nullable|string',
            'email_enabled' => 'boolean',
            'auto_notify_hadir' => 'boolean',
            'auto_notify_terlambat' => 'boolean',
            'auto_notify_tidak_hadir' => 'boolean',
        ]);

        $user = Auth::user();
        $lembaga = $user->lembaga;

        // Save settings
        foreach ($request->all() as $key => $value) {
            if (in_array($key, [
                'whatsapp_enabled', 'whatsapp_api_url', 'whatsapp_api_token',
                'sms_enabled', 'sms_api_url', 'sms_api_key',
                'email_enabled', 'auto_notify_hadir', 'auto_notify_terlambat', 'auto_notify_tidak_hadir'
            ])) {
                $lembaga->setSetting($key, $value);
            }
        }

        return redirect()->back()->with('success', 'Pengaturan notifikasi berhasil disimpan.');
    }

    public function testNotification(Request $request)
    {
        $request->validate([
            'tipe' => 'required|in:whatsapp,sms,email',
            'nomor_telepon' => 'required_if:tipe,whatsapp,sms',
            'email' => 'required_if:tipe,email|email',
            'pesan' => 'required|string|max:500'
        ]);

        $user = Auth::user();
        $lembaga = $user->lembaga;

        try {
            $result = $this->sendTestNotification(
                $request->tipe,
                $request->nomor_telepon ?? $request->email,
                $request->pesan,
                $lembaga
            );

            if ($result['success']) {
                return response()->json([
                    'success' => true,
                    'message' => 'Notifikasi test berhasil dikirim!'
                ]);
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'Gagal mengirim notifikasi: ' . $result['error']
                ], 400);
            }
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    public function dashboard()
    {
        $user = Auth::user();
        $lembagaId = $user->lembaga_id;

        // Statistik notifikasi hari ini
        $statistikHariIni = AbsensiNotification::getStatistikHarian(today());

        // Statistik minggu ini
        $statistikMingguIni = [];
        for ($i = 6; $i >= 0; $i--) {
            $tanggal = today()->subDays($i);
            $stats = AbsensiNotification::getStatistikHarian($tanggal);
            $statistikMingguIni[] = [
                'tanggal' => $tanggal->format('d/m'),
                'total' => $stats['total'],
                'terkirim' => $stats['terkirim'],
                'gagal' => $stats['gagal']
            ];
        }

        // Notifikasi pending
        $notifikasiPending = AbsensiNotification::whereHas('session', function($q) use ($lembagaId) {
                                                   $q->where('lembaga_id', $lembagaId);
                                               })
                                               ->where('status_kirim', 'pending')
                                               ->orderBy('created_at', 'desc')
                                               ->limit(10)
                                               ->get();

        // Notifikasi gagal yang bisa diulang
        $notifikasiGagal = AbsensiNotification::whereHas('session', function($q) use ($lembagaId) {
                                                 $q->where('lembaga_id', $lembagaId);
                                             })
                                             ->where('status_kirim', 'gagal')
                                             ->where('retry_count', '<', 3)
                                             ->orderBy('created_at', 'desc')
                                             ->limit(10)
                                             ->get();

        return view('lembaga.absensi.notifications.dashboard', compact(
            'statistikHariIni', 'statistikMingguIni', 'notifikasiPending', 'notifikasiGagal'
        ));
    }

    // Private helper methods
    private function queueNotification(AbsensiNotification $notification)
    {
        // Here you would queue the notification for background processing
        // For now, we'll just simulate queuing
        return true;
    }

    private function sendTestNotification($tipe, $target, $pesan, $lembaga)
    {
        // Simulate sending notification
        // In real implementation, integrate with actual WhatsApp, SMS, Email services
        
        switch ($tipe) {
            case 'whatsapp':
                return $this->sendWhatsAppNotification($target, $pesan, $lembaga);
            case 'sms':
                return $this->sendSmsNotification($target, $pesan, $lembaga);
            case 'email':
                return $this->sendEmailNotification($target, $pesan, $lembaga);
            default:
                return ['success' => false, 'error' => 'Tipe notifikasi tidak didukung'];
        }
    }

    private function sendWhatsAppNotification($nomor, $pesan, $lembaga)
    {
        // Simulate WhatsApp API call
        // Replace with actual WhatsApp Business API implementation
        return ['success' => true];
    }

    private function sendSmsNotification($nomor, $pesan, $lembaga)
    {
        // Simulate SMS API call
        // Replace with actual SMS gateway implementation
        return ['success' => true];
    }

    private function sendEmailNotification($email, $pesan, $lembaga)
    {
        // Simulate email sending
        // Replace with actual email implementation using Laravel Mail
        return ['success' => true];
    }

    public function export(Request $request)
    {
        $user = Auth::user();
        $lembagaId = $user->lembaga_id;

        $query = AbsensiNotification::with(['session.kelas', 'siswa'])
                                   ->whereHas('session', function($q) use ($lembagaId) {
                                       $q->where('lembaga_id', $lembagaId);
                                   });

        // Apply same filters as index
        $this->applyDateFilter($query, $request, 'created_at');
        $this->applySelectFilter($query, $request, 'status_kirim');
        $this->applySelectFilter($query, $request, 'tipe_notifikasi');

        $notifications = $query->get();

        return $this->exportToCsv($notifications, 'absensi_notifications_' . date('Y-m-d'), [
            'Tanggal' => fn($item) => $item->created_at->format('d/m/Y H:i'),
            'Siswa' => fn($item) => $item->siswa->nama_lengkap,
            'Kelas' => fn($item) => $item->session->kelas->nama_kelas,
            'Tipe' => fn($item) => $item->getTipeLabel(),
            'Penerima' => fn($item) => $item->penerima_nama,
            'Nomor/Email' => fn($item) => $item->penerima_telepon ?: $item->penerima_email,
            'Status' => fn($item) => $item->getStatusLabel(),
            'Dikirim Pada' => fn($item) => $item->dikirim_pada ? $item->dikirim_pada->format('d/m/Y H:i') : '',
            'Retry Count' => fn($item) => $item->retry_count,
            'Error Message' => fn($item) => $item->error_message,
        ]);
    }
}
