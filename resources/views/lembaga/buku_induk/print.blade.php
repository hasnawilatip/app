<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buku Induk - {{ $bukuInduk->siswa->nama }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            color: #333;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #000;
            padding-bottom: 15px;
        }
        .logo {
            width: 80px;
            height: 80px;
            margin: 0 auto 10px;
        }
        .school-name {
            font-size: 18px;
            font-weight: bold;
            margin: 5px 0;
        }
        .document-title {
            font-size: 20px;
            font-weight: bold;
            margin: 15px 0;
            text-decoration: underline;
        }
        .student-info {
            display: table;
            width: 100%;
            margin: 20px 0;
        }
        .student-photo {
            display: table-cell;
            width: 150px;
            vertical-align: top;
            text-align: center;
            border: 1px solid #ccc;
            padding: 10px;
        }
        .student-data {
            display: table-cell;
            padding-left: 20px;
            vertical-align: top;
        }
        .data-row {
            margin: 8px 0;
            display: flex;
            align-items: flex-start;
        }
        .label {
            width: 180px;
            font-weight: bold;
            flex-shrink: 0;
        }
        .value {
            flex: 1;
            border-bottom: 1px dotted #999;
            min-height: 20px;
            padding-bottom: 2px;
        }
        .section {
            margin: 25px 0;
            border: 1px solid #000;
            padding: 15px;
        }
        .section-title {
            font-weight: bold;
            font-size: 14px;
            margin-bottom: 10px;
            text-align: center;
            background: #f0f0f0;
            padding: 5px;
            margin: -15px -15px 15px -15px;
        }
        .verification-info {
            margin-top: 30px;
            border: 2px solid #000;
            padding: 15px;
            background: #f9f9f9;
        }
        .signature-section {
            margin-top: 40px;
            display: table;
            width: 100%;
        }
        .signature-box {
            display: table-cell;
            width: 50%;
            text-align: center;
            padding: 10px;
        }
        .signature-line {
            border-bottom: 1px solid #000;
            width: 200px;
            margin: 50px auto 10px;
        }
        @media print {
            body { margin: 0; }
            .no-print { display: none; }
        }
    </style>
