@endsection

@section('scripts')
<script>
    function selectAllTahunSimple() {
        console.log('selectAllTahunSimple called');
        var checkboxes = document.querySelectorAll('input[name="tahun_ajaran_ids[]"]');
        console.log('Found ' + checkboxes.length + ' tahun ajaran checkboxes');
        
        for (var i = 0; i < checkboxes.length; i++) {
            checkboxes[i].checked = true;
        }
        
        // Clear individual student selection
        var siswaSelect = document.getElementById('siswa_id');
        if (siswaSelect) {
            siswaSelect.value = '';
        }
        
        alert('Berhasil memilih semua tahun ajaran! (' + checkboxes.length + ' items)');
    }
    
    function clearAllSelectionsSimple() {
        console.log('clearAllSelectionsSimple called');
        var checkboxes = document.querySelectorAll('input[name="tahun_ajaran_ids[]"], input[name="kelas_ids[]"]');
        console.log('Found ' + checkboxes.length + ' checkboxes to clear');
        
        for (var i = 0; i < checkboxes.length; i++) {
            checkboxes[i].checked = false;
        }
        
        // Clear individual student selection
        var siswaSelect = document.getElementById('siswa_id');
        if (siswaSelect) {
            siswaSelect.value = '';
        }
        
        alert('Berhasil menghapus semua pilihan! (' + checkboxes.length + ' items cleared)');
    }

    // Form validation
    document.addEventListener('DOMContentLoaded', function() {
        const form = document.getElementById('tagihan-form');
        if (form) {
            form.addEventListener('submit', function(e) {
                const siswaSelected = document.getElementById('siswa_id').value !== '';
                const tahunSelected = document.querySelectorAll('input[name="tahun_ajaran_ids[]"]:checked').length > 0;
                const kelasSelected = document.querySelectorAll('input[name="kelas_ids[]"]:checked').length > 0;
                const biayaSelected = document.querySelectorAll('input[name="jenis_biaya_ids[]"]:checked').length > 0;

                if (!siswaSelected && !tahunSelected && !kelasSelected) {
                    e.preventDefault();
                    alert('Silakan pilih siswa atau pilih kriteria untuk generasi masal (tahun ajaran/kelas).');
                    return false;
                }

                if (!biayaSelected) {
                    e.preventDefault();
                    alert('Silakan pilih minimal satu jenis biaya.');
                    return false;
                }
            });
        }
        
        console.log('Page loaded and functions are ready!');
    });
</script>
@endsection
