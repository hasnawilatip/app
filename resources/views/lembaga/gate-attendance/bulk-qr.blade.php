@extends('layouts.lembaga')

@section('title', 'Generate QR Code Massal - Gate Attendance')

@push('styles')
<style>
.type-card {
    cursor: pointer;
    transition: all 0.3s ease;
    border: 2px solid #e3e6f0;
}

.type-card:hover {
    border-color: #4e73df;
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
}

.type-card.active {
    border-color: #4e73df;
    background-color: #f8f9fc;
}

.type-icon {
    font-size: 2.5rem;
    color: #4e73df;
    margin-bottom: 1rem;
}

.step-indicator {
    display: flex;
    justify-content: center;
    margin-bottom: 2rem;
}

.step {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background-color: #e3e6f0;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 10px;
    position: relative;
    color: #6c757d;
    font-weight: 600;
}

.step.active {
    background-color: #4e73df;
    color: white;
}

.step.completed {
    background-color: #1cc88a;
    color: white;
}

.step::after {
    content: '';
    position: absolute;
    top: 50%;
    left: 100%;
    width: 20px;
    height: 2px;
    background-color: #e3e6f0;
    transform: translateY(-50%);
}

.step:last-child::after {
    display: none;
}

.step.completed::after {
    background-color: #1cc88a;
}

.user-list {
    max-height: 400px;
    overflow-y: auto;
}

.user-item {
    border: 1px solid #e3e6f0;
    border-radius: 5px;
    margin-bottom: 10px;
    padding: 15px;
    transition: all 0.2s ease;
}

.user-item:hover {
    background-color: #f8f9fc;
    border-color: #4e73df;
}

.user-item.selected {
    background-color: #e7f3ff;
    border-color: #4e73df;
}

.qr-preview {
    max-width: 150px;
    max-height: 150px;
    border: 1px solid #ddd;
    border-radius: 5px;
    padding: 5px;
}

.loading-spinner {
    display: none;
}

.loading-spinner.show {
    display: block;
}

@media (max-width: 768px) {
    .type-card {
        margin-bottom: 1rem;
    }
    
    .step-indicator {
        flex-wrap: wrap;
    }
    
    .step {
        margin: 5px;
    }
}
</style>
@endpush

