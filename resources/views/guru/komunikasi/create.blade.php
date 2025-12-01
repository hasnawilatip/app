@extends('layouts.app_sneat_guru')

@section('title', 'Kirim Pesan Baru')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="fw-bold py-3 mb-4">
        <span class="text-muted fw-light">Dashboard / Komunikasi /</span> Kirim Pesan Baru
    </h4>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Compose Pesan Baru</h5>
                    <a href="{{ route('guru.komunikasi.index') }}" class="btn btn-secondary">
                        <i class="bx bx-arrow-back"></i> Kembali
                    </a>
                </div>
                <div class="card-body">
                    <form id="pesanForm">
                        <div class="row">
                            <!-- Penerima Section -->
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="kelas_id" class="form-label">Pilih Kelas</label>
                                    <select class="form-select" id="kelas_id" name="kelas_id" required>
                                        <option value="">Pilih Kelas</option>
                                        <!-- Options will be loaded via AJAX -->
                                    </select>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="siswa_id" class="form-label">Pilih Siswa</label>
                                    <select class="form-select" id="siswa_id" name="siswa_id" required>
                                        <option value="">Pilih Kelas terlebih dahulu</option>
                                    </select>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="wali_murid" class="form-label">Wali Murid</label>
                                    <input type="text" class="form-control" id="wali_murid" name="wali_murid" readonly placeholder="Akan terisi otomatis">
                                </div>
                                
                                <div class="mb-3">
                                    <label for="kontak_wali" class="form-label">Kontak Wali Murid</label>
                                    <input type="text" class="form-control" id="kontak_wali" name="kontak_wali" readonly placeholder="Akan terisi otomatis">
                                </div>
                            </div>
                            
                            <!-- Pesan Section -->
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="kategori" class="form-label">Kategori Pesan</label>
                                    <select class="form-select" id="kategori" name="kategori" required>
                                        <option value="">Pilih Kategori</option>
                                        <option value="akademik">Akademik</option>
                                        <option value="perilaku">Perilaku</option>
                                        <option value="kesehatan">Kesehatan</option>
                                        <option value="umum">Umum</option>
                                    </select>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="subjek" class="form-label">Subjek</label>
                                    <input type="text" class="form-control" id="subjek" name="subjek" required placeholder="Masukkan subjek pesan">
                                </div>
                                
                                <div class="mb-3">
                                    <label for="prioritas" class="form-label">Prioritas</label>
                                    <select class="form-select" id="prioritas" name="prioritas">
                                        <option value="normal">Normal</option>
                                        <option value="tinggi">Tinggi</option>
                                        <option value="urgent">Urgent</option>
                                    </select>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="metode_pengiriman" class="form-label">Metode Pengiriman</label>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="kirim_sistem" name="metode_pengiriman[]" value="sistem" checked>
                                        <label class="form-check-label" for="kirim_sistem">
                                            Dalam Sistem
                                        </label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="kirim_email" name="metode_pengiriman[]" value="email">
                                        <label class="form-check-label" for="kirim_email">
                                            Email (jika tersedia)
                                        </label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="kirim_whatsapp" name="metode_pengiriman[]" value="whatsapp">
                                        <label class="form-check-label" for="kirim_whatsapp">
                                            WhatsApp (jika tersedia)
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Pesan Content -->
                        <div class="row">
                            <div class="col-12">
                                <div class="mb-3">
                                    <label for="pesan" class="form-label">Isi Pesan</label>
                                    <textarea class="form-control" id="pesan" name="pesan" rows="8" required placeholder="Tulis pesan Anda di sini..."></textarea>
                                    <div class="form-text">
                                        Pesan akan dikirim kepada wali murid dari siswa yang dipilih.
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Template Pesan -->
                        <div class="row">
                            <div class="col-12">
                                <div class="mb-3">
                                    <label class="form-label">Template Pesan Cepat</label>
                                    <div class="btn-group-vertical d-grid gap-2 d-md-flex">
                                        <button type="button" class="btn btn-outline-info template-btn" 
                                                data-template="akademik_baik">Template: Prestasi Akademik</button>
                                        <button type="button" class="btn btn-outline-warning template-btn" 
                                                data-template="perilaku_kurang">Template: Perilaku Perlu Perhatian</button>
                                        <button type="button" class="btn btn-outline-success template-btn" 
                                                data-template="kehadiran_baik">Template: Kehadiran Baik</button>
                                        <button type="button" class="btn btn-outline-danger template-btn" 
                                                data-template="kesehatan">Template: Masalah Kesehatan</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Action Buttons -->
                        <div class="row">
                            <div class="col-12">
                                <hr>
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <button type="button" class="btn btn-outline-secondary" id="saveDraftBtn">
                                            <i class="bx bx-save"></i> Simpan Draft
                                        </button>
                                        <button type="button" class="btn btn-outline-info" id="previewBtn">
                                            <i class="bx bx-show"></i> Preview
                                        </button>
                                    </div>
                                    <div>
                                        <button type="button" class="btn btn-secondary" onclick="history.back()">
                                            <i class="bx bx-x"></i> Batal
                                        </button>
                                        <button type="submit" class="btn btn-primary" id="kirimBtn">
                                            <i class="bx bx-send"></i> Kirim Pesan
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Preview Modal -->
<div class="modal fade" id="previewModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Preview Pesan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div id="previewContent">
                    <!-- Preview content akan dimuat di sini -->
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                <button type="button" class="btn btn-primary" id="kirimDariPreview">
                    <i class="bx bx-send"></i> Kirim Sekarang
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    // Load initial data
    loadKelas();
    
    // Template pesan
    const templates = {
        akademik_baik: {
            subjek: "Perkembangan Akademik Positif",
            pesan: "Assalamualaikum Wr. Wb.\n\nSalam sejahtera untuk Bapak/Ibu.\n\nSaya ingin menyampaikan bahwa putra/putri Bapak/Ibu menunjukkan perkembangan akademik yang sangat baik. [Siswa] telah menunjukkan peningkatan dalam [mata pelajaran] dengan nilai yang memuaskan.\n\nKami berharap dukungan dari rumah dapat terus diberikan agar prestasi ini dapat dipertahankan.\n\nTerima kasih atas perhatian dan kerjasamanya.\n\nWassalamualaikum Wr. Wb.\n\n[Nama Guru]\nGuru [Mata Pelajaran]"
        },
        perilaku_kurang: {
            subjek: "Perhatian Khusus - Perilaku Siswa",
            pesan: "Assalamualaikum Wr. Wb.\n\nSalam sejahtera untuk Bapak/Ibu.\n\nSaya perlu menyampaikan beberapa hal terkait perilaku putra/putri Bapak/Ibu di sekolah. [Siswa] menunjukkan perilaku yang perlu mendapat perhatian khusus, yaitu [detail perilaku].\n\nKami mohon kerjasama Bapak/Ibu untuk memberikan bimbingan di rumah agar perilaku ini dapat diperbaiki.\n\nMari kita bekerja sama untuk kebaikan putra/putri kita.\n\nTerima kasih atas perhatian dan kerjasamanya.\n\nWassalamualaikum Wr. Wb.\n\n[Nama Guru]\nGuru [Mata Pelajaran]"
        },
        kehadiran_baik: {
            subjek: "Apresiasi Kehadiran Siswa",
            pesan: "Assalamualaikum Wr. Wb.\n\nSalam sejahtera untuk Bapak/Ibu.\n\nSaya ingin menyampaikan apresiasi atas kedisiplinan putra/putri Bapak/Ibu dalam hal kehadiran. [Siswa] menunjukkan tingkat kehadiran yang sangat baik dan selalu tepat waktu.\n\nSikap disiplin ini sangat membantu dalam proses pembelajaran dan menjadi contoh baik bagi teman-temannya.\n\nTerima kasih atas didikan yang baik di rumah.\n\nWassalamualaikum Wr. Wb.\n\n[Nama Guru]\nGuru [Mata Pelajaran]"
        },
        kesehatan: {
            subjek: "Perhatian Kesehatan Siswa",
            pesan: "Assalamualaikum Wr. Wb.\n\nSalam sejahtera untuk Bapak/Ibu.\n\nSaya ingin menyampaikan kondisi kesehatan putra/putri Bapak/Ibu di sekolah. [Siswa] menunjukkan gejala [detail kondisi] yang perlu mendapat perhatian.\n\nKami sarankan untuk melakukan pemeriksaan lebih lanjut jika diperlukan dan memberikan istirahat yang cukup.\n\nSemoga putra/putri Bapak/Ibu segera pulih dan dapat kembali beraktivitas dengan normal.\n\nTerima kasih atas perhatiannya.\n\nWassalamualaikum Wr. Wb.\n\n[Nama Guru]\nGuru [Mata Pelajaran]"
        }
    };
    
    // Load Kelas
    function loadKelas() {
        $.ajax({
            url: '{{ route("guru.komunikasi.siswa.data") }}',
            method: 'GET',
            data: { action: 'get_kelas' },
            success: function(response) {
                let options = '<option value="">Pilih Kelas</option>';
                response.data.forEach(kelas => {
                    options += `<option value="${kelas.id}">${kelas.nama}</option>`;
                });
                $('#kelas_id').html(options);
            },
            error: function(xhr) {
                console.error('Gagal memuat data kelas');
            }
        });
    }
    
    // Kelas Change Event
    $('#kelas_id').change(function() {
        const kelasId = $(this).val();
        if (kelasId) {
            loadSiswa(kelasId);
        } else {
            $('#siswa_id').html('<option value="">Pilih Kelas terlebih dahulu</option>');
            clearWaliInfo();
        }
    });
    
    // Load Siswa
    function loadSiswa(kelasId) {
        $.ajax({
            url: '{{ route("guru.komunikasi.siswa.data") }}',
            method: 'GET',
            data: { 
                action: 'get_siswa',
                kelas_id: kelasId 
            },
            success: function(response) {
                let options = '<option value="">Pilih Siswa</option>';
                response.data.forEach(siswa => {
                    options += `<option value="${siswa.id}">${siswa.nis} - ${siswa.nama}</option>`;
                });
                $('#siswa_id').html(options);
            },
            error: function(xhr) {
                console.error('Gagal memuat data siswa');
            }
        });
    }
    
    // Siswa Change Event
    $('#siswa_id').change(function() {
        const siswaId = $(this).val();
        if (siswaId) {
            loadWaliInfo(siswaId);
        } else {
            clearWaliInfo();
        }
    });
    
    // Load Wali Info
    function loadWaliInfo(siswaId) {
        $.ajax({
            url: '{{ route("guru.komunikasi.siswa.data") }}',
            method: 'GET',
            data: { 
                action: 'get_wali',
                siswa_id: siswaId 
            },
            success: function(response) {
                if (response.data) {
                    $('#wali_murid').val(response.data.nama_wali || 'Tidak tersedia');
                    $('#kontak_wali').val(response.data.kontak_wali || 'Tidak tersedia');
                } else {
                    clearWaliInfo();
                }
            },
            error: function(xhr) {
                console.error('Gagal memuat data wali');
                clearWaliInfo();
            }
        });
    }
    
    // Clear Wali Info
    function clearWaliInfo() {
        $('#wali_murid').val('');
        $('#kontak_wali').val('');
    }
    
    // Template Button Click
    $('.template-btn').click(function() {
        const templateKey = $(this).data('template');
        const template = templates[templateKey];
        
        if (template) {
            $('#subjek').val(template.subjek);
            $('#pesan').val(template.pesan);
            
            // Set kategori berdasarkan template
            if (templateKey.includes('akademik')) {
                $('#kategori').val('akademik');
            } else if (templateKey.includes('perilaku')) {
                $('#kategori').val('perilaku');
            } else if (templateKey.includes('kesehatan')) {
                $('#kategori').val('kesehatan');
            } else {
                $('#kategori').val('umum');
            }
        }
    });
    
    // Preview Button
    $('#previewBtn').click(function() {
        if (validateForm()) {
            generatePreview();
            $('#previewModal').modal('show');
        }
    });
    
    // Generate Preview
    function generatePreview() {
        const siswaText = $('#siswa_id option:selected').text();
        const kelasText = $('#kelas_id option:selected').text();
        const kategoriText = $('#kategori option:selected').text();
        const prioritasText = $('#prioritas option:selected').text();
        const subjek = $('#subjek').val();
        const pesan = $('#pesan').val();
        const waliMurid = $('#wali_murid').val();
        const kontakWali = $('#kontak_wali').val();
        
        // Get selected methods
        const metodeArray = [];
        $('input[name="metode_pengiriman[]"]:checked').each(function() {
            metodeArray.push($(this).next('label').text().trim());
        });
        const metodePengiriman = metodeArray.join(', ');
        
        const previewHtml = `
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h6 class="mb-0">${subjek}</h6>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <strong>Kepada:</strong> ${waliMurid}<br>
                            <strong>Kontak:</strong> ${kontakWali}<br>
                            <strong>Siswa:</strong> ${siswaText}
                        </div>
                        <div class="col-md-6">
                            <strong>Kelas:</strong> ${kelasText}<br>
                            <strong>Kategori:</strong> ${kategoriText}<br>
                            <strong>Prioritas:</strong> ${prioritasText}
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-12">
                            <strong>Metode Pengiriman:</strong> ${metodePengiriman}
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12">
                            <strong>Isi Pesan:</strong>
                            <div class="border p-3 mt-2 bg-light rounded">
                                ${pesan.replace(/\n/g, '<br>')}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        `;
        
        $('#previewContent').html(previewHtml);
    }
    
    // Validate Form
    function validateForm() {
        const required = ['siswa_id', 'kategori', 'subjek', 'pesan'];
        let isValid = true;
        
        required.forEach(field => {
            if (!$('#' + field).val()) {
                $('#' + field).addClass('is-invalid');
                isValid = false;
            } else {
                $('#' + field).removeClass('is-invalid');
            }
        });
        
        // Check if at least one method is selected
        if (!$('input[name="metode_pengiriman[]"]:checked').length) {
            Swal.fire('Error', 'Pilih minimal satu metode pengiriman!', 'error');
            isValid = false;
        }
        
        if (!isValid) {
            Swal.fire('Error', 'Harap lengkapi semua field yang wajib diisi!', 'error');
        }
        
        return isValid;
    }
    
    // Form Submit
    $('#pesanForm').submit(function(e) {
        e.preventDefault();
        kirimPesan();
    });
    
    // Kirim dari Preview
    $('#kirimDariPreview').click(function() {
        $('#previewModal').modal('hide');
        kirimPesan();
    });
    
    // Kirim Pesan Function
    function kirimPesan() {
        if (!validateForm()) {
            return;
        }
        
        const formData = {
            siswa_id: $('#siswa_id').val(),
            kategori: $('#kategori').val(),
            subjek: $('#subjek').val(),
            pesan: $('#pesan').val(),
            prioritas: $('#prioritas').val(),
            metode_pengiriman: []
        };
        
        // Get selected methods
        $('input[name="metode_pengiriman[]"]:checked').each(function() {
            formData.metode_pengiriman.push($(this).val());
        });
        
        // Disable button
        $('#kirimBtn').prop('disabled', true).html('<i class="bx bx-loader-alt bx-spin"></i> Mengirim...');
        
        $.ajax({
            url: '{{ route("guru.komunikasi.store") }}',
            method: 'POST',
            data: formData,
            success: function(response) {
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: 'Pesan berhasil dikirim!',
                    timer: 3000,
                    showConfirmButton: false
                }).then(() => {
                    window.location.href = '{{ route("guru.komunikasi.index") }}';
                });
            },
            error: function(xhr) {
                Swal.fire('Error', 'Gagal mengirim pesan. Silakan coba lagi.', 'error');
                $('#kirimBtn').prop('disabled', false).html('<i class="bx bx-send"></i> Kirim Pesan');
            }
        });
    }
    
    // Save Draft
    $('#saveDraftBtn').click(function() {
        // Implementation for saving draft
        Swal.fire('Info', 'Fitur simpan draft akan segera tersedia', 'info');
    });
    
    // Auto-replace placeholders in templates
    $('#siswa_id, #mata_pelajaran_id').change(function() {
        let pesan = $('#pesan').val();
        if (pesan) {
            const siswaText = $('#siswa_id option:selected').text();
            const namaSiswa = siswaText.split(' - ')[1] || siswaText;
            
            pesan = pesan.replace(/\[Siswa\]/g, namaSiswa);
            pesan = pesan.replace(/\[Nama Guru\]/g, '{{ auth()->user()->name ?? "Guru" }}');
            
            $('#pesan').val(pesan);
        }
    });
});
</script>
@endpush
