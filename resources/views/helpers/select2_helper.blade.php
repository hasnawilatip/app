<?php

// Helper file untuk menginisialisasi Select2 secara manual
// Hanya untuk dropdown dengan data banyak yang memerlukan search functionality

?>

<script>
// Manual Select2 initialization function - Hanya untuk dropdown dengan data banyak
function initializeSelect2(selector, options = {}) {
    const $element = $(selector);
    
    if ($element.length === 0) {
        console.log(`⚠️ Element not found: ${selector}`);
        return;
    }
    
    // Check if element already has Select2
    if ($element.hasClass('select2-hidden-accessible')) {
        console.log(`ℹ️ Select2 already initialized on: ${selector}`);
        return;
    }
    
    // Default Select2 configuration
    const defaultConfig = {
        theme: 'bootstrap4',
        width: '100%',
        placeholder: $element.attr('placeholder') || 'Pilih...',
        allowClear: $element.attr('data-allow-clear') === 'true' || $element.find('option[value=""]').length > 0,
        language: {
            noResults: function() {
                return "Tidak ada data ditemukan";
            },
            searching: function() {
                return "Mencari...";
            },
            loadingMore: function() {
                return "Memuat data...";
            }
        }
    };
    
    // Merge with custom options
    const config = { ...defaultConfig, ...options };
    
    // Handle search functionality
    if ($element.attr('data-search') !== 'false') {
        config.minimumResultsForSearch = 0;
    } else {
        config.minimumResultsForSearch = Infinity;
    }
    
    try {
        $element.select2(config);
        console.log(`✅ Select2 initialized manually on: ${selector}`);
    } catch (e) {
        console.log(`❌ Failed to initialize Select2 on ${selector}:`, e.message);
    }
}

// Function untuk destroy Select2
function destroySelect2(selector) {
    const $element = $(selector);
    
    if ($element.length === 0) {
        console.log(`⚠️ Element not found: ${selector}`);
        return;
    }
    
    if ($element.hasClass('select2-hidden-accessible')) {
        try {
            $element.select2('destroy');
            console.log(`✅ Select2 destroyed on: ${selector}`);
        } catch (e) {
            console.log(`❌ Failed to destroy Select2 on ${selector}:`, e.message);
        }
    } else {
        console.log(`ℹ️ No Select2 to destroy on: ${selector}`);
    }
}

// Examples of when to use Select2:
// 
// 1. Dropdown siswa (banyak data):
//    initializeSelect2('#select_siswa', { minimumResultsForSearch: 0 });
//
// 2. Dropdown kelas (data sedang):
//    initializeSelect2('#select_kelas');
//
// 3. Dropdown provinsi/kabupaten (banyak data):
//    initializeSelect2('#select_provinsi', { 
//        minimumResultsForSearch: 0,
//        ajax: { /* ajax config */ }
//    });
//
// DON'T use Select2 for:
// - Simple status dropdowns (aktif/non-aktif)
// - Yes/No dropdowns
// - Small data sets (< 10 options)
// - Dropdowns in modal forms that cause conflicts
</script>

<?php
// PHP helper untuk menentukan apakah dropdown perlu Select2
function needsSelect2($dataCount, $searchable = false) {
    // Gunakan Select2 jika:
    // - Data lebih dari 10 items, ATAU
    // - Explicitly marked as searchable
    return $dataCount > 10 || $searchable;
}

// Generate Select2 attributes untuk blade template
function select2Attributes($needsSelect2, $placeholder = 'Pilih...', $searchable = true) {
    if (!$needsSelect2) {
        return [
            'class' => 'form-control',
            'style' => 'appearance: menulist; -webkit-appearance: menulist; -moz-appearance: menulist;'
        ];
    }
    
    return [
        'class' => 'form-control select2-manual',
        'data-placeholder' => $placeholder,
        'data-search' => $searchable ? 'true' : 'false'
    ];
}
?>