@section('content')
<div class="container-fluid">

    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-qrcode text-primary"></i>
            Generate QR Code Massal
        </h1>
        <a href="{{ route('lembaga.gate-attendance.dashboard', $lembaga) }}" class="btn btn-secondary btn-sm">
            <i class="fas fa-arrow-left"></i> Kembali ke Dashboard
        </a>
    </div>

    <!-- Step Indicator -->
    <div class="step-indicator">
        <div class="step active" id="step-1">1</div>
        <div class="step" id="step-2">2</div>
        <div class="step" id="step-3">3</div>
    </div>

    <!-- Main Card -->
    <div class="card shadow mb-4">
        <div class="card-body">

            <!-- Step 1: Select Type -->
            <div id="step-content-1" class="step-content">
                <h4 class="text-center mb-4">Pilih Kategori Pengguna</h4>
                
                <div class="row justify-content-center">
                    <div class="col-md-4 col-sm-6 mb-3">
                        <div class="card type-card text-center" data-type="guru">
                            <div class="card-body">
                                <div class="type-icon">
                                    <i class="fas fa-chalkboard-teacher"></i>
                                </div>
                                <h5 class="card-title">Guru</h5>
                                <p class="card-text">{{ $stats['guru'] ?? 0 }} Guru terdaftar</p>
                                <small class="text-muted">Tenaga Pengajar</small>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-4 col-sm-6 mb-3">
                        <div class="card type-card text-center" data-type="siswa">
                            <div class="card-body">
                                <div class="type-icon">
                                    <i class="fas fa-user-graduate"></i>
                                </div>
                                <h5 class="card-title">Siswa</h5>
                                <p class="card-text">{{ $stats['siswa'] ?? 0 }} Siswa terdaftar</p>
                                <small class="text-muted">Peserta Didik</small>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-4 col-sm-6 mb-3">
                        <div class="card type-card text-center" data-type="staf">
                            <div class="card-body">
                                <div class="type-icon">
                                    <i class="fas fa-users-cog"></i>
                                </div>
                                <h5 class="card-title">Staf</h5>
                                <p class="card-text">{{ $stats['staf'] ?? 0 }} Staf terdaftar</p>
                                <small class="text-muted">Tenaga Kependidikan</small>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="text-center mt-4">
                    <button type="button" class="btn btn-primary btn-lg" id="btn-next-step1" disabled>
                        Lanjut ke Pemilihan Pengguna
                        <i class="fas fa-arrow-right ml-2"></i>
                    </button>
                </div>
            </div>

            <!-- Step 2: Select Users -->
            <div id="step-content-2" class="step-content" style="display: none;">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h4 id="step2-title">Pilih Pengguna</h4>
                    <div>
                        <button type="button" class="btn btn-sm btn-outline-primary" id="btn-select-all">
                            <i class="fas fa-check-square"></i> Pilih Semua
                        </button>
                        <button type="button" class="btn btn-sm btn-outline-secondary" id="btn-deselect-all">
                            <i class="far fa-square"></i> Hapus Semua
                        </button>
                    </div>
                </div>

                <!-- Loading Indicator -->
                <div class="text-center loading-spinner" id="users-loading">
                    <div class="spinner-border text-primary" role="status">
                        <span class="sr-only">Memuat...</span>
                    </div>
                    <p class="mt-2">Memuat data pengguna...</p>
                </div>

                <!-- Users List -->
                <div id="users-container" class="user-list">
                    <!-- Users will be loaded here -->
                </div>

                <div class="text-center mt-4">
                    <button type="button" class="btn btn-secondary mr-2" id="btn-back-step2">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </button>
                    <button type="button" class="btn btn-primary btn-lg" id="btn-next-step2" disabled>
                        Preview QR Codes
                        <i class="fas fa-eye ml-2"></i>
                    </button>
                </div>
            </div>

            <!-- Step 3: Preview and Download -->
            <div id="step-content-3" class="step-content" style="display: none;">
                <h4 class="text-center mb-4">Preview dan Download QR Codes</h4>

                <!-- Preview Loading -->
                <div class="text-center loading-spinner" id="preview-loading">
                    <div class="spinner-border text-primary" role="status">
                        <span class="sr-only">Membuat preview...</span>
                    </div>
                    <p class="mt-2">Membuat preview QR codes...</p>
                </div>

                <!-- Preview Container -->
                <div id="preview-container" style="display: none;">
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle"></i>
                        <strong>QR codes siap untuk diunduh!</strong> 
                        Akan tersimpan dalam format ZIP dengan file SVG individual.
                    </div>

                    <div class="row" id="qr-preview-grid">
                        <!-- QR codes preview will be loaded here -->
                    </div>
                </div>

                <div class="text-center mt-4">
                    <!-- Format Selection -->
                    <div class="row justify-content-center mb-4">
                        <div class="col-md-6">
                            <label class="form-label fw-bold">📄 Format File QR Code:</label>
                            <div class="btn-group w-100" role="group" aria-label="QR Format Selection">
                                <input type="radio" class="btn-check" name="qr-format" id="format-png" value="png" checked>
                                <label class="btn btn-outline-primary" for="format-png">
                                    <i class="fas fa-image"></i> PNG
                                    <small class="d-block text-muted">Recommended</small>
                                </label>

                                <input type="radio" class="btn-check" name="qr-format" id="format-jpg" value="jpg">
                                <label class="btn btn-outline-primary" for="format-jpg">
                                    <i class="fas fa-camera"></i> JPG
                                    <small class="d-block text-muted">Smaller size</small>
                                </label>

                                <input type="radio" class="btn-check" name="qr-format" id="format-svg" value="svg">
                                <label class="btn btn-outline-primary" for="format-svg">
                                    <i class="fas fa-vector-square"></i> SVG
                                    <small class="d-block text-muted">Vector</small>
                                </label>
                            </div>
                        </div>
                    </div>

                    <button type="button" class="btn btn-secondary mr-2" id="btn-back-step3">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </button>
                    <button type="button" class="btn btn-success btn-lg mr-2" id="btn-download-zip" disabled>
                        <i class="fas fa-download"></i> Download ZIP
                    </button>
                    <button type="button" class="btn btn-primary btn-lg mr-2" id="btn-print-qr" disabled onclick="openPrintMenu()">
                        <i class="fas fa-print"></i> Print QR Codes
                    </button>
                    <button type="button" class="btn btn-warning btn-sm" onclick="testPrintMenu()" title="Test print menu dengan data dummy">
                        <i class="fas fa-bug"></i> Test Print
                    </button>
                </div>
            </div>

        </div>
    </div>

