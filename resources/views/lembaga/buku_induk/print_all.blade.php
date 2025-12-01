<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buku Induk Alumni - {{ $lembaga->nama }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 15px;
            color: #333;
            font-size: 12px;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #000;
            padding-bottom: 10px;
        }
        .school-name {
            font-size: 16px;
            font-weight: bold;
            margin: 5px 0;
        }
        .document-title {
            font-size: 18px;
            font-weight: bold;
            margin: 10px 0;
            text-decoration: underline;
        }
        .subtitle {
            font-size: 14px;
            margin: 5px 0;
        }
        .print-info {
            text-align: right;
            font-size: 10px;
            color: #666;
            margin-bottom: 15px;
        }
        
        /* Student Entry */
        .student-entry {
            margin-bottom: 25px;
            border: 1px solid #ddd;
            padding: 15px;
            page-break-inside: avoid;
        }
        .student-header {
            background-color: #f8f9fa;
            padding: 8px;
            margin: -15px -15px 10px -15px;
            border-bottom: 1px solid #ddd;
            font-weight: bold;
        }
        .student-content {
            display: table;
            width: 100%;
        }
        .student-photo {
            display: table-cell;
            width: 120px;
            vertical-align: top;
            text-align: center;
            padding-right: 15px;
        }
        .photo-placeholder {
            width: 100px;
            height: 120px;
            border: 1px solid #ccc;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: #f8f9fa;
            font-size: 10px;
            color: #666;
        }
        .student-data {
            display: table-cell;
            vertical-align: top;
        }
        .data-table {
            width: 100%;
            border-collapse: collapse;
        }
        .data-table td {
            padding: 3px 8px;
            border-bottom: 1px dotted #ccc;
            vertical-align: top;
        }
        .data-table .label {
            width: 35%;
            font-weight: bold;
            background-color: #f8f9fa;
        }
        .data-table .value {
            width: 65%;
        }
        
        /* Print Settings */
        @media print {
            body { margin: 10px; }
            .student-entry { page-break-inside: avoid; }
            .no-print { display: none; }
        }
        
        /* Two Column Layout for Print */
        @media print {
            .students-grid {
                columns: 1;
                column-gap: 20px;
            }
            .student-entry {
                break-inside: avoid;
                margin-bottom: 20px;
            }
        }
    </style>
