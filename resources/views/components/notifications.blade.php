@if($errors->any() || session('validation_error') || session('error') || session('success'))
<div id="notification-container" class="position-fixed" style="top: 20px; right: 20px; z-index: 9999; max-width: 400px;">
    
    {{-- Success notification --}}
    @if(session('success'))
    <div class="alert alert-success alert-dismissible mb-2 notification-toast" role="alert">
        <div class="d-flex">
            <div class="me-2">
                <i class="bx bx-check-circle fs-4"></i>
            </div>
            <div class="flex-grow-1">
                <h6 class="mb-1">Berhasil!</h6>
                <p class="mb-0">{{ session('success') }}</p>
            </div>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    {{-- Error notification --}}
    @if(session('error'))
    <div class="alert alert-danger alert-dismissible mb-2 notification-toast" role="alert">
        <div class="d-flex">
            <div class="me-2">
                <i class="bx bx-error-circle fs-4"></i>
            </div>
            <div class="flex-grow-1">
                <h6 class="mb-1">Terjadi Kesalahan!</h6>
                <p class="mb-0">{{ session('error') }}</p>
            </div>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    {{-- Validation error notification --}}
    @if(session('validation_error'))
    <div class="alert alert-warning alert-dismissible mb-2 notification-toast" role="alert">
        <div class="d-flex">
            <div class="me-2">
                <i class="bx bx-error-circle fs-4"></i>
            </div>
            <div class="flex-grow-1">
                <h6 class="mb-1">Form Belum Lengkap!</h6>
                <p class="mb-0">{{ session('validation_error') }}</p>
            </div>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    {{-- Multiple validation errors --}}
    @if($errors->any() && !session('validation_error'))
    <div class="alert alert-danger alert-dismissible mb-2 notification-toast" role="alert">
        <div class="d-flex">
            <div class="me-2">
                <i class="bx bx-error-circle fs-4"></i>
            </div>
            <div class="flex-grow-1">
                <h6 class="mb-1">Kesalahan Validasi!</h6>
                <div class="mb-0">
                    @if($errors->count() == 1)
                        <p class="mb-0">{{ $errors->first() }}</p>
                    @else
                        <p class="mb-1">{{ $errors->count() }} field perlu diperbaiki:</p>
                        <ul class="mb-0 ps-3">
                            @foreach($errors->all() as $error)
                                <li><small>{{ $error }}</small></li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            </div>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Auto-hide notifications after 8 seconds
    const notifications = document.querySelectorAll('.notification-toast');
    notifications.forEach(function(notification) {
        // Add slide-in animation
        notification.style.transform = 'translateX(100%)';
        notification.style.transition = 'transform 0.3s ease-in-out, opacity 0.3s ease-in-out';
        
        setTimeout(function() {
            notification.style.transform = 'translateX(0)';
        }, 100);
        
        // Auto-hide after 8 seconds (except error notifications)
        if (!notification.classList.contains('alert-danger')) {
            setTimeout(function() {
                notification.style.opacity = '0';
                notification.style.transform = 'translateX(100%)';
                setTimeout(function() {
                    if (notification.parentNode) {
                        notification.remove();
                    }
                }, 300);
            }, 8000);
        }
    });
    
    // Add click to dismiss functionality
    notifications.forEach(function(notification) {
        notification.addEventListener('click', function(e) {
            if (!e.target.closest('.btn-close')) {
                const alert = bootstrap.Alert.getOrCreateInstance(this);
                alert.close();
            }
        });
    });
});
</script>

<style>
.notification-toast {
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    border: none;
    border-radius: 8px;
}

.notification-toast .alert-success {
    background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
    border-left: 4px solid #20c997;
}

.notification-toast .alert-danger {
    background: linear-gradient(135deg, #dc3545 0%, #fd7e14 100%);
    border-left: 4px solid #dc3545;
}

.notification-toast .alert-warning {
    background: linear-gradient(135deg, #ffc107 0%, #fd7e14 100%);
    border-left: 4px solid #ffc107;
}

@media (max-width: 576px) {
    #notification-container {
        left: 10px;
        right: 10px;
        max-width: none;
    }
}
</style>
@endif