</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
$(document).ready(function() {
    console.log('🚀 Bulk QR page loaded');
    console.log('Lembaga ID:', '{{ $lembaga->id }}');
    console.log('Print menu route:', '{{ route("lembaga.gate-attendance.qr-codes.print-menu", $lembaga) }}');
    
    let currentStep = 1;
    let selectedType = null;
    let selectedUsers = [];
    let allUsers = [];
    let selectedFormat = ''; // Add this variable

    // Step navigation
    function showStep(step) {
        $('.step-content').hide();
        $(`#step-content-${step}`).show();
        
        $('.step').removeClass('active completed');
        for(let i = 1; i <= step; i++) {
            if(i === step) {
                $(`#step-${i}`).addClass('active');
            } else if(i < step) {
                $(`#step-${i}`).addClass('completed');
            }
        }
        
        currentStep = step;
    }

    // Step 1: Type selection
    $('.type-card').click(function() {
        $('.type-card').removeClass('active');
        $(this).addClass('active');
        selectedType = $(this).data('type');
        $('#btn-next-step1').prop('disabled', false);
    });

    $('#btn-next-step1').click(function() {
        if(selectedType) {
            loadUsers(selectedType);
            showStep(2);
        }
    });

    // Step 2: User selection
    $('#btn-back-step2').click(function() {
        showStep(1);
    });

    function loadUsers(type) {
        $('#users-loading').addClass('show');
        $('#users-container').empty();
        
        // Update title
        let typeNames = {
            'guru': 'Guru',
            'siswa': 'Siswa', 
            'staf': 'Staf'
        };
        $('#step2-title').text(`Pilih ${typeNames[type]}`);

        $.ajax({
            url: `{{ route('lembaga.gate-attendance.users-by-type', $lembaga) }}`,
            method: 'GET',
            data: { type: type },
            success: function(response) {
                $('#users-loading').removeClass('show');
                
                if(response.success && response.users.length > 0) {
                    allUsers = response.users;
                    displayUsers(response.users);
                } else {
                    $('#users-container').html(`
                        <div class="alert alert-warning text-center">
                            <i class="fas fa-exclamation-triangle"></i>
                            Tidak ada data ${typeNames[type]} yang ditemukan.
                        </div>
                    `);
                }
            },
            error: function() {
                $('#users-loading').removeClass('show');
                $('#users-container').html(`
                    <div class="alert alert-danger text-center">
                        <i class="fas fa-exclamation-circle"></i>
                        Gagal memuat data pengguna. Silakan coba lagi.
                    </div>
                `);
            }
        });
    }

    function displayUsers(users) {
        let html = '';
        users.forEach(function(user) {
            html += `
                <div class="user-item" data-user-id="${user.id}">
                    <div class="d-flex align-items-center">
                        <div class="form-check mr-3">
                            <input class="form-check-input user-checkbox" type="checkbox" value="${user.id}" id="user-${user.id}">
                        </div>
                        <div class="flex-grow-1">
                            <h6 class="mb-1">${user.name}</h6>
                            <small class="text-muted">${user.role}</small>
                        </div>
                    </div>
                </div>
            `;
        });
        $('#users-container').html(html);
        
        // Bind checkbox events
        $('.user-checkbox').change(function() {
            updateSelectedUsers();
            updateUserItemVisual($(this));
        });
        
        // Bind user item click
        $('.user-item').click(function(e) {
            if(e.target.type !== 'checkbox') {
                let checkbox = $(this).find('.user-checkbox');
                checkbox.prop('checked', !checkbox.prop('checked')).trigger('change');
            }
        });
    }

    function updateUserItemVisual(checkbox) {
        let userItem = checkbox.closest('.user-item');
        if(checkbox.is(':checked')) {
            userItem.addClass('selected');
        } else {
            userItem.removeClass('selected');
        }
    }

    function updateSelectedUsers() {
        selectedUsers = [];
        $('.user-checkbox:checked').each(function() {
            selectedUsers.push($(this).val());
        });
        
        $('#btn-next-step2').prop('disabled', selectedUsers.length === 0);
    }

    // Select/Deselect all buttons
    $('#btn-select-all').click(function() {
        $('.user-checkbox').prop('checked', true).trigger('change');
    });

    $('#btn-deselect-all').click(function() {
        $('.user-checkbox').prop('checked', false).trigger('change');
    });

    $('#btn-next-step2').click(function() {
        if(selectedUsers.length > 0) {
            previewQRCodes();
            showStep(3);
        }
    });

    // Step 3: Preview and download
    $('#btn-back-step3').click(function() {
        showStep(2);
    });

    function previewQRCodes() {
        // Update global selectedFormat variable
        selectedFormat = $('input[name="qr-format"]:checked').val() || 'png';
        
        $('#preview-loading').addClass('show');
        $('#preview-container').hide();
        
        console.log('Preview QR with format:', selectedFormat);
        
        $.ajax({
            url: `{{ route('lembaga.gate-attendance.qr-codes.preview', $lembaga) }}`,
            method: 'POST',
            data: {
                type: selectedType,
                user_ids: selectedUsers,
                format: selectedFormat,
                _token: '{{ csrf_token() }}'
            },
            success: function(response) {
                $('#preview-loading').removeClass('show');
                
                if(response.success && response.qr_codes.length > 0) {
                    displayQRPreview(response.qr_codes);
                    $('#btn-download-zip').prop('disabled', false);
                    $('#btn-print-qr').prop('disabled', false);
                } else {
                    $('#preview-container').html(`
                        <div class="alert alert-danger text-center">
                            <i class="fas fa-exclamation-circle"></i>
                            Gagal membuat preview QR codes.
                        </div>
                    `).show();
                }
            },
            error: function() {
                $('#preview-loading').removeClass('show');
                $('#preview-container').html(`
                    <div class="alert alert-danger text-center">
                        <i class="fas fa-exclamation-circle"></i>
                        Gagal membuat preview QR codes. Silakan coba lagi.
                    </div>
                `).show();
            }
        });
    }

    function displayQRPreview(qrCodes) {
        let html = '';
        qrCodes.forEach(function(item) {
            const userName = item.user?.name || 'Unnamed User';
            const userNumber = item.user?.number || item.user?.nis || item.user?.nip || '---';
            
            html += `
                <div class="col-md-3 col-sm-4 col-6 mb-3">
                    <div class="card text-center">
                        <div class="card-body">
                            <img src="${item.qr_code}" alt="QR Code" class="qr-preview mb-2">
                            <h6 class="card-title small">${userName}</h6>
                            <small class="text-muted">${userNumber}</small>
                        </div>
                    </div>
                </div>
            `;
        });
        
        $('#qr-preview-grid').html(html);
        $('#preview-container').show();
    }

    // Download ZIP
    $('#btn-download-zip').click(function() {
        let $btn = $(this);
        let originalText = $btn.html();
        
        // Get selected format and update global variable
        selectedFormat = $('input[name="qr-format"]:checked').val() || 'png';
        
        $btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Preparing ' + selectedFormat.toUpperCase() + '...');
        
        // Create form for download
        let form = $('<form>', {
            method: 'GET',
            action: `{{ route('lembaga.gate-attendance.qr-codes.bulk-download', $lembaga) }}`
        });
        
        form.append($('<input>', { type: 'hidden', name: 'type', value: selectedType }));
        form.append($('<input>', { type: 'hidden', name: 'format', value: selectedFormat }));
        selectedUsers.forEach(function(userId) {
            form.append($('<input>', { type: 'hidden', name: 'user_ids[]', value: userId }));
        });
        
        form.appendTo('body').submit().remove();
        
        // Reset button after delay
        setTimeout(function() {
            $btn.prop('disabled', false).html(originalText);
        }, 2000);
    });

    // Print QR Codes function
    window.openPrintMenu = function() {
        console.log('Print menu function called');
        console.log('Selected users:', selectedUsers);
        console.log('Selected format:', selectedFormat);
        console.log('Selected type:', selectedType);
        
        // Validate that we have data to print
        if (!selectedUsers || selectedUsers.length === 0) {
            Swal.fire({
                title: 'Tidak Ada Data!',
                text: 'Pilih users dan generate preview QR codes terlebih dahulu.',
                icon: 'error',
                confirmButtonText: 'OK'
            });
            return;
        }
        
        if (!selectedFormat) {
            Swal.fire({
                title: 'Format Belum Dipilih!',
                text: 'Pilih format QR code terlebih dahulu.',
                icon: 'error',
                confirmButtonText: 'OK'
            });
            return;
        }
        
        // Get QR codes from the preview that was already generated
        const qrCodesFromPreview = [];
        $('#qr-preview-grid .card').each(function() {
            const $card = $(this);
            const qrImageSrc = $card.find('.qr-preview').attr('src');
            const userName = $card.find('.card-title').text();
            const userNumber = $card.find('.text-muted').text(); // This is the number, not role
            
            qrCodesFromPreview.push({
                qr_code: qrImageSrc,
                user: {
                    name: userName,
                    number: userNumber // Use number instead of role
                }
            });
        });
        
        console.log('QR Codes from preview:', qrCodesFromPreview);
        
        // Store current QR data for print menu
        const qrData = {
            qr_codes: qrCodesFromPreview,
            selectedFormat: selectedFormat,
            selectedType: selectedType,
            lembagaId: '{{ $lembaga->id }}',
            lembagaNama: '{{ $lembaga->nama }}',
            timestamp: new Date().toISOString(),
            source: 'bulk_qr_laravel'
        };
        
        console.log('QR Data to print:', qrData);
        
        // Save to localStorage for print menu
        localStorage.setItem('qrPrintData', JSON.stringify(qrData));
        
        // Verify data was stored
        const storedData = localStorage.getItem('qrPrintData');
        console.log('Stored data verification:', storedData);
        
        // Open print menu in new tab
        const printUrl = '{{ route("lembaga.gate-attendance.qr-codes.print-menu", $lembaga) }}';
        console.log('Opening print URL:', printUrl);
        
        // Instead of opening new tab, show direct print modal
        showDirectPrintModal(qrData);
        
        /*
        const printWindow = window.open(printUrl, '_blank');
        
        if (printWindow) {
            // Show success notification
            Swal.fire({
                title: 'Print Menu Dibuka!',
                text: `Print menu telah dibuka dengan ${selectedUsers.length} QR codes. Pilih opsi print yang diinginkan.`,
                icon: 'success',
                timer: 4000,
                showConfirmButton: false,
                toast: true,
                position: 'top-end'
            });
        } else {
            // Handle popup blocker
            Swal.fire({
                title: 'Pop-up Diblokir!',
                text: 'Browser memblokir pop-up. Silakan allow pop-ups untuk domain ini dan coba lagi.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Coba Lagi',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.open(printUrl, '_blank');
                }
            });
        }
        */
    };
    
    // Test print menu function (for debugging)
    window.testPrintMenu = function() {
        console.log('Test print menu function called');
        
        // Create dummy data for testing
        const testData = {
            selectedUsers: [
                { id: 1001, name: 'Test User 1', type: 'siswa' },
                { id: 1002, name: 'Test User 2', type: 'guru' },
                { id: 1003, name: 'Test User 3', type: 'staff' }
            ],
            selectedFormat: 'png',
            selectedType: 'mixed',
            lembagaId: '{{ $lembaga->id }}',
            lembagaNama: '{{ $lembaga->nama }}',
            timestamp: new Date().toISOString(),
            source: 'test_data'
        };
        
        console.log('Test data:', testData);
        
        // Store test data
        localStorage.setItem('qrPrintData', JSON.stringify(testData));
        
        // Open print menu
        const printUrl = '{{ route("lembaga.gate-attendance.qr-codes.print-menu", $lembaga) }}';
        console.log('Opening test print URL:', printUrl);
        
        const printWindow = window.open(printUrl, '_blank');
        
        if (printWindow) {
            Swal.fire({
                title: 'Test Print Menu Dibuka!',
                text: 'Print menu dibuka dengan data test. Ini untuk debugging purposes.',
                icon: 'info',
                timer: 3000,
                showConfirmButton: false,
                toast: true,
                position: 'top-end'
            });
        } else {
            alert('Pop-up diblokir! Allow pop-ups untuk test print menu.');
        }
    };
    
    // Direct Print Modal Function
    window.showDirectPrintModal = function(qrData) {
        console.log('=== SHOWING DIRECT PRINT MODAL ===');
        console.log('QR Data received:', qrData);
        
        // Create and show SweetAlert2 print modal
        Swal.fire({
            title: '🖨️ Print QR Codes',
            html: `
                <div style="text-align: left;">
                    <p><strong>Data yang akan dicetak:</strong></p>
                    <ul>
                        <li><strong>Jumlah QR Code:</strong> ${qrData.qr_codes?.length || 0}</li>
                        <li><strong>Format:</strong> ${qrData.selectedFormat?.toUpperCase() || 'Unknown'}</li>
                        <li><strong>Tipe:</strong> ${qrData.selectedType || 'Unknown'}</li>
                        <li><strong>Lembaga:</strong> ${qrData.lembagaNama || 'Unknown'}</li>
                    </ul>
                    <hr>
                    <p><strong>Pilih opsi print:</strong></p>
                    <div style="display: flex; flex-direction: column; gap: 10px;">
                        <button type="button" class="btn btn-success btn-sm" onclick="directPrint('cards')">
                            <i class="fas fa-id-card"></i> Print Card Layout
                        </button>
                        <button type="button" class="btn btn-primary btn-sm" onclick="directPrint('grid')">
                            <i class="fas fa-th"></i> Print Grid Layout  
                        </button>
                        <button type="button" class="btn btn-info btn-sm" onclick="directPrint('list')">
                            <i class="fas fa-list"></i> Print List Layout
                        </button>
                    </div>
                </div>
            `,
            showCancelButton: true,
            showConfirmButton: false,
            cancelButtonText: 'Tutup',
            width: '500px',
            customClass: {
                htmlContainer: 'text-left'
            }
        });
        
        // Store data globally for print functions
        window.currentPrintData = qrData;
    };
    
    // Direct Print Functions
    window.directPrint = function(layout) {
        console.log('=== DIRECT PRINT FUNCTION ===');
        console.log('Layout:', layout);
        console.log('Print data:', window.currentPrintData);
        
        if (!window.currentPrintData) {
            Swal.fire('Error', 'Data QR tidak ditemukan!', 'error');
            return;
        }
        
        // Generate print content
        const printContent = generatePrintContent(window.currentPrintData, layout);
        
        // Create print window
        const printWindow = window.open('', '_blank');
        printWindow.document.write(printContent);
        printWindow.document.close();
        
        // Close current modal
        Swal.close();
        
        // Trigger print dialog after content loads
        printWindow.onload = function() {
            setTimeout(() => {
                printWindow.print();
                // Close print window after printing (optional)
                // printWindow.close();
            }, 500);
        };
        
        // Show success message
        Swal.fire({
            title: 'Print Berhasil!',
            text: `Print dialog telah dibuka dengan layout ${layout}.`,
            icon: 'success',
            timer: 3000,
            toast: true,
            position: 'top-end',
            showConfirmButton: false
        });
    };
    
    // Helper function to capitalize first letter
    function ucfirst(string) {
        return string.charAt(0).toUpperCase() + string.slice(1);
    }
    
    // Generate Print Content Function
    window.generatePrintContent = function(data, layout) {
        console.log('=== GENERATING PRINT CONTENT ===');
        console.log('Data:', data);
        console.log('Layout:', layout);
        
        const qrCodes = data.qr_codes || [];
        const format = data.selectedFormat || 'png';
        const lembaga = data.lembagaNama || 'Lembaga';
        
        let html = `
            <!DOCTYPE html>
            <html>
            <head>
                <title>Print QR Codes - ${lembaga}</title>
                <style>
                    body { font-family: Arial, sans-serif; margin: 20px; }
                    h1 { text-align: center; margin-bottom: 30px; }
                    .print-header { text-align: center; margin-bottom: 20px; }
                    .qr-grid { display: grid; gap: 15px; }
                    .qr-card { border: 1px solid #ddd; padding: 15px; text-align: center; }
                    .qr-code { width: 150px; height: 150px; margin: 0 auto 10px; }
                    @media print {
                        body { margin: 10px; }
                        .qr-card { break-inside: avoid; }
                    }
        `;
        
        // Layout specific styles
        if (layout === 'cards') {
            html += `
                    .qr-grid { grid-template-columns: repeat(2, 1fr); }
                    .qr-card { padding: 20px; border-radius: 8px; }
            `;
        } else if (layout === 'grid') {
            html += `
                    .qr-grid { grid-template-columns: repeat(4, 1fr); }
                    .qr-card { padding: 10px; }
                    .qr-code { width: 100px; height: 100px; }
            `;
        } else { // list
            html += `
                    .qr-grid { grid-template-columns: 1fr; }
                    .qr-card { display: flex; align-items: center; padding: 10px; }
                    .qr-code { width: 80px; height: 80px; margin-right: 15px; }
            `;
        }
        
        html += `
                </style>
            </head>
            <body>
                <div class="print-header">
                    <h1>QR Codes - ${lembaga}</h1>
                    <p>Generated on: ${new Date().toLocaleDateString('id-ID')}</p>
                    <p>Total QR Codes: ${qrCodes.length} | Format: ${format.toUpperCase()}</p>
                </div>
                <div class="qr-grid">
        `;
        
        // Generate QR cards
        qrCodes.forEach((item, index) => {
            const qrCodeUrl = item.qr_code || '#';
            const userName = item.user?.name || 'Unnamed User';
            const userNumber = item.user?.number || item.user?.nis || item.user?.nip || '---';
            
            html += `
                <div class="qr-card">
                    <img src="${qrCodeUrl}" alt="QR Code ${userName}" class="qr-code" onerror="this.alt='QR Code Error'" />
                    <div>
                        <strong>${userName}</strong><br>
                        <small class="text-muted">${userNumber}</small>
                    </div>
                </div>
            `;
        });
        
        html += `
                </div>
            </body>
            </html>
        `;
        
        return html;
    };
});
</script>
@endpush
