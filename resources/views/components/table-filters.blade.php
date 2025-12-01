@props([
    'filters' => [],
    'sorts' => [],
    'searchPlaceholder' => 'Cari data...',
    'showExport' => true,
    'exportRoutes' => []
])

<div class="card mb-3">
    <div class="card-body">
        <div class="row g-3">
            <!-- Search Input -->
            <div class="col-md-4">
                <div class="input-group">
                    <span class="input-group-text">
                        <i class="bx bx-search"></i>
                    </span>
                    <input type="text" 
                           class="form-control" 
                           name="search" 
                           placeholder="{{ $searchPlaceholder }}"
                           value="{{ request('search') }}"
                           id="searchInput">
                </div>
            </div>

            <!-- Sort By -->
            <div class="col-md-3">
                <select class="form-select" name="sort_by" id="sortBy">
                    <option value="">Urutkan berdasarkan...</option>
                    @foreach($sorts as $key => $label)
                        <option value="{{ $key }}" {{ request('sort_by') == $key ? 'selected' : '' }}>
                            {{ $label }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Sort Direction -->
            <div class="col-md-2">
                <select class="form-select" name="sort_direction" id="sortDirection">
                    <option value="asc" {{ request('sort_direction') == 'asc' ? 'selected' : '' }}>A-Z</option>
                    <option value="desc" {{ request('sort_direction') == 'desc' ? 'selected' : '' }}>Z-A</option>
                </select>
            </div>

            <!-- Additional Filters -->
            @if(!empty($filters))
                @foreach($filters as $filter)
                    <div class="col-md-3">
                        @if($filter['type'] == 'select')
                            <select class="form-select" name="{{ $filter['name'] }}" id="{{ $filter['name'] }}">
                                <option value="">{{ $filter['placeholder'] ?? 'Semua' }}</option>
                                @foreach($filter['options'] as $value => $label)
                                    <option value="{{ $value }}" {{ request($filter['name']) == $value ? 'selected' : '' }}>
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                        @elseif($filter['type'] == 'date')
                            <input type="date" 
                                   class="form-control" 
                                   name="{{ $filter['name'] }}" 
                                   value="{{ request($filter['name']) }}"
                                   placeholder="{{ $filter['placeholder'] ?? '' }}">
                        @elseif($filter['type'] == 'number')
                            <input type="number" 
                                   class="form-control" 
                                   name="{{ $filter['name'] }}" 
                                   value="{{ request($filter['name']) }}"
                                   placeholder="{{ $filter['placeholder'] ?? '' }}">
                        @endif
                    </div>
                @endforeach
            @endif

            <!-- Action Buttons -->
            <div class="col-md-12">
                <div class="d-flex gap-2 flex-wrap">
                    <button type="button" class="btn btn-primary" id="applyFilters">
                        <i class="bx bx-filter-alt me-1"></i>
                        Terapkan Filter
                    </button>
                    <button type="button" class="btn btn-outline-secondary" id="clearFilters">
                        <i class="bx bx-x me-1"></i>
                        Reset Filter
                    </button>
                    
                    @if($showExport && !empty($exportRoutes))
                        <div class="dropdown">
                            <button class="btn btn-outline-success dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                <i class="bx bx-export me-1"></i>
                                Export
                            </button>
                            <ul class="dropdown-menu">
                                @foreach($exportRoutes as $format => $route)
                                    <li>
                                        <a class="dropdown-item export-btn" href="#" data-format="{{ $format }}" data-route="{{ $route }}">
                                            <i class="bx bx-file me-2"></i>
                                            Export {{ strtoupper($format) }}
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <!-- Entries per page -->
                    <div class="d-flex align-items-center">
                        <label class="me-2 text-nowrap">Tampilkan:</label>
                        <select class="form-select form-select-sm" name="per_page" id="perPage" style="width: auto;">
                            <option value="10" {{ request('per_page') == 10 ? 'selected' : '' }}>10</option>
                            <option value="25" {{ request('per_page') == 25 ? 'selected' : '' }}>25</option>
                            <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>50</option>
                            <option value="100" {{ request('per_page') == 100 ? 'selected' : '' }}>100</option>
                        </select>
                        <span class="ms-2 text-nowrap">data per halaman</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Apply filters
    document.getElementById('applyFilters').addEventListener('click', function() {
        applyFilters();
    });

    // Clear filters
    document.getElementById('clearFilters').addEventListener('click', function() {
        clearAllFilters();
    });

    // Auto-apply on change for some inputs
    ['sortBy', 'sortDirection', 'perPage'].forEach(function(id) {
        const element = document.getElementById(id);
        if (element) {
            element.addEventListener('change', function() {
                applyFilters();
            });
        }
    });

    // Search on Enter key
    document.getElementById('searchInput').addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            applyFilters();
        }
    });

    // Export functionality
    document.querySelectorAll('.export-btn').forEach(function(btn) {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const format = this.dataset.format;
            const route = this.dataset.route;
            const params = getCurrentFilterParams();
            
            const url = new URL(route, window.location.origin);
            Object.keys(params).forEach(key => {
                if (params[key]) {
                    url.searchParams.append(key, params[key]);
                }
            });
            
            window.open(url.toString(), '_blank');
        });
    });

    function applyFilters() {
        const params = getCurrentFilterParams();
        const url = new URL(window.location.href);
        
        // Clear existing parameters
        url.search = '';
        
        // Add new parameters
        Object.keys(params).forEach(key => {
            if (params[key]) {
                url.searchParams.append(key, params[key]);
            }
        });
        
        window.location.href = url.toString();
    }

    function clearAllFilters() {
        const url = new URL(window.location.href);
        url.search = '';
        window.location.href = url.toString();
    }

    function getCurrentFilterParams() {
        const params = {};
        
        // Get all form inputs
        const inputs = document.querySelectorAll('input[name], select[name]');
        inputs.forEach(function(input) {
            if (input.value && input.value.trim() !== '') {
                params[input.name] = input.value;
            }
        });
        
        return params;
    }
});
</script>