</head>
<body>
    <!-- Print Controls -->
    <div class="no-print" style="text-align: center; margin-bottom: 20px;">
        <button onclick="window.print()" style="padding: 10px 20px; font-size: 14px; background: #007bff; color: white; border: none; border-radius: 4px; cursor: pointer;">
            <i class="bx bx-printer"></i> Cetak Buku Alumni
        </button>
        <button onclick="window.close()" style="padding: 10px 20px; font-size: 14px; background: #6c757d; color: white; border: none; border-radius: 4px; cursor: pointer; margin-left: 10px;">
            Tutup
        </button>
    </div>

    <!-- Header -->
    <div class="header">
        <div class="school-name">{{ strtoupper($lembaga->nama) }}</div>
        <div style="font-size: 12px;">{{ $lembaga->nama }}</div>
        <div style="font-size: 12px;">NSM: {{ $lembaga->nsm }}</div>
        <div class="document-title">BUKU INDUK ALUMNI</div>
        <div class="subtitle">
            @if(isset($filterInfo) && count($filterInfo) > 0)
                {{ implode(' | ', $filterInfo) }}
            @else
                Tahun Ajaran {{ date('Y') - 1 }}/{{ date('Y') }}
            @endif
        </div>
    </div>

    <!-- Print Info -->
    <div class="print-info">
        Dicetak pada: {{ \Carbon\Carbon::now()->format('d F Y H:i') }} | 
        Total Alumni: {{ $bukuIndukList->count() }} siswa
        @if(isset($filterInfo) && count($filterInfo) > 0)
            <br>Filter: {{ implode(', ', $filterInfo) }}
        @endif
    </div>

    <!-- Students Data -->
    <div class="students-grid">
        @foreach($bukuIndukList as $index => $bukuInduk)
        <div class="student-entry">
            <div class="student-header">
                {{ $index + 1 }}. {{ $bukuInduk->nomor_induk }} - {{ $bukuInduk->siswa->nama ?? 'Nama Tidak Tersedia' }}
            </div>
            
            <div class="student-content">
                @if(isset($includeFoto) && $includeFoto)
                <div class="student-photo">
                    @if($bukuInduk->siswa && $bukuInduk->siswa->foto && Storage::disk('public')->exists($bukuInduk->siswa->foto))
                        <img src="{{ asset('storage/' . $bukuInduk->siswa->foto) }}" 
                             alt="Foto {{ $bukuInduk->siswa->nama }}" 
                             style="width: 100px; height: 120px; object-fit: cover; border: 1px solid #ccc;">
                    @else
                        <div class="photo-placeholder">
                            Tidak Ada Foto
                        </div>
                    @endif
                </div>
                @endif
                
                <div class="student-data">
                    <table class="data-table">
                        <tr>
                            <td class="label">NIS</td>
                            <td class="value">{{ $bukuInduk->siswa->nis ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td class="label">NISN</td>
                            <td class="value">{{ $bukuInduk->siswa->nisn ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td class="label">Jenis Kelamin</td>
                            <td class="value">{{ $bukuInduk->siswa->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}</td>
                        </tr>
                        <tr>
                            <td class="label">Tempat, Tanggal Lahir</td>
                            <td class="value">
                                {{ $bukuInduk->siswa->tempat_lahir ?? '-' }}, 
                                {{ $bukuInduk->siswa->tanggal_lahir ? \Carbon\Carbon::parse($bukuInduk->siswa->tanggal_lahir)->format('d F Y') : '-' }}
                            </td>
                        </tr>
                        <tr>
                            <td class="label">Alamat</td>
                            <td class="value">{{ $bukuInduk->siswa->alamat ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td class="label">Kelas Terakhir</td>
                            <td class="value">{{ $bukuInduk->siswa->kelasRelation->nama ?? $bukuInduk->kelas_awal ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td class="label">Tanggal Masuk</td>
                            <td class="value">{{ \Carbon\Carbon::parse($bukuInduk->tanggal_masuk)->format('d F Y') }}</td>
                        </tr>
                        <tr>
                            <td class="label">Asal Sekolah</td>
                            <td class="value">{{ $bukuInduk->asal_sekolah ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td class="label">Nama Ayah</td>
                            <td class="value">{{ $bukuInduk->nama_ayah ?? $bukuInduk->siswa->nama_ayah ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td class="label">Nama Ibu</td>
                            <td class="value">{{ $bukuInduk->nama_ibu ?? $bukuInduk->siswa->nama_ibu ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td class="label">No. Telepon</td>
                            <td class="value">{{ $bukuInduk->phone_orangtua ?? $bukuInduk->siswa->no_telp ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td class="label">Status</td>
                            <td class="value">
                                <span style="padding: 2px 6px; background: 
                                    @if($bukuInduk->status_siswa == 'aktif') #28a745 
                                    @elseif($bukuInduk->status_siswa == 'lulus') #007bff 
                                    @else #6c757d @endif; 
                                    color: white; border-radius: 3px; font-size: 10px;">
                                    {{ ucfirst($bukuInduk->status_siswa ?? 'aktif') }}
                                </span>
                            </td>
                        </tr>
                        @if($bukuInduk->catatan_khusus)
                        <tr>
                            <td class="label">Catatan</td>
                            <td class="value">{{ $bukuInduk->catatan_khusus }}</td>
                        </tr>
                        @endif
                    </table>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <!-- Footer -->
    <div style="margin-top: 30px; text-align: center; border-top: 1px solid #ccc; padding-top: 15px; font-size: 10px; color: #666;">
        <p>Dokumen ini digenerate otomatis oleh Sistem Informasi Madrasah</p>
        <p>{{ $lembaga->nama }} - {{ \Carbon\Carbon::now()->format('Y') }}</p>
    </div>

    <script>
        // Auto print when page loads (optional)
        // window.onload = function() { window.print(); }
    </script>
</body>
</html>