</head>
<body>
    <div class="no-print" style="margin-bottom: 20px;">
        <button onclick="window.print()" style="padding: 10px 20px; font-size: 16px;">Cetak Dokumen</button>
        <button onclick="window.close()" style="padding: 10px 20px; font-size: 16px; margin-left: 10px;">Tutup</button>
    </div>

    <div class="header">
        @if($lembaga->logo)
            <img src="{{ asset('storage/'.$lembaga->logo) }}" alt="Logo" class="logo">
        @endif
        <div class="school-name">{{ $lembaga->nama_lembaga }}</div>
        <div>{{ $lembaga->nama_lembaga }}</div>
        @if($lembaga->telepon)
            <div>Telepon: {{ $lembaga->telepon }}</div>
        @endif
        <div class="document-title">BUKU INDUK SISWA</div>
    </div>

    <div class="student-info">
        <div class="student-photo">
            @if($bukuInduk->siswa->foto)
                <img src="{{ asset('storage/'.$bukuInduk->siswa->foto) }}" alt="Foto Siswa" style="width: 120px; height: 150px; object-fit: cover;">
            @else
                <div style="width: 120px; height: 150px; border: 1px dashed #ccc; display: flex; align-items: center; justify-content: center; font-size: 12px; color: #999;">
                    Foto Siswa
                </div>
            @endif
        </div>
        
        <div class="student-data">
            <div class="data-row">
                <div class="label">Nomor Induk Siswa</div>
                <div class="value">{{ $bukuInduk->nomor_induk }}</div>
            </div>
            <div class="data-row">
                <div class="label">NISN</div>
                <div class="value">{{ $bukuInduk->nisn ?? 'Belum ada' }}</div>
            </div>
            <div class="data-row">
                <div class="label">NIS</div>
                <div class="value">{{ $bukuInduk->siswa->nis }}</div>
            </div>
            <div class="data-row">
                <div class="label">Nama Lengkap</div>
                <div class="value">{{ $bukuInduk->siswa->nama }}</div>
            </div>
            <div class="data-row">
                <div class="label">NIK</div>
                <div class="value">{{ $bukuInduk->siswa->nik ?? 'Belum ada' }}</div>
            </div>
            <div class="data-row">
                <div class="label">Tempat, Tanggal Lahir</div>
                <div class="value">
                    {{ $bukuInduk->siswa->tempat_lahir ?? '' }}{{ $bukuInduk->siswa->tempat_lahir && $bukuInduk->siswa->tanggal_lahir ? ', ' : '' }}{{ $bukuInduk->siswa->tanggal_lahir ? date('d F Y', strtotime($bukuInduk->siswa->tanggal_lahir)) : '' }}
                </div>
            </div>
            <div class="data-row">
                <div class="label">Jenis Kelamin</div>
                <div class="value">{{ $bukuInduk->siswa->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}</div>
            </div>
            <div class="data-row">
                <div class="label">Agama</div>
                <div class="value">{{ $bukuInduk->siswa->agama ?? '' }}</div>
            </div>
            <div class="data-row">
                <div class="label">Kelas</div>
                <div class="value">{{ $bukuInduk->siswa->kelasRelation->nama_kelas ?? '' }}</div>
            </div>
            @if($bukuInduk->siswa->jurusan)
                <div class="data-row">
                    <div class="label">Jurusan</div>
                    <div class="value">{{ $bukuInduk->siswa->jurusanRelation->nama_jurusan ?? $bukuInduk->siswa->jurusan ?? '-' }}</div>
                </div>
            @endif
            <div class="data-row">
                <div class="label">Tanggal Masuk</div>
                <div class="value">{{ $bukuInduk->tanggal_masuk ? date('d F Y', strtotime($bukuInduk->tanggal_masuk)) : ($bukuInduk->tahun_masuk ?? '') }}</div>
            </div>
        </div>
    </div>

    <div class="section">
        <div class="section-title">DATA ORANG TUA/WALI</div>
        <div class="data-row">
            <div class="label">Nama Ayah</div>
            <div class="value">{{ $bukuInduk->nama_ayah ?? '' }}</div>
        </div>
        <div class="data-row">
            <div class="label">Nama Ibu</div>
            <div class="value">{{ $bukuInduk->nama_ibu ?? '' }}</div>
        </div>
        <div class="data-row">
            <div class="label">No. Telepon Orang Tua</div>
            <div class="value">{{ $bukuInduk->no_telepon_ortu ?? '' }}</div>
        </div>
        <div class="data-row">
            <div class="label">Alamat Lengkap</div>
            <div class="value">{{ $bukuInduk->alamat_lengkap ?? $bukuInduk->siswa->alamat ?? '' }}</div>
        </div>
    </div>

    <div class="section">
        <div class="section-title">RIWAYAT PENDIDIKAN</div>
        <div class="data-row">
            <div class="label">Asal Sekolah</div>
            <div class="value">{{ $bukuInduk->asal_sekolah ?? '' }}</div>
        </div>
        <div class="data-row">
            <div class="label">Tahun Masuk</div>
            <div class="value">{{ $bukuInduk->tahun_masuk ?? '' }}</div>
        </div>
        @if($bukuInduk->tanggal_lulus)
            <div class="data-row">
                <div class="label">Tanggal Lulus</div>
                <div class="value">{{ date('d F Y', strtotime($bukuInduk->tanggal_lulus)) }}</div>
            </div>
        @endif
        @if($bukuInduk->no_ijazah)
            <div class="data-row">
                <div class="label">No. Ijazah</div>
                <div class="value">{{ $bukuInduk->no_ijazah }}</div>
            </div>
        @endif
    </div>

    <div class="section">
        <div class="section-title">RIWAYAT KESEHATAN DAN CATATAN KHUSUS</div>
        <div class="data-row">
            <div class="label">Riwayat Kesehatan</div>
            <div class="value">{{ $bukuInduk->riwayat_kesehatan ?? 'Tidak ada' }}</div>
        </div>
        <div class="data-row">
            <div class="label">Catatan Khusus</div>
            <div class="value">{{ $bukuInduk->catatan_khusus ?? 'Tidak ada' }}</div>
        </div>
    </div>

    @if($bukuInduk->status_verifikasi == 'verified')
        <div class="verification-info">
            <div style="text-align: center; font-weight: bold; margin-bottom: 10px;">
                STATUS VERIFIKASI: TERVERIFIKASI
            </div>
            <div class="data-row">
                <div class="label">Tanggal Verifikasi</div>
                <div class="value">{{ $bukuInduk->tanggal_verifikasi ? date('d F Y H:i', strtotime($bukuInduk->tanggal_verifikasi)) : '' }}</div>
            </div>
            <div class="data-row">
                <div class="label">Diverifikasi oleh</div>
                <div class="value">{{ $bukuInduk->verifiedBy->name ?? '' }}</div>
            </div>
        </div>
    @endif

    <div class="signature-section">
        <div class="signature-box">
            <div>Mengetahui,</div>
            <div>Kepala Sekolah</div>
            <div class="signature-line"></div>
            <div>{{ $lembaga->kepala_sekolah ?? '(.............................)'  }}</div>
        </div>
        <div class="signature-box">
            <div>{{ date('d F Y') }}</div>
            <div>Petugas Buku Induk</div>
            <div class="signature-line"></div>
            <div>{{ Auth::user()->name ?? '(.............................)'  }}</div>
        </div>
    </div>

    <script>
        // Auto print when page loads (optional)
        // window.onload = function() { window.print(); }
    </script>
</body>
</html>
