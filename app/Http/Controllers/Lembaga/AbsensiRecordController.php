<?php

namespace App\Http\Controllers\Lembaga;

use App\Http\Controllers\Controller;
use App\Models\AbsensiSession;
use App\Models\AbsensiRecord;
use App\Models\AbsensiNotification;
use App\Models\Siswa;
use App\Models\Lembaga;
use App\Traits\HasTableFilters;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class AbsensiRecordController extends Controller
{
    use HasTableFilters;

    public function index(Request $request, Lembaga $lembaga)
    {
        $query = AbsensiRecord::with(['session.kelas', 'siswa'])
                             ->whereHas('session', function($q) use ($lembaga) {
                                 $q->where('lembaga_id', $lembaga->id);
                             });

        // Apply filters
        $this->applyDateFilter($query, $request, 'created_at');
        $this->applySelectFilter($query, $request, 'status');
        $this->applySelectFilter($query, $request, 'metode_absen');
        $this->applySearch($query, $request, ['siswa.nama_lengkap', 'keterangan']);
        $this->applySorting($query, $request, 'created_at', 'desc');

        // Filter by session if specified
        if ($request->filled('session_id')) {
            $query->where('session_id', $request->session_id);
        }

        // Filter by kelas if specified
        if ($request->filled('kelas_id')) {
            $query->whereHas('session', function($q) use ($request) {
                $q->where('kelas_id', $request->kelas_id);
            });
        }

        $records = $query->paginate(15);

        // Data untuk filter dropdown
        $statusList = [
            'hadir' => 'Hadir',
            'terlambat' => 'Terlambat',
            'sakit' => 'Sakit',
            'izin' => 'Izin',
            'alpha' => 'Alpha'
        ];

        $metodeList = [
            'qr_code' => 'QR Code',
            'manual' => 'Manual',
            'wajah' => 'Pengenalan Wajah',
            'rfid' => 'RFID Card',
            'auto_system' => 'Sistem Otomatis'
        ];

        // Calculate summary for current filtered data
        $summary = [];
        $allRecords = collect(); // Initialize as empty collection
        
        // Get all records with current filters for summary (before pagination)
        $summaryQuery = clone $query;
        $allRecords = $summaryQuery->get();
        
        if ($allRecords->count() > 0) {
            $summary = [
                'hadir' => $allRecords->where('status', 'hadir')->count(),
                'terlambat' => $allRecords->where('status', 'terlambat')->count(),
                'sakit' => $allRecords->where('status', 'sakit')->count(),
                'izin' => $allRecords->where('status', 'izin')->count(),
                'alpha' => $allRecords->where('status', 'alpha')->count(),
            ];
        }

        return view('lembaga.absensi.records.index', compact(
            'records', 'statusList', 'metodeList', 'lembaga', 'summary'
        ));
    }

    public function show(Lembaga $lembaga, AbsensiRecord $record)
    {
        $record->load(['session.kelas', 'siswa']);
        
        return view('lembaga.absensi.records.show', compact('record', 'lembaga'));
    }

    public function edit(Lembaga $lembaga, AbsensiRecord $record)
    {
        $record->load(['session.kelas', 'siswa']);
        
        $statusList = [
            'hadir' => 'Hadir',
            'terlambat' => 'Terlambat',
            'sakit' => 'Sakit',
            'izin' => 'Izin',
            'alpha' => 'Alpha'
        ];
        
        return view('lembaga.absensi.records.edit', compact('record', 'lembaga', 'statusList'));
    }

    public function store(Request $request, Lembaga $lembaga)
    {
        $request->validate([
            'session_id' => 'required|exists:absensi_sessions,id',
            'siswa_id' => 'required|exists:siswa,id',
            'status' => 'required|in:hadir,terlambat,sakit,izin,alpha',
            'keterangan' => 'nullable|string|max:500',
            'foto_absen' => 'nullable|image|max:2048'
        ]);

        $session = AbsensiSession::findOrFail($request->session_id);
        
        // Check authorization
        if ($session->lembaga_id !== Auth::user()->lembaga_id) {
            abort(403);
        }

        // Check if record already exists
        $existingRecord = AbsensiRecord::where('session_id', $request->session_id)
                                     ->where('siswa_id', $request->siswa_id)
                                     ->first();

        if ($existingRecord) {
            return response()->json(['error' => 'Siswa sudah melakukan absensi untuk session ini.'], 400);
        }

        // Handle foto upload
        $fotoPath = null;
        if ($request->hasFile('foto_absen')) {
            $fotoPath = $request->file('foto_absen')->store('absensi', 'public');
        }

        // Determine status (check if late)
        $status = $request->status;
        if ($status === 'hadir') {
            $sessionStart = $session->tanggal->setTimeFromTimeString($session->jam_mulai);
            if (now()->gt($sessionStart->addMinutes(15))) {
                $status = 'terlambat';
            }
        }

        $record = AbsensiRecord::create([
            'absensi_session_id' => $request->session_id,
            'siswa_id' => $request->siswa_id,
            'status' => $status,
            'keterangan' => $request->keterangan
        ]);

        // Create notification
        if (in_array($status, ['hadir', 'terlambat'])) {
            if ($status === 'terlambat') {
                AbsensiNotification::createTerlambatNotification($record);
            } else {
                AbsensiNotification::createHadirNotification($record);
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'Absensi berhasil disimpan.',
            'record' => $record->load(['siswa', 'session'])
        ]);
    }

    public function update(Request $request, Lembaga $lembaga, AbsensiRecord $record)
    {
        // Check authorization
        if ($record->session->lembaga_id !== $lembaga->id) {
            abort(403);
        }

        $request->validate([
            'status' => 'required|in:hadir,terlambat,sakit,izin,alpha',
            'keterangan' => 'nullable|string|max:500',
            'foto_absen' => 'nullable|image|max:2048'
        ]);

        $updateData = [
            'status' => $request->status,
            'keterangan' => $request->keterangan
        ];

        // Handle foto upload
        if ($request->hasFile('foto_absen')) {
            // Delete old photo
            if ($record->foto_absen) {
                Storage::disk('public')->delete($record->foto_absen);
            }
            
            $updateData['foto_absen'] = $request->file('foto_absen')->store('absensi', 'public');
        }

        $record->update($updateData);

        return response()->json([
            'success' => true,
            'message' => 'Record absensi berhasil diperbarui.',
            'record' => $record->fresh(['siswa', 'session'])
        ]);
    }

    public function destroy(Lembaga $lembaga, AbsensiRecord $record)
    {
        // Check authorization
        if ($record->session->lembaga_id !== $lembaga->id) {
            abort(403);
        }

        // Delete photo if exists
        if ($record->foto_absen) {
            Storage::disk('public')->delete($record->foto_absen);
        }

        $record->delete();

        return response()->json([
            'success' => true,
            'message' => 'Record absensi berhasil dihapus.'
        ]);
    }

    public function scanQr(Request $request)
    {
        $request->validate([
            'qr_data' => 'required|string',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'foto' => 'nullable|image|max:2048'
        ]);

        try {
            $qrData = json_decode($request->qr_data, true);
            
            if (!$qrData || !isset($qrData['session_id'], $qrData['code'])) {
                return response()->json(['error' => 'QR Code tidak valid.'], 400);
            }

            $session = AbsensiSession::where('id', $qrData['session_id'])
                                   ->where('qr_code', $qrData['code'])
                                   ->first();

            if (!$session) {
                return response()->json(['error' => 'Session tidak ditemukan atau QR Code tidak valid.'], 404);
            }

            if (!$session->canScan()) {
                return response()->json(['error' => 'Session tidak aktif atau sudah melewati waktu.'], 400);
            }

            // Get siswa from authenticated user or request
            $siswa = null;
            if (Auth::check() && Auth::user()->role === 'siswa') {
                $siswa = Auth::user()->siswa;
            } elseif ($request->filled('siswa_id')) {
                $siswa = Siswa::find($request->siswa_id);
            }

            if (!$siswa) {
                return response()->json(['error' => 'Data siswa tidak ditemukan.'], 400);
            }

            // Check if already scanned
            $existingRecord = AbsensiRecord::where('session_id', $session->id)
                                         ->where('siswa_id', $siswa->id)
                                         ->first();

            if ($existingRecord) {
                return response()->json(['error' => 'Anda sudah melakukan absensi untuk session ini.'], 400);
            }

            // Check if siswa is in the class
            if (!$session->kelas->siswa->contains($siswa->id)) {
                return response()->json(['error' => 'Anda tidak terdaftar di kelas ini.'], 403);
            }

            // Determine status (check if late)
            $status = 'hadir';
            $sessionStart = $session->tanggal->setTimeFromTimeString($session->jam_mulai);
            if (now()->gt($sessionStart->addMinutes(15))) {
                $status = 'terlambat';
            }

            // Handle foto upload
            $fotoPath = null;
            if ($request->hasFile('foto')) {
                $fotoPath = $request->file('foto')->store('absensi', 'public');
            }

            $record = AbsensiRecord::create([
                'absensi_session_id' => $session->id,
                'siswa_id' => $siswa->id,
                'status' => $status,
                'keterangan' => 'Absensi melalui QR Code'
            ]);

            // Create notification
            if ($status === 'terlambat') {
                AbsensiNotification::createTerlambatNotification($record);
            } else {
                AbsensiNotification::createHadirNotification($record);
            }

            return response()->json([
                'success' => true,
                'message' => 'Absensi berhasil! Status: ' . ucfirst($status),
                'siswa' => [
                    'nama' => $siswa->nama_lengkap ?? $siswa->nama,
                    'nis' => $siswa->nis,
                    'kelas' => $session->kelas->nama_kelas
                ],
                'session' => [
                    'kelas' => $session->kelas->nama_kelas,
                    'mata_pelajaran' => $session->mata_pelajaran,
                    'tanggal' => $session->tanggal->format('d/m/Y'),
                    'jam' => $session->jam_mulai . ' - ' . $session->jam_selesai
                ],
                'record' => [
                    'status' => $status,
                    'waktu_absen' => $record->created_at->format('H:i:s'),
                    'keterangan' => $record->keterangan
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json(['error' => 'Terjadi kesalahan: ' . $e->getMessage()], 500);
        }
    }

    public function bulkUpdate(Request $request, Lembaga $lembaga)
    {
        $request->validate([
            'session_id' => 'required|exists:absensi_sessions,id',
            'records' => 'required|array',
            'records.*.siswa_id' => 'required|exists:siswa,id',
            'records.*.status' => 'required|in:hadir,terlambat,sakit,izin,alpha',
            'records.*.keterangan' => 'nullable|string|max:500'
        ]);

        $session = AbsensiSession::findOrFail($request->session_id);
        
        // Check authorization
        if ($session->lembaga_id !== Auth::user()->lembaga_id) {
            abort(403);
        }

        $updated = 0;
        $created = 0;

        foreach ($request->records as $recordData) {
            $existingRecord = AbsensiRecord::where('absensi_session_id', $session->id)
                                         ->where('siswa_id', $recordData['siswa_id'])
                                         ->first();

            if ($existingRecord) {
                $existingRecord->update([
                    'status' => $recordData['status'],
                    'keterangan' => $recordData['keterangan'] ?? null
                ]);
                $updated++;
            } else {
                $newRecord = AbsensiRecord::create([
                    'absensi_session_id' => $session->id,
                    'siswa_id' => $recordData['siswa_id'],
                    'status' => $recordData['status'],
                    'keterangan' => $recordData['keterangan'] ?? null
                ]);

                // Create notification for present students
                if (in_array($recordData['status'], ['hadir', 'terlambat'])) {
                    if ($recordData['status'] === 'terlambat') {
                        AbsensiNotification::createTerlambatNotification($newRecord);
                    } else {
                        AbsensiNotification::createHadirNotification($newRecord);
                    }
                }

                $created++;
            }
        }

        return response()->json([
            'success' => true,
            'message' => "Berhasil membuat {$created} record baru dan memperbarui {$updated} record.",
            'created' => $created,
            'updated' => $updated
        ]);
    }

    public function verify(Lembaga $lembaga, AbsensiRecord $record)
    {
        // Check authorization
        if ($record->session->lembaga_id !== $lembaga->id) {
            abort(403);
        }

        if ($record->isVerified()) {
            return response()->json(['error' => 'Record sudah terverifikasi.'], 400);
        }

        $record->verify();

        return response()->json([
            'success' => true,
            'message' => 'Record berhasil diverifikasi.',
            'verified_at' => $record->verified_at->format('d/m/Y H:i:s'),
            'verified_by' => $record->verifikator->name
        ]);
    }

    public function export(Request $request, Lembaga $lembaga)
    {
        $query = AbsensiRecord::with(['session.kelas', 'siswa'])
                             ->whereHas('session', function($q) use ($lembaga) {
                                 $q->where('lembaga_id', $lembaga->id);
                             });

        // Apply same filters as index
        $this->applyDateFilter($query, $request, 'created_at');
        $this->applySelectFilter($query, $request, 'status');
        $this->applySelectFilter($query, $request, 'metode_absen');

        if ($request->filled('session_id')) {
            $query->where('absensi_session_id', $request->session_id);
        }

        if ($request->filled('kelas_id')) {
            $query->whereHas('session', function($q) use ($request) {
                $q->where('kelas_id', $request->kelas_id);
            });
        }

        $records = $query->get();

        return $this->exportToCsv($records, 'absensi_records_' . date('Y-m-d'), [
            'Tanggal' => fn($item) => $item->session->tanggal->format('d/m/Y'),
            'Kelas' => fn($item) => $item->session->kelas->nama_kelas,
            'Mata Pelajaran' => fn($item) => $item->session->mata_pelajaran,
            'NIS' => fn($item) => $item->siswa->nis,
            'Nama Siswa' => fn($item) => $item->siswa->nama_lengkap,
            'Status' => fn($item) => $item->getStatusLabel(),
            'Waktu Absen' => fn($item) => $item->waktu_absen->format('H:i:s'),
            'Metode' => fn($item) => $item->getMetodeLabel(),
            'Keterangan' => fn($item) => $item->keterangan,
            'Verified' => fn($item) => $item->isVerified() ? 'Ya' : 'Tidak',
        ]);
    }

    public function getSessionRecords(Lembaga $lembaga, AbsensiSession $session)
    {
        // Check authorization
        if ($session->lembaga_id !== $lembaga->id) {
            abort(403);
        }

        $records = $session->records()
                          ->with('siswa')
                          ->orderBy('created_at')
                          ->get();

        return response()->json([
            'session' => [
                'id' => $session->id,
                'kelas' => $session->kelas->nama_kelas,
                'mata_pelajaran' => $session->mata_pelajaran,
                'tanggal' => $session->tanggal->format('d/m/Y'),
                'jam' => $session->jam_mulai . ' - ' . $session->jam_selesai,
                'status' => $session->status
            ],
            'records' => $records->map(function($record) {
                return [
                    'id' => $record->id,
                    'siswa' => [
                        'id' => $record->siswa->id,
                        'nis' => $record->siswa->nis,
                        'nama' => $record->siswa->nama_lengkap
                    ],
                    'status' => $record->status,
                    'status_label' => ucfirst($record->status),
                    'waktu_absen' => $record->created_at->format('H:i:s'),
                    'keterangan' => $record->keterangan
                ];
            }),
            'statistik' => $session->getStatistik()
        ]);
    }
}
