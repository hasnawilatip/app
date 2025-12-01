# Implementasi Filter Tabel Advanced

## 📋 Deskripsi
Sistem filter tabel yang komprehensif untuk mengelola data dengan fitur:
- Pencarian multi-kolom
- Filter dropdown dan date range  
- Sorting multi-directional
- Pagination fleksibel
- Export data (CSV/Excel)
- URL parameter preservation
- Reset filter one-click

## 🏗️ Komponen Utama

### 1. Table Filter Component (`resources/views/components/table-filters.blade.php`)
Komponen Blade yang dapat digunakan kembali untuk semua tabel.

**Penggunaan:**
```blade
<x-table-filters 
    :filters="$filters" 
    :sorts="$sorts" 
    search-placeholder="Cari nama, email..." 
    :show-export="true"
    :export-routes="$exportRoutes"
/>
```

**Parameter:**
- `filters`: Array filter (select, date, text)
- `sorts`: Array opsi sorting
- `search-placeholder`: Placeholder input pencarian
- `show-export`: Boolean show/hide export
- `export-routes`: Array route export per format

### 2. HasTableFilters Trait (`app/Traits/HasTableFilters.php`)
Trait untuk controller yang menyediakan method filtering dan export.

**Method Utama:**
- `applyTableFilters()`: Terapkan filter ke query
- `getPaginatedResults()`: Hasil dengan pagination
- `exportData()`: Export ke berbagai format

### 3. Controller Implementation
Update controller dengan trait dan konfigurasi filter.

**Contoh di SiswaController:**
```php
use HasTableFilters;

public function index(Lembaga $lembaga, Request $request)
{
    $query = $lembaga->siswa()->with(['kelasRelation']);

    $filterConfig = [
        'searchable_columns' => ['nama', 'nis', 'nisn'],
        'sortable_columns' => ['nama', 'nis', 'tanggal_masuk'],
        'filterable_columns' => [
            'kelas_id' => ['type' => 'exact'],
            'jenis_kelamin' => ['type' => 'exact'],
            'date_from' => ['type' => 'date_range', 'column' => 'tanggal_masuk']
        ],
        'default_sort' => 'nama',
        'default_direction' => 'asc'
    ];

    $query = $this->applyTableFilters($query, $request, $filterConfig);
    $siswa = $this->getPaginatedResults($query, $request, $filterConfig);
    
    // Return view dengan data filters, sorts, exportRoutes
}
```

## 🔧 Konfigurasi Filter

### Filter Types
```php
'filterable_columns' => [
    'exact_field' => ['type' => 'exact'],                    // Exact match
    'text_field' => ['type' => 'like'],                      // LIKE search
    'date_from' => ['type' => 'date_range', 'column' => 'created_at'],
    'status' => ['type' => 'in'],                            // IN array
    'relation_field' => [
        'type' => 'relationship',
        'relation' => 'kelas',
        'column' => 'nama_kelas'
    ]
]
```

### View Filter Configuration
```php
$filters = [
    [
        'name' => 'kelas_id',
        'type' => 'select',
        'placeholder' => 'Semua Kelas',
        'options' => $kelasList  // [id => nama]
    ],
    [
        'name' => 'date_from',
        'type' => 'date',
        'placeholder' => 'Tanggal Dari'
    ]
];
```

## 📊 Export Functionality

### Route Configuration
```php
Route::get('siswa/export/{format?}', [SiswaController::class, 'export'])->name('siswa.export');
```

### Controller Export Method
```php
public function export($lembaga, Request $request)
{
    $query = $lembaga->siswa();
    $query = $this->applyTableFilters($query, $request, $filterConfig);
    
    $format = $request->get('format', 'csv');
    $filename = "data_siswa_" . date('Y-m-d_H-i-s');
    
    return $this->exportData($query, $format, $filename);
}
```

## 🎯 URL Parameters
Filter menggunakan URL parameters yang dapat dibookmark:
```
/lembaga/1/siswa?search=ahmad&kelas_id=1&sort_by=nama&sort_direction=asc&per_page=25
```

## 🚀 Implementasi untuk Tabel Baru

### 1. Update Controller
```php
// Tambahkan trait
use HasTableFilters;

// Update method index
public function index($lembaga, Request $request)
{
    // Setup query dan filter config
    // Apply filters
    // Return view dengan data yang diperlukan
}

// Tambahkan method export
public function export($lembaga, Request $request) { ... }
```

### 2. Update View
```blade
<!-- Ganti section filter lama dengan -->
<x-table-filters 
    :filters="$filters" 
    :sorts="$sorts" 
    search-placeholder="Cari data..." 
    :show-export="true"
    :export-routes="$exportRoutes"
/>
```

### 3. Update Routes
```php
Route::get('table/export/{format?}', [Controller::class, 'export'])->name('table.export');
```

## ✨ Fitur Khusus

### 1. Auto-apply Filters
Filter tertentu (sort, per_page) langsung diterapkan saat berubah.

### 2. Loading States
Indikator loading saat export dan pencarian.

### 3. Error Handling
Pesan error yang informatif untuk setiap operasi.

### 4. Responsive Design
Filter responsive untuk mobile dan desktop.

### 5. URL Preservation
Filter dipertahankan saat navigasi dan refresh.

## 📱 Mobile Optimization
- Filter kolapsibel pada mobile
- Touch-friendly controls
- Optimized dropdown spacing

## 🔍 Pencarian Advanced
- Multi-column search dengan OR logic
- Relationship column search support
- Exact match vs LIKE search options

## 💾 Export Options
- CSV dengan UTF-8 BOM support
- Filtered data export
- Custom filename generation
- Extensible untuk format lain (Excel, PDF)

## ⚡ Performance Tips
- Index kolom yang sering difilter
- Limit jumlah hasil export
- Cache filter options jika diperlukan
- Optimize query dengan proper joins

## 🎉 Status Implementation
✅ **Completed:**
- Table Filter Component
- HasTableFilters Trait  
- SiswaController Integration
- GuruController Integration
- Export Functionality
- Global Search Integration

🔄 **In Progress:**
- KelasController Integration
- Additional Table Controllers

📋 **Next Steps:**
- Test semua filter functionality
- Optimize performance queries
- Add Excel/PDF export support
- Implement filter presets
