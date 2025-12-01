<?php

// @formatter:off
// phpcs:ignoreFile
/**
 * A helper file for your Eloquent Models
 * Copy the phpDocs from this file to the correct Model,
 * And remove them from this file, to prevent double declarations.
 *
 * @author Barry vd. Heuvel <barryvdh@gmail.com>
 */


namespace App\Models{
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
	class AbsensiNotification extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\AbsensiRecord
 *
 * @property int $id
 * @property int $absensi_session_id
 * @property int $siswa_id
 * @property string $status
 * @property string|null $keterangan
 * @property \Illuminate\Support\Carbon|null $jam_masuk
 * @property \Illuminate\Support\Carbon|null $jam_keluar
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\AbsensiNotification> $notifications
 * @property-read int|null $notifications_count
 * @property-read \App\Models\AbsensiSession|null $session
 * @property-read \App\Models\Siswa|null $siswa
 * @method static \Illuminate\Database\Eloquent\Builder|AbsensiRecord alpha()
 * @method static \Illuminate\Database\Eloquent\Builder|AbsensiRecord bulanIni()
 * @method static \Illuminate\Database\Eloquent\Builder|AbsensiRecord byMetode($metode)
 * @method static \Illuminate\Database\Eloquent\Builder|AbsensiRecord hadir()
 * @method static \Illuminate\Database\Eloquent\Builder|AbsensiRecord hariIni()
 * @method static \Illuminate\Database\Eloquent\Builder|AbsensiRecord izin()
 * @method static \Illuminate\Database\Eloquent\Builder|AbsensiRecord newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|AbsensiRecord newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|AbsensiRecord query()
 * @method static \Illuminate\Database\Eloquent\Builder|AbsensiRecord sakit()
 * @method static \Illuminate\Database\Eloquent\Builder|AbsensiRecord terlambat()
 * @method static \Illuminate\Database\Eloquent\Builder|AbsensiRecord whereAbsensiSessionId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AbsensiRecord whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AbsensiRecord whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AbsensiRecord whereJamKeluar($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AbsensiRecord whereJamMasuk($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AbsensiRecord whereKeterangan($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AbsensiRecord whereSiswaId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AbsensiRecord whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AbsensiRecord whereUpdatedAt($value)
 * @mixin \Eloquent
 */
	class AbsensiRecord extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\AbsensiSession
 *
 * @property int $id
 * @property int $lembaga_id
 * @property int $kelas_id
 * @property \Illuminate\Support\Carbon $tanggal
 * @property \Illuminate\Support\Carbon $jam_mulai
 * @property \Illuminate\Support\Carbon|null $jam_selesai
 * @property string|null $status
 * @property string|null $qr_code
 * @property int $guru_id
 * @property string|null $mata_pelajaran
 * @property string|null $catatan
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\User $guru
 * @property-read \App\Models\Kelas $kelas
 * @property-read \App\Models\Lembaga $lembaga
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\AbsensiNotification> $notifications
 * @property-read int|null $notifications_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\AbsensiRecord> $records
 * @property-read int|null $records_count
 * @method static \Illuminate\Database\Eloquent\Builder|AbsensiSession aktif()
 * @method static \Illuminate\Database\Eloquent\Builder|AbsensiSession byLembaga($lembagaId)
 * @method static \Illuminate\Database\Eloquent\Builder|AbsensiSession hariIni()
 * @method static \Illuminate\Database\Eloquent\Builder|AbsensiSession newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|AbsensiSession newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|AbsensiSession query()
 * @method static \Illuminate\Database\Eloquent\Builder|AbsensiSession whereCatatan($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AbsensiSession whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AbsensiSession whereGuruId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AbsensiSession whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AbsensiSession whereJamMulai($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AbsensiSession whereJamSelesai($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AbsensiSession whereKelasId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AbsensiSession whereLembagaId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AbsensiSession whereMataPelajaran($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AbsensiSession whereQrCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AbsensiSession whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AbsensiSession whereTanggal($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AbsensiSession whereUpdatedAt($value)
 * @mixin \Eloquent
 */
	class AbsensiSession extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\AnalyticsEvent
 *
 * @property-read Model|\Eloquent $entity
 * @property-read \App\Models\User|null $user
 * @method static \Illuminate\Database\Eloquent\Builder|AnalyticsEvent byEntity($entityType, $entityId = null)
 * @method static \Illuminate\Database\Eloquent\Builder|AnalyticsEvent byUser($userId)
 * @method static \Illuminate\Database\Eloquent\Builder|AnalyticsEvent category($category)
 * @method static \Illuminate\Database\Eloquent\Builder|AnalyticsEvent dateRange($startDate, $endDate)
 * @method static \Illuminate\Database\Eloquent\Builder|AnalyticsEvent eventName($name)
 * @method static \Illuminate\Database\Eloquent\Builder|AnalyticsEvent failed()
 * @method static \Illuminate\Database\Eloquent\Builder|AnalyticsEvent newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|AnalyticsEvent newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|AnalyticsEvent query()
 * @method static \Illuminate\Database\Eloquent\Builder|AnalyticsEvent recent($minutes = 60)
 * @method static \Illuminate\Database\Eloquent\Builder|AnalyticsEvent successful()
 * @mixin \Eloquent
 */
	class AnalyticsEvent extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\AttendanceNotification
 *
 * @property-read \App\Models\QrAttendanceRecord|null $attendanceRecord
 * @property-read mixed $channel_label
 * @property-read mixed $status_color
 * @property-read mixed $status_label
 * @property-read mixed $type_label
 * @property-read \App\Models\User|null $recipient
 * @method static \Illuminate\Database\Eloquent\Builder|AttendanceNotification byChannel($channel)
 * @method static \Illuminate\Database\Eloquent\Builder|AttendanceNotification byType($type)
 * @method static \Illuminate\Database\Eloquent\Builder|AttendanceNotification failed()
 * @method static \Illuminate\Database\Eloquent\Builder|AttendanceNotification newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|AttendanceNotification newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|AttendanceNotification pending()
 * @method static \Illuminate\Database\Eloquent\Builder|AttendanceNotification query()
 * @method static \Illuminate\Database\Eloquent\Builder|AttendanceNotification sent()
 * @method static \Illuminate\Database\Eloquent\Builder|AttendanceNotification today()
 * @mixin \Eloquent
 */
	class AttendanceNotification extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\AttendanceReport
 *
 * @property-read \App\Models\User|null $generator
 * @property-read mixed $date_range
 * @property-read mixed $file_url
 * @property-read mixed $report_type_label
 * @property-read mixed $user_type_label
 * @property-read \App\Models\Lembaga|null $lembaga
 * @method static \Illuminate\Database\Eloquent\Builder|AttendanceReport byLembaga($lembagaId)
 * @method static \Illuminate\Database\Eloquent\Builder|AttendanceReport byType($reportType)
 * @method static \Illuminate\Database\Eloquent\Builder|AttendanceReport byUserType($userType)
 * @method static \Illuminate\Database\Eloquent\Builder|AttendanceReport newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|AttendanceReport newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|AttendanceReport query()
 * @method static \Illuminate\Database\Eloquent\Builder|AttendanceReport recent($days = 30)
 * @mixin \Eloquent
 */
	class AttendanceReport extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\Berita
 *
 * @property-read \App\Models\User|null $author
 * @property-read mixed $excerpt
 * @property-read mixed $formatted_published_at
 * @property-read mixed $reading_time
 * @property-read \App\Models\Lembaga|null $lembaga
 * @method static \Illuminate\Database\Eloquent\Builder|Berita byKategori($kategori)
 * @method static \Illuminate\Database\Eloquent\Builder|Berita byLembaga($lembagaId)
 * @method static \Illuminate\Database\Eloquent\Builder|Berita newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Berita newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Berita published()
 * @method static \Illuminate\Database\Eloquent\Builder|Berita query()
 * @method static \Illuminate\Database\Eloquent\Builder|Berita yayasan()
 * @mixin \Eloquent
 */
	class Berita extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\BeritaLembaga
 *
 * @property-read \App\Models\User|null $author
 * @property-read \App\Models\Lembaga|null $lembaga
 * @method static \Illuminate\Database\Eloquent\Builder|BeritaLembaga newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|BeritaLembaga newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|BeritaLembaga published()
 * @method static \Illuminate\Database\Eloquent\Builder|BeritaLembaga query()
 * @mixin \Eloquent
 */
	class BeritaLembaga extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\Biaya
 *
 * @property-read mixed $nama_biayafull
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Tagihan> $tagihan
 * @property-read int|null $tagihan_count
 * @property-read \App\Models\User|null $user
 * @method static \Database\Factories\BiayaFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder|Biaya newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Biaya newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Biaya query()
 * @mixin \Eloquent
 */
	class Biaya extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\BukuInduk
 *
 * @property int $id
 * @property int $siswa_id
 * @property int $lembaga_id
 * @property string $nomor_induk
 * @property \Illuminate\Support\Carbon $tanggal_masuk
 * @property string|null $asal_sekolah
 * @property string|null $kelas_awal
 * @property string|null $tahun_ajaran_masuk
 * @property string|null $nama_ayah
 * @property string|null $nama_ibu
 * @property string|null $pekerjaan_ayah
 * @property string|null $pekerjaan_ibu
 * @property string|null $alamat_orangtua
 * @property string|null $phone_orangtua
 * @property string|null $wali_murid
 * @property string|null $hubungan_wali
 * @property string|null $phone_wali
 * @property string|null $catatan_khusus
 * @property string $status_siswa
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read mixed $status_badge
 * @property-read \App\Models\Siswa $siswa
 * @property-read \App\Models\User|null $verifiedBy
 * @method static \Illuminate\Database\Eloquent\Builder|BukuInduk newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|BukuInduk newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|BukuInduk pending()
 * @method static \Illuminate\Database\Eloquent\Builder|BukuInduk query()
 * @method static \Illuminate\Database\Eloquent\Builder|BukuInduk rejected()
 * @method static \Illuminate\Database\Eloquent\Builder|BukuInduk verified()
 * @method static \Illuminate\Database\Eloquent\Builder|BukuInduk whereAlamatOrangtua($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BukuInduk whereAsalSekolah($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BukuInduk whereCatatanKhusus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BukuInduk whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BukuInduk whereHubunganWali($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BukuInduk whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BukuInduk whereKelasAwal($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BukuInduk whereLembagaId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BukuInduk whereNamaAyah($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BukuInduk whereNamaIbu($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BukuInduk whereNomorInduk($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BukuInduk wherePekerjaanAyah($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BukuInduk wherePekerjaanIbu($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BukuInduk wherePhoneOrangtua($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BukuInduk wherePhoneWali($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BukuInduk whereSiswaId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BukuInduk whereStatusSiswa($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BukuInduk whereTahunAjaranMasuk($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BukuInduk whereTanggalMasuk($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BukuInduk whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BukuInduk whereWaliMurid($value)
 * @mixin \Eloquent
 * @property-read mixed $no_induk
 */
	class BukuInduk extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\Configuration
 *
 * @property int $id
 * @property int|null $lembaga_id
 * @property string $key
 * @property string|null $value
 * @property string $type
 * @property string|null $description
 * @property int $is_system
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read mixed $actual_value
 * @method static \Illuminate\Database\Eloquent\Builder|Configuration category($category)
 * @method static \Illuminate\Database\Eloquent\Builder|Configuration forEntity($entityType, $entityId = null)
 * @method static \Illuminate\Database\Eloquent\Builder|Configuration global()
 * @method static \Illuminate\Database\Eloquent\Builder|Configuration newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Configuration newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Configuration public()
 * @method static \Illuminate\Database\Eloquent\Builder|Configuration query()
 * @method static \Illuminate\Database\Eloquent\Builder|Configuration whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Configuration whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Configuration whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Configuration whereIsSystem($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Configuration whereKey($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Configuration whereLembagaId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Configuration whereType($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Configuration whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Configuration whereValue($value)
 * @mixin \Eloquent
 */
	class Configuration extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\DashboardWidget
 *
 * @property-read \App\Models\User|null $user
 * @method static \Illuminate\Database\Eloquent\Builder|DashboardWidget active()
 * @method static \Illuminate\Database\Eloquent\Builder|DashboardWidget byRole($role)
 * @method static \Illuminate\Database\Eloquent\Builder|DashboardWidget byUser($userId)
 * @method static \Illuminate\Database\Eloquent\Builder|DashboardWidget dashboardType($type)
 * @method static \Illuminate\Database\Eloquent\Builder|DashboardWidget newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|DashboardWidget newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|DashboardWidget query()
 * @mixin \Eloquent
 */
	class DashboardWidget extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\ErrorLog
 *
 * @property int $id
 * @property int|null $user_id
 * @property int|null $lembaga_id
 * @property string $level
 * @property string $message
 * @property array|null $context
 * @property string|null $file
 * @property int|null $line
 * @property string|null $trace
 * @property string|null $url
 * @property string|null $method
 * @property string|null $ip
 * @property string|null $user_agent
 * @property bool $is_resolved
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read string $summary
 * @property-read \App\Models\Lembaga|null $lembaga
 * @property-read \App\Models\User|null $user
 * @method static \Illuminate\Database\Eloquent\Builder|ErrorLog critical()
 * @method static \Illuminate\Database\Eloquent\Builder|ErrorLog newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|ErrorLog newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|ErrorLog query()
 * @method static \Illuminate\Database\Eloquent\Builder|ErrorLog recent($days = 7)
 * @method static \Illuminate\Database\Eloquent\Builder|ErrorLog whereContext($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ErrorLog whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ErrorLog whereFile($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ErrorLog whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ErrorLog whereIp($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ErrorLog whereIsResolved($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ErrorLog whereLembagaId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ErrorLog whereLevel($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ErrorLog whereLine($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ErrorLog whereMessage($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ErrorLog whereMethod($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ErrorLog whereTrace($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ErrorLog whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ErrorLog whereUrl($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ErrorLog whereUserAgent($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ErrorLog whereUserId($value)
 * @mixin \Eloquent
 */
	class ErrorLog extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\GateAttendanceRecord
 *
 * @property int $id
 * @property int $session_id
 * @property int $user_id
 * @property string $user_type
 * @property int|null $user_reference_id
 * @property string $scan_type
 * @property \Illuminate\Support\Carbon $scan_time
 * @property string $status
 * @property string $lokasi_gate
 * @property string|null $device_info
 * @property string|null $ip_address
 * @property string|null $foto_scan
 * @property bool $is_valid
 * @property string|null $keterangan
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read mixed $formatted_scan_date
 * @property-read mixed $formatted_scan_time
 * @property-read mixed $scan_type_label
 * @property-read mixed $status_color
 * @property-read mixed $status_label
 * @property-read mixed $user_type_label
 * @property-read \App\Models\Guru|null $guru
 * @property-read \App\Models\GateAttendanceSession $session
 * @property-read \App\Models\Siswa|null $siswa
 * @property-read \App\Models\Staf|null $staf
 * @property-read \App\Models\User $user
 * @method static \Illuminate\Database\Eloquent\Builder|GateAttendanceRecord byDateRange($startDate, $endDate)
 * @method static \Illuminate\Database\Eloquent\Builder|GateAttendanceRecord byScanType($scanType)
 * @method static \Illuminate\Database\Eloquent\Builder|GateAttendanceRecord byStatus($status)
 * @method static \Illuminate\Database\Eloquent\Builder|GateAttendanceRecord byUserType($userType)
 * @method static \Illuminate\Database\Eloquent\Builder|GateAttendanceRecord newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|GateAttendanceRecord newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|GateAttendanceRecord query()
 * @method static \Illuminate\Database\Eloquent\Builder|GateAttendanceRecord today()
 * @method static \Illuminate\Database\Eloquent\Builder|GateAttendanceRecord valid()
 * @method static \Illuminate\Database\Eloquent\Builder|GateAttendanceRecord whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|GateAttendanceRecord whereDeviceInfo($value)
 * @method static \Illuminate\Database\Eloquent\Builder|GateAttendanceRecord whereFotoScan($value)
 * @method static \Illuminate\Database\Eloquent\Builder|GateAttendanceRecord whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|GateAttendanceRecord whereIpAddress($value)
 * @method static \Illuminate\Database\Eloquent\Builder|GateAttendanceRecord whereIsValid($value)
 * @method static \Illuminate\Database\Eloquent\Builder|GateAttendanceRecord whereKeterangan($value)
 * @method static \Illuminate\Database\Eloquent\Builder|GateAttendanceRecord whereLokasiGate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|GateAttendanceRecord whereScanTime($value)
 * @method static \Illuminate\Database\Eloquent\Builder|GateAttendanceRecord whereScanType($value)
 * @method static \Illuminate\Database\Eloquent\Builder|GateAttendanceRecord whereSessionId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|GateAttendanceRecord whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|GateAttendanceRecord whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|GateAttendanceRecord whereUserId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|GateAttendanceRecord whereUserReferenceId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|GateAttendanceRecord whereUserType($value)
 * @mixin \Eloquent
 */
	class GateAttendanceRecord extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\GateAttendanceSession
 *
 * @property int $id
 * @property int $lembaga_id
 * @property \Illuminate\Support\Carbon $session_date
 * @property string $session_type
 * @property \Illuminate\Support\Carbon $jam_mulai
 * @property \Illuminate\Support\Carbon $jam_selesai
 * @property \Illuminate\Support\Carbon|null $batas_terlambat
 * @property string $qr_code
 * @property string $status
 * @property string $lokasi_gate
 * @property int $created_by
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\GateAttendanceRecord> $attendanceRecords
 * @property-read int|null $attendance_records_count
 * @property-read \App\Models\User $creator
 * @property-read mixed $is_active
 * @property-read mixed $session_type_name
 * @property-read mixed $status_color
 * @property-read \App\Models\Lembaga $lembaga
 * @method static \Illuminate\Database\Eloquent\Builder|GateAttendanceSession active()
 * @method static \Illuminate\Database\Eloquent\Builder|GateAttendanceSession byLembaga($lembagaId)
 * @method static \Illuminate\Database\Eloquent\Builder|GateAttendanceSession byType($type)
 * @method static \Illuminate\Database\Eloquent\Builder|GateAttendanceSession newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|GateAttendanceSession newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|GateAttendanceSession query()
 * @method static \Illuminate\Database\Eloquent\Builder|GateAttendanceSession today()
 * @method static \Illuminate\Database\Eloquent\Builder|GateAttendanceSession whereBatasTerlambat($value)
 * @method static \Illuminate\Database\Eloquent\Builder|GateAttendanceSession whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|GateAttendanceSession whereCreatedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder|GateAttendanceSession whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|GateAttendanceSession whereJamMulai($value)
 * @method static \Illuminate\Database\Eloquent\Builder|GateAttendanceSession whereJamSelesai($value)
 * @method static \Illuminate\Database\Eloquent\Builder|GateAttendanceSession whereLembagaId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|GateAttendanceSession whereLokasiGate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|GateAttendanceSession whereQrCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder|GateAttendanceSession whereSessionDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|GateAttendanceSession whereSessionType($value)
 * @method static \Illuminate\Database\Eloquent\Builder|GateAttendanceSession whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|GateAttendanceSession whereUpdatedAt($value)
 * @mixin \Eloquent
 */
	class GateAttendanceSession extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\Guru
 *
 * @property int $id
 * @property string|null $nip
 * @property int $user_id
 * @property int $lembaga_id
 * @property string $nama
 * @property string $jenis_kelamin
 * @property string $tempat_lahir
 * @property string $tanggal_lahir
 * @property string $alamat
 * @property string $phone
 * @property string|null $email
 * @property string|null $foto
 * @property string|null $pendidikan_terakhir
 * @property string|null $tanggal_masuk
 * @property string $status_kepegawaian
 * @property bool $status
 * @property int|null $mata_pelajaran_id
 * @property string|null $nuptk
 * @property string|null $jabatan
 * @property \Illuminate\Support\Carbon|null $tanggal_mulai_tugas
 * @property string|null $keterangan
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read mixed $full_name
 * @property-read mixed $status_color
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Kelas> $kelasWali
 * @property-read int|null $kelas_wali_count
 * @property-read \App\Models\Lembaga $lembaga
 * @property-read \App\Models\MataPelajaran|null $mataPelajaran
 * @property-read \App\Models\User $user
 * @method static \Illuminate\Database\Eloquent\Builder|Guru active()
 * @method static \Illuminate\Database\Eloquent\Builder|Guru byLembaga($lembagaId)
 * @method static \Illuminate\Database\Eloquent\Builder|Guru byStatus($status)
 * @method static \Illuminate\Database\Eloquent\Builder|Guru newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Guru newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Guru query()
 * @method static \Illuminate\Database\Eloquent\Builder|Guru whereAlamat($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Guru whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Guru whereEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Guru whereFoto($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Guru whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Guru whereJabatan($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Guru whereJenisKelamin($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Guru whereKeterangan($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Guru whereLembagaId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Guru whereMataPelajaranId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Guru whereNama($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Guru whereNip($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Guru whereNuptk($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Guru wherePendidikanTerakhir($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Guru wherePhone($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Guru whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Guru whereStatusKepegawaian($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Guru whereTanggalLahir($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Guru whereTanggalMasuk($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Guru whereTanggalMulaiTugas($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Guru whereTempatLahir($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Guru whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Guru whereUserId($value)
 * @mixin \Eloquent
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\JadwalPelajaran> $jadwalPelajarans
 * @property-read int|null $jadwal_pelajarans_count
 */
	class Guru extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\Jadwal
 *
 * @property-read mixed $hari_indonesia
 * @property-read mixed $waktu
 * @property-read \App\Models\Guru|null $guru
 * @property-read \App\Models\Kelas|null $kelas
 * @property-read \App\Models\Lembaga|null $lembaga
 * @property-read \App\Models\MataPelajaran|null $mataPelajaran
 * @property-read \App\Models\Ruangan|null $ruangan
 * @method static \Illuminate\Database\Eloquent\Builder|Jadwal aktif()
 * @method static \Illuminate\Database\Eloquent\Builder|Jadwal newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Jadwal newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Jadwal query()
 * @method static \Illuminate\Database\Eloquent\Builder|Jadwal semester($semester)
 * @method static \Illuminate\Database\Eloquent\Builder|Jadwal tahunAjaran($tahun)
 * @mixin \Eloquent
 */
	class Jadwal extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\JadwalPelajaran
 *
 * @property int $id
 * @property int $lembaga_id
 * @property int $kelas_id
 * @property int $mata_pelajaran_id
 * @property int $guru_id
 * @property string $hari
 * @property \Illuminate\Support\Carbon $jam_mulai
 * @property \Illuminate\Support\Carbon $jam_selesai
 * @property string|null $ruang_kelas
 * @property bool $status
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Guru $guru
 * @property-read \App\Models\Kelas $kelas
 * @property-read \App\Models\Lembaga $lembaga
 * @property-read \App\Models\MataPelajaran $mataPelajaran
 * @method static \Illuminate\Database\Eloquent\Builder|JadwalPelajaran active()
 * @method static \Illuminate\Database\Eloquent\Builder|JadwalPelajaran byHari($hari)
 * @method static \Illuminate\Database\Eloquent\Builder|JadwalPelajaran byKelas($kelasId)
 * @method static \Illuminate\Database\Eloquent\Builder|JadwalPelajaran byLembaga($lembagaId)
 * @method static \Illuminate\Database\Eloquent\Builder|JadwalPelajaran newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|JadwalPelajaran newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|JadwalPelajaran query()
 * @method static \Illuminate\Database\Eloquent\Builder|JadwalPelajaran whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|JadwalPelajaran whereGuruId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|JadwalPelajaran whereHari($value)
 * @method static \Illuminate\Database\Eloquent\Builder|JadwalPelajaran whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|JadwalPelajaran whereJamMulai($value)
 * @method static \Illuminate\Database\Eloquent\Builder|JadwalPelajaran whereJamSelesai($value)
 * @method static \Illuminate\Database\Eloquent\Builder|JadwalPelajaran whereKelasId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|JadwalPelajaran whereLembagaId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|JadwalPelajaran whereMataPelajaranId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|JadwalPelajaran whereRuangKelas($value)
 * @method static \Illuminate\Database\Eloquent\Builder|JadwalPelajaran whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|JadwalPelajaran whereUpdatedAt($value)
 * @mixin \Eloquent
 */
	class JadwalPelajaran extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\JenisBiaya
 *
 * @property int $id
 * @property int $lembaga_id
 * @property string $nama
 * @property string $kode
 * @property string|null $deskripsi
 * @property string|null $keterangan
 * @property string $nominal
 * @property string $periode
 * @property string $wajib
 * @property int $status
 * @property string|null $created_by
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read mixed $formatted_nominal
 * @property-read \App\Models\Lembaga $lembaga
 * @method static \Illuminate\Database\Eloquent\Builder|JenisBiaya newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|JenisBiaya newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|JenisBiaya query()
 * @method static \Illuminate\Database\Eloquent\Builder|JenisBiaya whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|JenisBiaya whereCreatedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder|JenisBiaya whereDeskripsi($value)
 * @method static \Illuminate\Database\Eloquent\Builder|JenisBiaya whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|JenisBiaya whereKeterangan($value)
 * @method static \Illuminate\Database\Eloquent\Builder|JenisBiaya whereKode($value)
 * @method static \Illuminate\Database\Eloquent\Builder|JenisBiaya whereLembagaId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|JenisBiaya whereNama($value)
 * @method static \Illuminate\Database\Eloquent\Builder|JenisBiaya whereNominal($value)
 * @method static \Illuminate\Database\Eloquent\Builder|JenisBiaya wherePeriode($value)
 * @method static \Illuminate\Database\Eloquent\Builder|JenisBiaya whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|JenisBiaya whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|JenisBiaya whereWajib($value)
 * @mixin \Eloquent
 */
	class JenisBiaya extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\Jenjang
 *
 * @property int $id
 * @property string $kode
 * @property string $nama
 * @property string|null $deskripsi
 * @property int $lama_studi
 * @property int $status
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read array $tingkat_kelas
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\KurikulumStruktur> $kurikulumStruktur
 * @property-read int|null $kurikulum_struktur_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Lembaga> $lembaga
 * @property-read int|null $lembaga_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\MataPelajaran> $mataPelajaran
 * @property-read int|null $mata_pelajaran_count
 * @method static \Illuminate\Database\Eloquent\Builder|Jenjang active()
 * @method static \Illuminate\Database\Eloquent\Builder|Jenjang newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Jenjang newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Jenjang query()
 * @method static \Illuminate\Database\Eloquent\Builder|Jenjang whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Jenjang whereDeskripsi($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Jenjang whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Jenjang whereKode($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Jenjang whereLamaStudi($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Jenjang whereNama($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Jenjang whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Jenjang whereUpdatedAt($value)
 * @mixin \Eloquent
 */
	class Jenjang extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\Jurusan
 *
 * @property int $id
 * @property string $kode_jurusan
 * @property string $nama_jurusan
 * @property string|null $deskripsi
 * @property string|null $kompetensi_keahlian
 * @property int $kapasitas_maksimal
 * @property bool $status
 * @property int $lembaga_id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read mixed $nama_lengkap
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Kelas> $kelas
 * @property-read int|null $kelas_count
 * @property-read \App\Models\Lembaga $lembaga
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\MataPelajaran> $mataPelajaran
 * @property-read int|null $mata_pelajaran_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Siswa> $siswa
 * @property-read int|null $siswa_count
 * @method static \Illuminate\Database\Eloquent\Builder|Jurusan aktif()
 * @method static \Illuminate\Database\Eloquent\Builder|Jurusan lembaga($lembagaId)
 * @method static \Illuminate\Database\Eloquent\Builder|Jurusan newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Jurusan newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Jurusan query()
 * @method static \Illuminate\Database\Eloquent\Builder|Jurusan whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Jurusan whereDeskripsi($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Jurusan whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Jurusan whereKapasitasMaksimal($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Jurusan whereKodeJurusan($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Jurusan whereKompetensiKeahlian($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Jurusan whereLembagaId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Jurusan whereNamaJurusan($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Jurusan whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Jurusan whereUpdatedAt($value)
 * @mixin \Eloquent
 */
	class Jurusan extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\Kelas
 *
 * @property int $id
 * @property int $lembaga_id
 * @property string|null $nama
 * @property string $nama_kelas
 * @property int $tingkat
 * @property string|null $jurusan
 * @property int|null $tahun_ajaran_id
 * @property int|null $wali_kelas_id
 * @property int $kapasitas
 * @property bool $status
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read mixed $full_name
 * @property-read mixed $jumlah_siswa
 * @property-read \App\Models\User|null $guruWali
 * @property-read \App\Models\Lembaga $lembaga
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Siswa> $siswa
 * @property-read int|null $siswa_count
 * @property-read \App\Models\TahunAjaran|null $tahunAjaran
 * @method static \Illuminate\Database\Eloquent\Builder|Kelas active()
 * @method static \Illuminate\Database\Eloquent\Builder|Kelas byLembaga($lembagaId)
 * @method static \Illuminate\Database\Eloquent\Builder|Kelas byTahunAjaran($tahunAjaranId)
 * @method static \Illuminate\Database\Eloquent\Builder|Kelas newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Kelas newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Kelas query()
 * @method static \Illuminate\Database\Eloquent\Builder|Kelas whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Kelas whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Kelas whereJurusan($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Kelas whereKapasitas($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Kelas whereLembagaId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Kelas whereNama($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Kelas whereNamaKelas($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Kelas whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Kelas whereTahunAjaranId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Kelas whereTingkat($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Kelas whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Kelas whereWaliKelasId($value)
 * @mixin \Eloquent
 */
	class Kelas extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\Komunikasi
 *
 * @property-read string $formatted_created_at
 * @property-read string $formatted_jadwal_kirim
 * @property-read string $priority_badge_class
 * @property-read string $status_badge_class
 * @property-read \App\Models\Guru|null $guru
 * @property-read \App\Models\Lembaga|null $lembaga
 * @method static \Illuminate\Database\Eloquent\Builder|Komunikasi active()
 * @method static \Illuminate\Database\Eloquent\Builder|Komunikasi newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Komunikasi newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Komunikasi query()
 * @method static \Illuminate\Database\Eloquent\Builder|Komunikasi scheduled()
 * @method static \Illuminate\Database\Eloquent\Builder|Komunikasi urgent()
 * @mixin \Eloquent
 */
	class Komunikasi extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\KurikulumStruktur
 *
 * @property-read mixed $semester_display
 * @property-read mixed $status_display
 * @property-read mixed $wajib_display
 * @property-read \App\Models\Jenjang|null $jenjang
 * @property-read \App\Models\MataPelajaran|null $mataPelajaran
 * @method static \Illuminate\Database\Eloquent\Builder|KurikulumStruktur active()
 * @method static \Illuminate\Database\Eloquent\Builder|KurikulumStruktur forJenjang($jenjangId)
 * @method static \Illuminate\Database\Eloquent\Builder|KurikulumStruktur forSemester($semester)
 * @method static \Illuminate\Database\Eloquent\Builder|KurikulumStruktur forTingkat($tingkat)
 * @method static \Illuminate\Database\Eloquent\Builder|KurikulumStruktur newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|KurikulumStruktur newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|KurikulumStruktur query()
 * @method static \Illuminate\Database\Eloquent\Builder|KurikulumStruktur wajib()
 * @mixin \Eloquent
 */
	class KurikulumStruktur extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\Lembaga
 *
 * @property int $id
 * @property string $nama
 * @property string|null $nama_singkat
 * @property string|null $npsn
 * @property string|null $nsm
 * @property string $jenis
 * @property string $alamat
 * @property string|null $phone
 * @property string|null $email
 * @property string $kepala_sekolah
 * @property string|null $logo
 * @property string $kode_lembaga
 * @property int $yayasan_id
 * @property int|null $jenjang_id
 * @property bool $status
 * @property string $timezone
 * @property string $date_format
 * @property string $time_format
 * @property string $language
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property string|null $telepon
 * @property string|null $website
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\GateAttendanceSession> $gateAttendanceSessions
 * @property-read int|null $gate_attendance_sessions_count
 * @property-read mixed $nama_lengkap
 * @property-read mixed $tingkat_names
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Guru> $guru
 * @property-read int|null $guru_count
 * @property-read \App\Models\Jenjang|null $jenjang
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Jurusan> $jurusan
 * @property-read int|null $jurusan_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Kelas> $kelas
 * @property-read int|null $kelas_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\MataPelajaran> $mataPelajaran
 * @property-read int|null $mata_pelajaran_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Siswa> $siswa
 * @property-read int|null $siswa_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\User> $users
 * @property-read int|null $users_count
 * @property-read \App\Models\Yayasan $yayasan
 * @method static \Illuminate\Database\Eloquent\Builder|Lembaga active()
 * @method static \Illuminate\Database\Eloquent\Builder|Lembaga jenis($jenis)
 * @method static \Illuminate\Database\Eloquent\Builder|Lembaga newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Lembaga newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Lembaga query()
 * @method static \Illuminate\Database\Eloquent\Builder|Lembaga whereAlamat($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Lembaga whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Lembaga whereDateFormat($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Lembaga whereEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Lembaga whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Lembaga whereJenis($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Lembaga whereJenjangId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Lembaga whereKepalaSekolah($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Lembaga whereKodeLembaga($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Lembaga whereLanguage($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Lembaga whereLogo($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Lembaga whereNama($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Lembaga whereNamaSingkat($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Lembaga whereNpsn($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Lembaga whereNsm($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Lembaga wherePhone($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Lembaga whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Lembaga whereTelepon($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Lembaga whereTimeFormat($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Lembaga whereTimezone($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Lembaga whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Lembaga whereWebsite($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Lembaga whereYayasanId($value)
 * @mixin \Eloquent
 */
	class Lembaga extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\MataPelajaran
 *
 * @property int $id
 * @property int $lembaga_id
 * @property string $nama
 * @property string|null $kode
 * @property string|null $deskripsi
 * @property int $jam_per_minggu
 * @property string $jenis
 * @property bool $status
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read string $full_name
 * @property-read mixed $lembaga_name
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Jenjang> $jenjang
 * @property-read int|null $jenjang_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\KurikulumStruktur> $kurikulumStruktur
 * @property-read int|null $kurikulum_struktur_count
 * @property-read \App\Models\Lembaga $lembaga
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\UserRole> $lembagaFromRoles
 * @property-read int|null $lembaga_from_roles_count
 * @method static \Illuminate\Database\Eloquent\Builder|MataPelajaran active()
 * @method static \Illuminate\Database\Eloquent\Builder|MataPelajaran byLembaga($lembagaId)
 * @method static \Illuminate\Database\Eloquent\Builder|MataPelajaran jenis($jenis)
 * @method static \Illuminate\Database\Eloquent\Builder|MataPelajaran newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|MataPelajaran newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|MataPelajaran query()
 * @method static \Illuminate\Database\Eloquent\Builder|MataPelajaran wajib()
 * @method static \Illuminate\Database\Eloquent\Builder|MataPelajaran whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MataPelajaran whereDeskripsi($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MataPelajaran whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MataPelajaran whereJamPerMinggu($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MataPelajaran whereJenis($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MataPelajaran whereKode($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MataPelajaran whereLembagaId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MataPelajaran whereNama($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MataPelajaran whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MataPelajaran whereUpdatedAt($value)
 * @mixin \Eloquent
 */
	class MataPelajaran extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\MutasiKeluar
 *
 * @property int $id
 * @property int $lembaga_id
 * @property int $siswa_id
 * @property string $sekolah_tujuan
 * @property string|null $alamat_sekolah_tujuan
 * @property \Illuminate\Support\Carbon $tanggal_mutasi
 * @property string|null $kelas_tujuan
 * @property string $alasan_mutasi
 * @property string|null $detail_alasan
 * @property string|null $nomor_surat_mutasi
 * @property string|null $surat_permohonan
 * @property string|null $surat_penerimaan
 * @property string|null $catatan
 * @property string $status_mutasi
 * @property \Illuminate\Support\Carbon|null $tanggal_verifikasi
 * @property int|null $verified_by
 * @property int $auto_processed
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Lembaga $lembaga
 * @property-read \App\Models\Siswa $siswa
 * @property-read \App\Models\User|null $verifiedBy
 * @method static \Illuminate\Database\Eloquent\Builder|MutasiKeluar newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|MutasiKeluar newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|MutasiKeluar pending()
 * @method static \Illuminate\Database\Eloquent\Builder|MutasiKeluar query()
 * @method static \Illuminate\Database\Eloquent\Builder|MutasiKeluar verified()
 * @method static \Illuminate\Database\Eloquent\Builder|MutasiKeluar whereAlamatSekolahTujuan($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MutasiKeluar whereAlasanMutasi($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MutasiKeluar whereAutoProcessed($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MutasiKeluar whereCatatan($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MutasiKeluar whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MutasiKeluar whereDetailAlasan($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MutasiKeluar whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MutasiKeluar whereKelasTujuan($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MutasiKeluar whereLembagaId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MutasiKeluar whereNomorSuratMutasi($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MutasiKeluar whereSekolahTujuan($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MutasiKeluar whereSiswaId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MutasiKeluar whereStatusMutasi($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MutasiKeluar whereSuratPenerimaan($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MutasiKeluar whereSuratPermohonan($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MutasiKeluar whereTanggalMutasi($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MutasiKeluar whereTanggalVerifikasi($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MutasiKeluar whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MutasiKeluar whereVerifiedBy($value)
 */
	class MutasiKeluar extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\MutasiMasuk
 *
 * @property int $id
 * @property int $lembaga_id
 * @property int|null $siswa_id
 * @property string $nama_siswa
 * @property string $nisn
 * @property string $tempat_lahir
 * @property \Illuminate\Support\Carbon $tanggal_lahir
 * @property string $jenis_kelamin
 * @property string $agama
 * @property string $sekolah_asal
 * @property string $alamat_sekolah_asal
 * @property \Illuminate\Support\Carbon $tanggal_mutasi
 * @property int $kelas_tujuan_id
 * @property string|null $nis_baru
 * @property string|null $surat_mutasi
 * @property string|null $rapor_terakhir
 * @property string $alasan_mutasi
 * @property string|null $catatan
 * @property string $status_mutasi
 * @property \Illuminate\Support\Carbon|null $tanggal_verifikasi
 * @property int|null $verified_by
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Kelas|null $kelasTujuan
 * @property-read \App\Models\Lembaga $lembaga
 * @property-read \App\Models\Siswa|null $siswa
 * @property-read \App\Models\User|null $verifiedBy
 * @method static \Illuminate\Database\Eloquent\Builder|MutasiMasuk newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|MutasiMasuk newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|MutasiMasuk query()
 * @method static \Illuminate\Database\Eloquent\Builder|MutasiMasuk whereAgama($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MutasiMasuk whereAlamatSekolahAsal($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MutasiMasuk whereAlasanMutasi($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MutasiMasuk whereCatatan($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MutasiMasuk whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MutasiMasuk whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MutasiMasuk whereJenisKelamin($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MutasiMasuk whereKelasTujuanId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MutasiMasuk whereLembagaId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MutasiMasuk whereNamaSiswa($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MutasiMasuk whereNisBaru($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MutasiMasuk whereNisn($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MutasiMasuk whereRaporTerakhir($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MutasiMasuk whereSekolahAsal($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MutasiMasuk whereSiswaId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MutasiMasuk whereStatusMutasi($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MutasiMasuk whereSuratMutasi($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MutasiMasuk whereTanggalLahir($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MutasiMasuk whereTanggalMutasi($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MutasiMasuk whereTanggalVerifikasi($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MutasiMasuk whereTempatLahir($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MutasiMasuk whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MutasiMasuk whereVerifiedBy($value)
 */
	class MutasiMasuk extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\Notification
 *
 * @property-read Model|\Eloquent $entity
 * @property-read mixed $is_expired
 * @property-read mixed $is_read
 * @property-read mixed $priority_color
 * @property-read mixed $time_ago
 * @property-read \App\Models\User|null $user
 * @method static \Illuminate\Database\Eloquent\Builder|Notification active()
 * @method static \Illuminate\Database\Eloquent\Builder|Notification newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Notification newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Notification priority($priority)
 * @method static \Illuminate\Database\Eloquent\Builder|Notification query()
 * @method static \Illuminate\Database\Eloquent\Builder|Notification read()
 * @method static \Illuminate\Database\Eloquent\Builder|Notification readyToSend()
 * @method static \Illuminate\Database\Eloquent\Builder|Notification type($type)
 * @method static \Illuminate\Database\Eloquent\Builder|Notification unread()
 * @method static \Illuminate\Database\Eloquent\Builder|Notification urgent()
 * @mixin \Eloquent
 */
	class Notification extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\Pembayaran
 *
 * @property int $id
 * @property int $tagihan_id
 * @property string|null $tanggal_bayar
 * @property int|null $user_id
 * @property string $nomor_pembayaran
 * @property string $jumlah_bayar
 * @property string $metode_pembayaran
 * @property string|null $referensi_pembayaran
 * @property string $tanggal_pembayaran
 * @property string|null $catatan
 * @property string|null $bukti_bayar
 * @property string|null $bukti_pembayaran
 * @property string $status
 * @property int|null $confirmed_by
 * @property string|null $confirmed_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\User|null $confirmedBy
 * @property-read \App\Models\Siswa|null $siswa
 * @property-read \App\Models\Tagihan $tagihan
 * @property-read Pembayaran|null $tagihan_details
 * @property-read \App\Models\User|null $user
 * @method static \Database\Factories\PembayaranFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder|Pembayaran newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Pembayaran newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Pembayaran query()
 * @method static \Illuminate\Database\Eloquent\Builder|Pembayaran whereBuktiBayar($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Pembayaran whereBuktiPembayaran($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Pembayaran whereCatatan($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Pembayaran whereConfirmedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Pembayaran whereConfirmedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Pembayaran whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Pembayaran whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Pembayaran whereJumlahBayar($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Pembayaran whereMetodePembayaran($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Pembayaran whereNomorPembayaran($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Pembayaran whereReferensiPembayaran($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Pembayaran whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Pembayaran whereTagihanId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Pembayaran whereTanggalBayar($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Pembayaran whereTanggalPembayaran($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Pembayaran whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Pembayaran whereUserId($value)
 * @mixin \Eloquent
 */
	class Pembayaran extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\PenerimaanSiswaBaru
 *
 * @property int $id
 * @property int $lembaga_id
 * @property int $tahun_ajaran_id
 * @property string $nomor_pendaftaran
 * @property string $nama_lengkap
 * @property string $jenis_kelamin
 * @property string $tempat_lahir
 * @property \Illuminate\Support\Carbon $tanggal_lahir
 * @property string $alamat
 * @property string $nama_ayah
 * @property string $nama_ibu
 * @property string|null $pekerjaan_ayah
 * @property string|null $pekerjaan_ibu
 * @property string|null $phone_orangtua
 * @property string|null $email
 * @property string|null $asal_sekolah
 * @property string|null $nilai_rata_rata
 * @property string $kelas_tujuan
 * @property string $jalur_masuk
 * @property string $status_pendaftaran
 * @property \Illuminate\Support\Carbon $tanggal_daftar
 * @property \Illuminate\Support\Carbon|null $tanggal_seleksi
 * @property string|null $keterangan
 * @property array|null $berkas_pendukung
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Lembaga $lembaga
 * @method static \Illuminate\Database\Eloquent\Builder|PenerimaanSiswaBaru newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|PenerimaanSiswaBaru newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|PenerimaanSiswaBaru query()
 * @method static \Illuminate\Database\Eloquent\Builder|PenerimaanSiswaBaru whereAlamat($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PenerimaanSiswaBaru whereAsalSekolah($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PenerimaanSiswaBaru whereBerkasPendukung($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PenerimaanSiswaBaru whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PenerimaanSiswaBaru whereEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PenerimaanSiswaBaru whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PenerimaanSiswaBaru whereJalurMasuk($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PenerimaanSiswaBaru whereJenisKelamin($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PenerimaanSiswaBaru whereKelasTujuan($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PenerimaanSiswaBaru whereKeterangan($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PenerimaanSiswaBaru whereLembagaId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PenerimaanSiswaBaru whereNamaAyah($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PenerimaanSiswaBaru whereNamaIbu($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PenerimaanSiswaBaru whereNamaLengkap($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PenerimaanSiswaBaru whereNilaiRataRata($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PenerimaanSiswaBaru whereNomorPendaftaran($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PenerimaanSiswaBaru wherePekerjaanAyah($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PenerimaanSiswaBaru wherePekerjaanIbu($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PenerimaanSiswaBaru wherePhoneOrangtua($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PenerimaanSiswaBaru whereStatusPendaftaran($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PenerimaanSiswaBaru whereTahunAjaranId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PenerimaanSiswaBaru whereTanggalDaftar($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PenerimaanSiswaBaru whereTanggalLahir($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PenerimaanSiswaBaru whereTanggalSeleksi($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PenerimaanSiswaBaru whereTempatLahir($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PenerimaanSiswaBaru whereUpdatedAt($value)
 * @mixin \Eloquent
 */
	class PenerimaanSiswaBaru extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\PersonalQrCode
 *
 * @property int $id
 * @property int $user_id
 * @property int $lembaga_id
 * @property string $qr_code
 * @property string $qr_data
 * @property string|null $qr_image
 * @property string $user_type
 * @property bool $is_active
 * @property \Illuminate\Support\Carbon|null $expires_at
 * @property \Illuminate\Support\Carbon|null $last_used
 * @property int $usage_count
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read mixed $is_expired
 * @property-read mixed $is_valid
 * @property-read mixed $remaining_hours
 * @property-read mixed $user_type_label
 * @property-read \App\Models\Guru|null $guru
 * @property-read \App\Models\Siswa|null $siswa
 * @property-read \App\Models\Staf|null $staf
 * @property-read \App\Models\User $user
 * @method static \Illuminate\Database\Eloquent\Builder|PersonalQrCode active()
 * @method static \Illuminate\Database\Eloquent\Builder|PersonalQrCode byUserType($userType)
 * @method static \Illuminate\Database\Eloquent\Builder|PersonalQrCode expired()
 * @method static \Illuminate\Database\Eloquent\Builder|PersonalQrCode newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|PersonalQrCode newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|PersonalQrCode query()
 * @method static \Illuminate\Database\Eloquent\Builder|PersonalQrCode valid()
 * @method static \Illuminate\Database\Eloquent\Builder|PersonalQrCode whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PersonalQrCode whereExpiresAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PersonalQrCode whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PersonalQrCode whereIsActive($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PersonalQrCode whereLastUsed($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PersonalQrCode whereLembagaId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PersonalQrCode whereQrCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PersonalQrCode whereQrData($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PersonalQrCode whereQrImage($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PersonalQrCode whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PersonalQrCode whereUsageCount($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PersonalQrCode whereUserId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PersonalQrCode whereUserType($value)
 * @mixin \Eloquent
 */
	class PersonalQrCode extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\Prestasi
 *
 * @property int $id
 * @property int $siswa_id
 * @property int $lembaga_id
 * @property string $jenis_prestasi
 * @property string $nama_prestasi
 * @property string $tingkat
 * @property string $juara
 * @property string $penyelenggara
 * @property \Illuminate\Support\Carbon $tanggal_prestasi
 * @property int|null $tahun_ajaran_id
 * @property string|null $semester
 * @property string|null $kategori
 * @property string|null $keterangan
 * @property string|null $bukti_prestasi
 * @property int|null $created_by
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\User|null $creator
 * @property-read \App\Models\Lembaga $lembaga
 * @property-read \App\Models\Siswa $siswa
 * @property-read \App\Models\TahunAjaran|null $tahunAjaran
 * @method static \Illuminate\Database\Eloquent\Builder|Prestasi byKategori($kategori)
 * @method static \Illuminate\Database\Eloquent\Builder|Prestasi byTahun($tahun)
 * @method static \Illuminate\Database\Eloquent\Builder|Prestasi byTingkat($tingkat)
 * @method static \Illuminate\Database\Eloquent\Builder|Prestasi newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Prestasi newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Prestasi query()
 * @method static \Illuminate\Database\Eloquent\Builder|Prestasi whereBuktiPrestasi($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Prestasi whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Prestasi whereCreatedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Prestasi whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Prestasi whereJenisPrestasi($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Prestasi whereJuara($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Prestasi whereKategori($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Prestasi whereKeterangan($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Prestasi whereLembagaId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Prestasi whereNamaPrestasi($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Prestasi wherePenyelenggara($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Prestasi whereSemester($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Prestasi whereSiswaId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Prestasi whereTahunAjaranId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Prestasi whereTanggalPrestasi($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Prestasi whereTingkat($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Prestasi whereUpdatedAt($value)
 * @mixin \Eloquent
 */
	class Prestasi extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\Profile
 *
 * @method static \Illuminate\Database\Eloquent\Builder|Profile newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Profile newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Profile query()
 * @mixin \Eloquent
 */
	class Profile extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\QrAttendanceRecord
 *
 * @property-read mixed $formatted_scan_date
 * @property-read mixed $formatted_scan_time
 * @property-read mixed $status_color
 * @property-read mixed $status_label
 * @property-read \App\Models\Guru|null $guru
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\AttendanceNotification> $notifications
 * @property-read int|null $notifications_count
 * @property-read \App\Models\QrAttendanceSession|null $session
 * @property-read \App\Models\Siswa|null $siswa
 * @property-read \App\Models\Staf|null $staf
 * @property-read \App\Models\User|null $user
 * @method static \Illuminate\Database\Eloquent\Builder|QrAttendanceRecord byDateRange($startDate, $endDate)
 * @method static \Illuminate\Database\Eloquent\Builder|QrAttendanceRecord byStatus($status)
 * @method static \Illuminate\Database\Eloquent\Builder|QrAttendanceRecord byUserType($userType)
 * @method static \Illuminate\Database\Eloquent\Builder|QrAttendanceRecord newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|QrAttendanceRecord newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|QrAttendanceRecord query()
 * @method static \Illuminate\Database\Eloquent\Builder|QrAttendanceRecord thisMonth()
 * @method static \Illuminate\Database\Eloquent\Builder|QrAttendanceRecord thisWeek()
 * @method static \Illuminate\Database\Eloquent\Builder|QrAttendanceRecord today()
 * @method static \Illuminate\Database\Eloquent\Builder|QrAttendanceRecord valid()
 * @mixin \Eloquent
 */
	class QrAttendanceRecord extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\QrAttendanceSession
 *
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\QrAttendanceRecord> $attendanceRecords
 * @property-read int|null $attendance_records_count
 * @property-read \App\Models\User|null $creator
 * @property-read \App\Models\Kelas|null $kelas
 * @property-read \App\Models\Lembaga|null $lembaga
 * @method static \Illuminate\Database\Eloquent\Builder|QrAttendanceSession active()
 * @method static \Illuminate\Database\Eloquent\Builder|QrAttendanceSession byLembaga($lembagaId)
 * @method static \Illuminate\Database\Eloquent\Builder|QrAttendanceSession byUserType($userType)
 * @method static \Illuminate\Database\Eloquent\Builder|QrAttendanceSession newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|QrAttendanceSession newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|QrAttendanceSession ongoing()
 * @method static \Illuminate\Database\Eloquent\Builder|QrAttendanceSession query()
 * @method static \Illuminate\Database\Eloquent\Builder|QrAttendanceSession today()
 * @mixin \Eloquent
 */
	class QrAttendanceSession extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\QrAttendanceSettings
 *
 * @property-read mixed $typed_value
 * @property-read \App\Models\Lembaga|null $lembaga
 * @method static \Illuminate\Database\Eloquent\Builder|QrAttendanceSettings byKey($key)
 * @method static \Illuminate\Database\Eloquent\Builder|QrAttendanceSettings byLembaga($lembagaId)
 * @method static \Illuminate\Database\Eloquent\Builder|QrAttendanceSettings newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|QrAttendanceSettings newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|QrAttendanceSettings query()
 * @mixin \Eloquent
 */
	class QrAttendanceSettings extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\Ruangan
 *
 * @property int $id
 * @property int $lembaga_id
 * @property string $kode_ruangan
 * @property string $nama_ruangan
 * @property int $kapasitas
 * @property string $tipe_ruangan
 * @property array|null $fasilitas
 * @property string $status
 * @property string|null $lantai
 * @property string|null $keterangan
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read mixed $fasilitas_list
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Jadwal> $jadwal
 * @property-read int|null $jadwal_count
 * @property-read \App\Models\Lembaga $lembaga
 * @method static \Illuminate\Database\Eloquent\Builder|Ruangan aktif()
 * @method static \Illuminate\Database\Eloquent\Builder|Ruangan newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Ruangan newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Ruangan query()
 * @method static \Illuminate\Database\Eloquent\Builder|Ruangan tipe($tipe)
 * @method static \Illuminate\Database\Eloquent\Builder|Ruangan whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Ruangan whereFasilitas($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Ruangan whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Ruangan whereKapasitas($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Ruangan whereKeterangan($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Ruangan whereKodeRuangan($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Ruangan whereLantai($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Ruangan whereLembagaId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Ruangan whereNamaRuangan($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Ruangan whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Ruangan whereTipeRuangan($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Ruangan whereUpdatedAt($value)
 * @mixin \Eloquent
 */
	class Ruangan extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\Semester
 *
 * @property int $id
 * @property int $tahun_ajaran_id
 * @property string $nama
 * @property \Illuminate\Support\Carbon $tanggal_mulai
 * @property \Illuminate\Support\Carbon $tanggal_selesai
 * @property bool $is_active
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read mixed $nama_lengkap
 * @property-read \App\Models\TahunAjaran $tahunAjaran
 * @method static \Illuminate\Database\Eloquent\Builder|Semester active()
 * @method static \Illuminate\Database\Eloquent\Builder|Semester newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Semester newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Semester query()
 * @method static \Illuminate\Database\Eloquent\Builder|Semester whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Semester whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Semester whereIsActive($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Semester whereNama($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Semester whereTahunAjaranId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Semester whereTanggalMulai($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Semester whereTanggalSelesai($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Semester whereUpdatedAt($value)
 * @mixin \Eloquent
 */
	class Semester extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\Siswa
 *
 * @property int $id
 * @property int $lembaga_id
 * @property int|null $user_id
 * @property int|null $wali_id
 * @property string|null $wali_status
 * @property string $nis
 * @property string|null $nisn
 * @property string|null $foto
 * @property string $nama
 * @property string|null $jurusan
 * @property \App\Models\Kelas|null $kelas
 * @property string $jenis_kelamin
 * @property \Illuminate\Support\Carbon $tanggal_lahir
 * @property string $tempat_lahir
 * @property string $alamat
 * @property string|null $no_telp
 * @property string|null $email
 * @property string $agama
 * @property \Illuminate\Support\Carbon $tanggal_masuk
 * @property bool $status_aktif
 * @property int|null $kelas_id
 * @property string|null $nama_ayah
 * @property string|null $nama_ibu
 * @property string|null $pekerjaan_ayah
 * @property string|null $pekerjaan_ibu
 * @property string|null $penghasilan_ortu
 * @property int|null $anak_ke
 * @property int|null $jumlah_saudara
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\BukuInduk|null $bukuInduk
 * @property-read \App\Models\Jurusan|null $jurusanRelation
 * @property-read \App\Models\Kelas|null $kelasRelation
 * @property-read \App\Models\Lembaga|null $lembaga
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Tagihan> $tagihan
 * @property-read int|null $tagihan_count
 * @property-read \App\Models\User|null $user
 * @property-read \App\Models\User|null $wali
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\WorkflowInstance> $workflowInstances
 * @property-read int|null $workflow_instances_count
 * @method static \Illuminate\Database\Eloquent\Builder|Siswa active()
 * @method static \Database\Factories\SiswaFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder|Siswa newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Siswa newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Siswa query()
 * @method static \Illuminate\Database\Eloquent\Builder|Siswa search($search, $threshold = null, $entireText = false, $entireTextOnly = false)
 * @method static \Illuminate\Database\Eloquent\Builder|Siswa searchRestricted($search, $restriction, $threshold = null, $entireText = false, $entireTextOnly = false)
 * @method static \Illuminate\Database\Eloquent\Builder|Siswa whereAgama($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Siswa whereAlamat($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Siswa whereAnakKe($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Siswa whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Siswa whereEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Siswa whereFoto($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Siswa whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Siswa whereJenisKelamin($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Siswa whereJumlahSaudara($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Siswa whereJurusan($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Siswa whereKelas($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Siswa whereKelasId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Siswa whereLembagaId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Siswa whereNama($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Siswa whereNamaAyah($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Siswa whereNamaIbu($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Siswa whereNis($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Siswa whereNisn($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Siswa whereNoTelp($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Siswa wherePekerjaanAyah($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Siswa wherePekerjaanIbu($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Siswa wherePenghasilanOrtu($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Siswa whereStatusAktif($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Siswa whereTanggalLahir($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Siswa whereTanggalMasuk($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Siswa whereTempatLahir($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Siswa whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Siswa whereUserId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Siswa whereWaliId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Siswa whereWaliStatus($value)
 * @mixin \Eloquent
 * @property \Illuminate\Support\Carbon|null $tanggal_keluar
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\MutasiKeluar> $mutasiKeluar
 * @property-read int|null $mutasi_keluar_count
 * @method static \Illuminate\Database\Eloquent\Builder|Siswa whereTanggalKeluar($value)
 */
	class Siswa extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\SoalUjian
 *
 * @property-read \App\Models\UjianOnline|null $ujianOnline
 * @method static \Illuminate\Database\Eloquent\Builder|SoalUjian active()
 * @method static \Illuminate\Database\Eloquent\Builder|SoalUjian byUjian($ujianId)
 * @method static \Illuminate\Database\Eloquent\Builder|SoalUjian newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|SoalUjian newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|SoalUjian ordered()
 * @method static \Illuminate\Database\Eloquent\Builder|SoalUjian query()
 * @mixin \Eloquent
 */
	class SoalUjian extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\Spp
 *
 * @property int $id
 * @property int $lembaga_id
 * @property string $tingkat_kelas
 * @property string $nominal
 * @property int $tahun_ajaran_id
 * @property string $bulan
 * @property int $tahun
 * @property \Illuminate\Support\Carbon $tanggal_jatuh_tempo
 * @property string|null $denda_per_hari
 * @property string $status
 * @property string|null $keterangan
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Lembaga $lembaga
 * @property-read \App\Models\TahunAjaran $tahunAjaran
 * @method static \Illuminate\Database\Eloquent\Builder|Spp aktif()
 * @method static \Illuminate\Database\Eloquent\Builder|Spp byBulan($bulan, $tahun)
 * @method static \Illuminate\Database\Eloquent\Builder|Spp byTingkat($tingkat)
 * @method static \Illuminate\Database\Eloquent\Builder|Spp newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Spp newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Spp query()
 * @method static \Illuminate\Database\Eloquent\Builder|Spp whereBulan($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Spp whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Spp whereDendaPerHari($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Spp whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Spp whereKeterangan($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Spp whereLembagaId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Spp whereNominal($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Spp whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Spp whereTahun($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Spp whereTahunAjaranId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Spp whereTanggalJatuhTempo($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Spp whereTingkatKelas($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Spp whereUpdatedAt($value)
 * @mixin \Eloquent
 */
	class Spp extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\Staf
 *
 * @property int $id
 * @property int $lembaga_id
 * @property int $user_id
 * @property string|null $nip
 * @property string $nama
 * @property string $jabatan
 * @property string|null $divisi
 * @property string|null $email
 * @property string|null $phone
 * @property string|null $alamat
 * @property \Illuminate\Support\Carbon $tanggal_masuk
 * @property string $status_kepegawaian
 * @property bool $status
 * @property string|null $foto
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\QrAttendanceRecord> $attendanceRecords
 * @property-read int|null $attendance_records_count
 * @property-read mixed $foto_url
 * @property-read mixed $full_name
 * @property-read mixed $status_color
 * @property-read mixed $status_label
 * @property-read \App\Models\Lembaga $lembaga
 * @property-read \App\Models\User $user
 * @method static \Illuminate\Database\Eloquent\Builder|Staf active()
 * @method static \Illuminate\Database\Eloquent\Builder|Staf byDivisi($divisi)
 * @method static \Illuminate\Database\Eloquent\Builder|Staf byJabatan($jabatan)
 * @method static \Illuminate\Database\Eloquent\Builder|Staf byLembaga($lembagaId)
 * @method static \Illuminate\Database\Eloquent\Builder|Staf newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Staf newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Staf query()
 * @method static \Illuminate\Database\Eloquent\Builder|Staf whereAlamat($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Staf whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Staf whereDivisi($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Staf whereEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Staf whereFoto($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Staf whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Staf whereJabatan($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Staf whereLembagaId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Staf whereNama($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Staf whereNip($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Staf wherePhone($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Staf whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Staf whereStatusKepegawaian($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Staf whereTanggalMasuk($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Staf whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Staf whereUserId($value)
 * @mixin \Eloquent
 */
	class Staf extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\Tagihan
 *
 * @property int $id
 * @property int $siswa_id
 * @property int|null $user_id
 * @property string $tanggal_tagihan
 * @property int|null $biaya_id
 * @property string|null $nomor_tagihan
 * @property string|null $jumlah_tagihan
 * @property string $jumlah_dibayar
 * @property string|null $sisa_tagihan
 * @property string $tanggal_jatuh_tempo
 * @property string $status
 * @property string|null $angkatan
 * @property string|null $kelas
 * @property string|null $keterangan
 * @property string|null $denda
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Pembayaran> $pembayaran
 * @property-read int|null $pembayaran_count
 * @property-read \App\Models\Siswa $siswa
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\TagihanDetail> $tagihanDetails
 * @property-read int|null $tagihan_details_count
 * @property-read \App\Models\User|null $user
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\WorkflowInstance> $workflowInstances
 * @property-read int|null $workflow_instances_count
 * @method static \Database\Factories\TagihanFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder|Tagihan newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Tagihan newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Tagihan query()
 * @method static \Illuminate\Database\Eloquent\Builder|Tagihan whereAngkatan($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Tagihan whereBiayaId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Tagihan whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Tagihan whereDenda($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Tagihan whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Tagihan whereJumlahDibayar($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Tagihan whereJumlahTagihan($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Tagihan whereKelas($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Tagihan whereKeterangan($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Tagihan whereNomorTagihan($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Tagihan whereSisaTagihan($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Tagihan whereSiswaId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Tagihan whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Tagihan whereTanggalJatuhTempo($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Tagihan whereTanggalTagihan($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Tagihan whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Tagihan whereUserId($value)
 * @mixin \Eloquent
 */
	class Tagihan extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\TagihanDetail
 *
 * @property int $id
 * @property int $tagihan_id
 * @property string $keterangan
 * @property string $jumlah
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read mixed $jumlah_biaya
 * @property-read mixed $nama_biaya
 * @property-read \App\Models\Pembayaran|null $pembayaran
 * @property-read \App\Models\Tagihan $tagihan
 * @method static \Database\Factories\TagihanDetailFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder|TagihanDetail newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|TagihanDetail newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|TagihanDetail query()
 * @method static \Illuminate\Database\Eloquent\Builder|TagihanDetail whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TagihanDetail whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TagihanDetail whereJumlah($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TagihanDetail whereKeterangan($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TagihanDetail whereTagihanId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TagihanDetail whereUpdatedAt($value)
 * @mixin \Eloquent
 */
	class TagihanDetail extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\TahunAjaran
 *
 * @property int $id
 * @property int $lembaga_id
 * @property string $nama
 * @property \Illuminate\Support\Carbon $tanggal_mulai
 * @property \Illuminate\Support\Carbon $tanggal_selesai
 * @property bool $is_active
 * @property string|null $keterangan
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Kelas> $kelas
 * @property-read int|null $kelas_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Semester> $semester
 * @property-read int|null $semester_count
 * @method static \Illuminate\Database\Eloquent\Builder|TahunAjaran active()
 * @method static \Illuminate\Database\Eloquent\Builder|TahunAjaran newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|TahunAjaran newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|TahunAjaran query()
 * @method static \Illuminate\Database\Eloquent\Builder|TahunAjaran whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TahunAjaran whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TahunAjaran whereIsActive($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TahunAjaran whereKeterangan($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TahunAjaran whereLembagaId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TahunAjaran whereNama($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TahunAjaran whereTanggalMulai($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TahunAjaran whereTanggalSelesai($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TahunAjaran whereUpdatedAt($value)
 * @mixin \Eloquent
 */
	class TahunAjaran extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\UjianOnline
 *
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Kelas> $kelasYangDiizinkan
 * @property-read int|null $kelas_yang_diizinkan_count
 * @property-read \App\Models\Lembaga|null $lembaga
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\SoalUjian> $soalAktif
 * @property-read int|null $soal_aktif_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\SoalUjian> $soalUjian
 * @property-read int|null $soal_ujian_count
 * @method static \Illuminate\Database\Eloquent\Builder|UjianOnline newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|UjianOnline newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|UjianOnline query()
 * @mixin \Eloquent
 */
	class UjianOnline extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\User
 *
 * @property int $id
 * @property string $name
 * @property string $email
 * @property string|null $phone
 * @property string|null $avatar
 * @property string|null $jenis_kelamin
 * @property \Illuminate\Support\Carbon|null $tanggal_lahir
 * @property string|null $alamat
 * @property \Illuminate\Support\Carbon|null $email_verified_at
 * @property string $password
 * @property string|null $remember_token
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property int|null $lembaga_id
 * @property bool $status
 * @property string|null $nohp
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\UserRole> $activeRoles
 * @property-read int|null $active_roles_count
 * @property mixed $is_active
 * @property-read mixed $lembaga_name
 * @property-read \App\Models\Lembaga|null $lembaga
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\UserRole> $lembagaFromRoles
 * @property-read int|null $lembaga_from_roles_count
 * @property-read \Illuminate\Notifications\DatabaseNotificationCollection<int, \Illuminate\Notifications\DatabaseNotification> $notifications
 * @property-read int|null $notifications_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\UserRole> $roles
 * @property-read int|null $roles_count
 * @property-read \App\Models\Siswa|null $siswa
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Laravel\Sanctum\PersonalAccessToken> $tokens
 * @property-read int|null $tokens_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\UserRole> $userRoles
 * @property-read int|null $user_roles_count
 * @property-read \App\Models\WaliMurid|null $waliMurid
 * @method static \Illuminate\Database\Eloquent\Builder|User byLembaga($lembagaId)
 * @method static \Database\Factories\UserFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder|User guru()
 * @method static \Illuminate\Database\Eloquent\Builder|User newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|User newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|User query()
 * @method static \Illuminate\Database\Eloquent\Builder|User wali()
 * @method static \Illuminate\Database\Eloquent\Builder|User whereAlamat($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereAvatar($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereEmailVerifiedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereJenisKelamin($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereLembagaId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereNohp($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User wherePassword($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User wherePhone($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereRememberToken($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereTanggalLahir($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereUpdatedAt($value)
 * @mixin \Eloquent
 * @property-read \App\Models\Guru|null $guruProfile
 */
	class User extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\UserRole
 *
 * @property int $id
 * @property int $user_id
 * @property string $role_name
 * @property int|null $lembaga_id
 * @property bool $is_active
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Lembaga|null $lembaga
 * @property-read \App\Models\User $user
 * @method static \Illuminate\Database\Eloquent\Builder|UserRole active()
 * @method static \Illuminate\Database\Eloquent\Builder|UserRole lembaga($lembagaId)
 * @method static \Illuminate\Database\Eloquent\Builder|UserRole newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|UserRole newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|UserRole query()
 * @method static \Illuminate\Database\Eloquent\Builder|UserRole role($roleName)
 * @method static \Illuminate\Database\Eloquent\Builder|UserRole whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserRole whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserRole whereIsActive($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserRole whereLembagaId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserRole whereRoleName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserRole whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserRole whereUserId($value)
 * @mixin \Eloquent
 */
	class UserRole extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\WaliMurid
 *
 * @property int $id
 * @property int $user_id
 * @property int $lembaga_id
 * @property string $nama
 * @property string $jenis_kelamin
 * @property string $alamat
 * @property string $no_telp
 * @property string|null $email
 * @property string|null $pekerjaan
 * @property string|null $pendidikan_terakhir
 * @property string|null $penghasilan
 * @property bool $status
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read mixed $hubungan
 * @property mixed $phone
 * @property-read \App\Models\Lembaga $lembaga
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Siswa> $primarySiswa
 * @property-read int|null $primary_siswa_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Siswa> $siswa
 * @property-read int|null $siswa_count
 * @property-read \App\Models\User $user
 * @method static \Illuminate\Database\Eloquent\Builder|WaliMurid active()
 * @method static \Illuminate\Database\Eloquent\Builder|WaliMurid byLembaga($lembagaId)
 * @method static \Illuminate\Database\Eloquent\Builder|WaliMurid newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|WaliMurid newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|WaliMurid query()
 * @method static \Illuminate\Database\Eloquent\Builder|WaliMurid whereAlamat($value)
 * @method static \Illuminate\Database\Eloquent\Builder|WaliMurid whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|WaliMurid whereEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder|WaliMurid whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|WaliMurid whereJenisKelamin($value)
 * @method static \Illuminate\Database\Eloquent\Builder|WaliMurid whereLembagaId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|WaliMurid whereNama($value)
 * @method static \Illuminate\Database\Eloquent\Builder|WaliMurid whereNoTelp($value)
 * @method static \Illuminate\Database\Eloquent\Builder|WaliMurid wherePekerjaan($value)
 * @method static \Illuminate\Database\Eloquent\Builder|WaliMurid wherePendidikanTerakhir($value)
 * @method static \Illuminate\Database\Eloquent\Builder|WaliMurid wherePenghasilan($value)
 * @method static \Illuminate\Database\Eloquent\Builder|WaliMurid whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|WaliMurid whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|WaliMurid whereUserId($value)
 * @mixin \Eloquent
 */
	class WaliMurid extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\WaliMuridSiswa
 *
 * @property int $id
 * @property int $wali_murid_id
 * @property int $siswa_id
 * @property string $hubungan
 * @property bool $is_primary
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Siswa $siswa
 * @property-read \App\Models\WaliMurid $waliMurid
 * @method static \Illuminate\Database\Eloquent\Builder|WaliMuridSiswa newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|WaliMuridSiswa newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|WaliMuridSiswa query()
 * @method static \Illuminate\Database\Eloquent\Builder|WaliMuridSiswa whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|WaliMuridSiswa whereHubungan($value)
 * @method static \Illuminate\Database\Eloquent\Builder|WaliMuridSiswa whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|WaliMuridSiswa whereIsPrimary($value)
 * @method static \Illuminate\Database\Eloquent\Builder|WaliMuridSiswa whereSiswaId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|WaliMuridSiswa whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|WaliMuridSiswa whereWaliMuridId($value)
 * @mixin \Eloquent
 */
	class WaliMuridSiswa extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\Workflow
 *
 * @property-read \App\Models\User|null $creator
 * @property-read mixed $failure_rate
 * @property-read mixed $success_rate
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\WorkflowInstance> $instances
 * @property-read int|null $instances_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\WorkflowInstance> $recentInstances
 * @property-read int|null $recent_instances_count
 * @property-read \App\Models\User|null $updater
 * @method static \Illuminate\Database\Eloquent\Builder|Workflow active()
 * @method static \Illuminate\Database\Eloquent\Builder|Workflow category($category)
 * @method static \Illuminate\Database\Eloquent\Builder|Workflow forEntity($entityType)
 * @method static \Illuminate\Database\Eloquent\Builder|Workflow manuallyTriggerable()
 * @method static \Illuminate\Database\Eloquent\Builder|Workflow newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Workflow newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Workflow query()
 * @mixin \Eloquent
 */
	class Workflow extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\WorkflowInstance
 *
 * @property-read Model|\Eloquent $entity
 * @property-read mixed $execution_duration
 * @property-read mixed $status_color
 * @property-read \App\Models\User|null $triggerUser
 * @property-read \App\Models\Workflow|null $workflow
 * @method static \Illuminate\Database\Eloquent\Builder|WorkflowInstance completed()
 * @method static \Illuminate\Database\Eloquent\Builder|WorkflowInstance failed()
 * @method static \Illuminate\Database\Eloquent\Builder|WorkflowInstance needsRetry()
 * @method static \Illuminate\Database\Eloquent\Builder|WorkflowInstance newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|WorkflowInstance newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|WorkflowInstance query()
 * @method static \Illuminate\Database\Eloquent\Builder|WorkflowInstance running()
 * @method static \Illuminate\Database\Eloquent\Builder|WorkflowInstance status($status)
 * @mixin \Eloquent
 */
	class WorkflowInstance extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\Yayasan
 *
 * @property int $id
 * @property string $nama
 * @property string|null $kode
 * @property string $alamat
 * @property string|null $kota
 * @property string|null $provinsi
 * @property string|null $telepon
 * @property string|null $email
 * @property string|null $website
 * @property string|null $deskripsi
 * @property string|null $visi
 * @property string|null $misi
 * @property string|null $ketua
 * @property string|null $sekretaris
 * @property string|null $bendahara
 * @property string|null $logo
 * @property bool $status
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Lembaga> $lembaga
 * @property-read int|null $lembaga_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Lembaga> $lembagaAktif
 * @property-read int|null $lembaga_aktif_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Lembaga> $lembagas
 * @property-read int|null $lembagas_count
 * @method static \Illuminate\Database\Eloquent\Builder|Yayasan active()
 * @method static \Illuminate\Database\Eloquent\Builder|Yayasan newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Yayasan newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Yayasan query()
 * @method static \Illuminate\Database\Eloquent\Builder|Yayasan whereAlamat($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Yayasan whereBendahara($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Yayasan whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Yayasan whereDeskripsi($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Yayasan whereEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Yayasan whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Yayasan whereKetua($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Yayasan whereKode($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Yayasan whereKota($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Yayasan whereLogo($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Yayasan whereMisi($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Yayasan whereNama($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Yayasan whereProvinsi($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Yayasan whereSekretaris($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Yayasan whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Yayasan whereTelepon($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Yayasan whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Yayasan whereVisi($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Yayasan whereWebsite($value)
 * @mixin \Eloquent
 */
	class Yayasan extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\version
 *
 * @method static \Illuminate\Database\Eloquent\Builder|version newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|version newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|version query()
 * @mixin \Eloquent
 */
	class version extends \Eloquent {}
}

