 <!DOCTYPE html>
<html
  lang="en"
  class="light-style layout-menu-fixed layout-navbar-fixed"
  dir="ltr"
  data-theme="theme-default"
  data-assets-path="../assets/"
  data-template="vertical-menu-template-free"
>
  <head>
    <meta charset="utf-8" />
    <meta
      name="viewport"
      content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0"
    />

    <title>{{ config('app.name', 'Aplikasi Managemen Madrasah') }} - {{ $lembaga->nama ?? 'Lembaga' }}</title>

    <meta name="description" content="" />
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Favicon -->
    @if(file_exists(public_path('storage/logo.png')))
      <link rel="icon" type="image/png" href="{{ asset('storage/logo.png') }}" />
    @else
      <link rel="icon" type="image/x-icon" href="{{ asset('sneat') }}/assets/img/favicon/favicon.ico" />
    @endif

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Public+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&display=swap"
      rel="stylesheet"
    />

    <!-- Icons. Uncomment required icon fonts -->
    <link rel="stylesheet" href="{{ asset('sneat') }}/assets/vendor/fonts/boxicons.css" />

    <!-- Core CSS -->
    <link rel="stylesheet" href="{{ asset('sneat') }}/assets/vendor/css/core.css" class="template-customizer-core-css" />
    <link rel="stylesheet" href="{{ asset('sneat') }}/assets/vendor/css/theme-default.css" class="template-customizer-theme-css" />
    <link rel="stylesheet" href="{{ asset('sneat') }}/assets/css/demo.css" />

    <!-- Vendors CSS -->
    <link rel="stylesheet" href="{{ asset('sneat') }}/assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css" />
    <link rel="stylesheet" href="{{ asset('sneat') }}/assets/vendor/libs/apex-charts/apex-charts.css" />

    <!-- SweetAlert2 for notifications -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <!-- Select2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/@ttskch/select2-bootstrap4-theme@1.5.2/dist/select2-bootstrap4.min.css" rel="stylesheet" />
    
    <!-- Page CSS -->
    @stack('styles')
    
    <!-- Custom CSS for layout alignment -->
    <style>
      /* Sejajarkan konten dengan navbar - gunakan padding yang sama */
      .layout-navbar .container-fluid {
        padding-left: 1.25rem !important;
        padding-right: 1.25rem !important;
        max-width: none;
      }
      
      /* Custom Search CSS */
      .search-dropdown {
        border: 1px solid #ddd;
        border-radius: 8px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        background: white;
      }
      
      .search-dropdown .dropdown-header {
        background-color: #f8f9fa;
        color: #495057;
        font-weight: 600;
        font-size: 0.75rem;
        padding: 8px 16px;
        margin: 0;
        border-bottom: 1px solid #e9ecef;
      }
      
      .search-dropdown .dropdown-item {
        padding: 12px 16px;
        border: none;
        transition: background-color 0.2s;
      }
      
      .search-dropdown .dropdown-item:hover {
        background-color: #f8f9fa;
      }
      
      .search-dropdown .dropdown-item-text {
        padding: 12px 16px;
        color: #6c757d;
      }
      
            .search-dropdown .dropdown-divider {
        margin: 0;
        border-color: #e9ecef;
      }
      
      /* Select2 Custom Styling to match Bootstrap 5 / Sneat Theme */
      .select2-container--bootstrap4 .select2-selection {
        border: 1px solid #d9dee3;
        border-radius: 0.375rem;
        font-size: 0.9375rem;
        min-height: 38px;
      }
      
      .select2-container--bootstrap4 .select2-selection--single {
        height: 38px !important;
        line-height: 1.4;
      }
      
      .select2-container--bootstrap4 .select2-selection--single .select2-selection__rendered {
        padding-left: 0.75rem;
        padding-right: 0.75rem;
        padding-top: 6px;
        color: #697a8d;
      }
      
      .select2-container--bootstrap4 .select2-selection--single .select2-selection__arrow {
        height: 36px;
        right: 3px;
      }
      
      .select2-container--bootstrap4.select2-container--focus .select2-selection {
        border-color: #696cff;
        box-shadow: 0 0 0 0.2rem rgba(105, 108, 255, 0.25);
      }
      
      .select2-container--bootstrap4 .select2-dropdown {
        border: 1px solid #d9dee3;
        border-radius: 0.375rem;
        box-shadow: 0 0.125rem 0.25rem rgba(165, 163, 174, 0.3);
      }
      
      .select2-container--bootstrap4 .select2-results__option--highlighted {
        background-color: #696cff;
        color: white;
      }
      
      .select2-container--bootstrap4 .select2-results__option {
        padding: 0.5rem 0.75rem;
        color: #697a8d;
      }
      
      /* Multiple Select Styling */
      .select2-container--bootstrap4 .select2-selection--multiple {
        min-height: 38px;
        padding: 2px 0.75rem;
      }
      
      .select2-container--bootstrap4 .select2-selection--multiple .select2-selection__choice {
        background-color: #696cff;
        border: 1px solid #696cff;
        border-radius: 0.25rem;
        color: white;
        font-size: 0.8125rem;
        margin: 2px 3px 2px 0;
        padding: 2px 8px;
      }
      
      .select2-container--bootstrap4 .select2-selection--multiple .select2-selection__choice__remove {
        color: white;
        margin-right: 5px;
      }
      
      .select2-container--bootstrap4 .select2-selection--multiple .select2-selection__choice__remove:hover {
        color: #ff6b6b;
      }
      
      #globalSearch:focus {
        box-shadow: 0 0 0 0.2rem rgba(105, 108, 255, 0.25);
      }
      
      .container-xxl.container-p-y {
        padding-left: 1.25rem !important;
        padding-right: 1.25rem !important;
        max-width: none;
        margin-left: 0;
        margin-right: 0;
        width: 100%;
      }
      
      /* Responsive adjustments - tetap sejajar di semua ukuran */
      @media (max-width: 1199.98px) {
        .layout-navbar .container-fluid,
        .container-xxl.container-p-y {
          padding-left: 1rem !important;
          padding-right: 1rem !important;
        }
      }
      
      @media (max-width: 991.98px) {
        .layout-navbar .container-fluid,
        .container-xxl.container-p-y {
          padding-left: 0.875rem !important;
          padding-right: 0.875rem !important;
        }
      }
      
      @media (max-width: 767.98px) {
        .layout-navbar .container-fluid,
        .container-xxl.container-p-y {
          padding-left: 0.75rem !important;
          padding-right: 0.75rem !important;
        }
      }
      
      @media (max-width: 575.98px) {
        .layout-navbar .container-fluid,
        .container-xxl.container-p-y {
          padding-left: 0.5rem !important;
          padding-right: 0.5rem !important;
        }
      }
    </style>

    <!-- Helpers -->
    <script src="{{ asset('sneat') }}/assets/vendor/js/helpers.js"></script>
    <script src="{{ asset('sneat') }}/assets/js/config.js"></script>
    <link rel="stylesheet" href="{{ asset('font/css/all.min.css') }}">
  </head>

  <body>
    <!-- Notifications Component -->
    @include('components.notifications')
    
    <!-- Layout wrapper -->
    <div class="layout-wrapper layout-content-navbar">
      <!-- Navbar -->
      <nav
        class="layout-navbar navbar navbar-expand-xl navbar-detached align-items-center bg-navbar-theme"
        id="layout-navbar"
      >
        <div class="container-fluid">
          <div class="layout-menu-toggle navbar-nav align-items-xl-center me-3 me-xl-0 d-xl-none">
            <a class="nav-item nav-link px-0 me-xl-4" href="javascript:void(0)">
              <i class="bx bx-menu bx-sm"></i>
            </a>
          </div>

          <div class="navbar-nav-right d-flex align-items-center" id="navbar-collapse">
            <!-- Search -->
            <div class="navbar-nav align-items-center">
              <div class="nav-item d-flex align-items-center position-relative">
                <i class="bx bx-search fs-4 lh-0"></i>
                <input
                  type="text"
                  id="globalSearch"
                  class="form-control border-0 shadow-none"
                  placeholder="Cari siswa, guru..."
                  aria-label="Search..."
                  autocomplete="off"
                />
                <!-- Search Results Dropdown -->
                <div id="searchResults" class="dropdown-menu search-dropdown" style="display: none; position: absolute; top: 100%; left: 0; width: 350px; max-height: 400px; overflow-y: auto; z-index: 1050;">
                </div>
              </div>
            </div>
              <!-- /Search -->

            <ul class="navbar-nav flex-row align-items-center ms-auto">
            <!-- Quick Actions -->
            <li class="nav-item dropdown-notifications navbar-dropdown dropdown me-3 me-xl-1">
              <a class="nav-link dropdown-toggle hide-arrow" href="javascript:void(0);" data-bs-toggle="dropdown" data-bs-auto-close="outside">
                <i class="bx bx-plus fs-4 lh-0"></i>
              </a>
              <ul class="dropdown-menu dropdown-menu-end py-0">
                <li class="dropdown-menu-header border-bottom">
                  <div class="dropdown-header d-flex align-items-center py-3">
                    <h5 class="text-body mb-0 me-auto">Aksi Cepat</h5>
                  </div>
                </li>
                <li class="dropdown-notifications-list scrollable-container">
                  <ul class="list-group list-group-flush">
                    <li class="list-group-item list-group-item-action dropdown-notifications-item">
                      <a href="{{ route('lembaga.users.siswa.create', ['lembaga' => $lembaga->id]) }}" class="d-flex">
                        <div class="flex-shrink-0 me-3">
                          <div class="avatar">
                            <i class="bx bx-user-plus"></i>
                          </div>
                        </div>
                        <div class="flex-grow-1">
                          <h6 class="mb-1">Tambah Siswa</h6>
                          <p class="mb-0">Daftarkan siswa baru</p>
                        </div>
                      </a>
                    </li>
                    <li class="list-group-item list-group-item-action dropdown-notifications-item">
                      <a href="{{ route('lembaga.users.guru.create', ['lembaga' => $lembaga->id]) }}" class="d-flex">
                        <div class="flex-shrink-0 me-3">
                          <div class="avatar">
                            <i class="bx bx-user-check"></i>
                          </div>
                        </div>
                        <div class="flex-grow-1">
                          <h6 class="mb-1">Tambah Guru</h6>
                          <p class="mb-0">Daftarkan guru baru</p>
                        </div>
                      </a>
                    </li>
                  </ul>
                </li>
              </ul>
            </li>
            <!--/ Quick Actions -->

            <!-- User -->
            <li class="nav-item navbar-dropdown dropdown-user dropdown">
              <a class="nav-link dropdown-toggle hide-arrow" href="javascript:void(0);" data-bs-toggle="dropdown">
                <div class="avatar avatar-online">
                  <img src="{{ asset('sneat') }}/assets/img/avatars/1.png" alt class="w-px-40 h-auto rounded-circle" />
                </div>
              </a>
              <ul class="dropdown-menu dropdown-menu-end">
                <li>
                  <a class="dropdown-item" href="#">
                    <div class="d-flex">
                      <div class="flex-shrink-0 me-3">
                        <div class="avatar avatar-online">
                          <img src="{{ asset('sneat') }}/assets/img/avatars/1.png" alt class="w-px-40 h-auto rounded-circle" />
                        </div>
                      </div>
                      <div class="flex-grow-1">
                        <span class="fw-semibold d-block">{{ Auth::user()->name ?? 'Admin Lembaga' }}</span>
                        <small class="text-muted">Admin Lembaga</small>
                      </div>
                    </div>
                  </a>
                </li>
                <li>
                  <div class="dropdown-divider"></div>
                </li>
                <li>
                  <a class="dropdown-item" href="#">
                    <i class="bx bx-user me-2"></i>
                    <span class="align-middle">Profil Saya</span>
                  </a>
                </li>
                <li>
                  <a class="dropdown-item" href="{{ route('lembaga.settings.index', ['lembaga' => $lembaga->id]) }}">
                    <i class="bx bx-cog me-2"></i>
                    <span class="align-middle">Pengaturan</span>
                  </a>
                </li>
                <li>
                  <div class="dropdown-divider"></div>
                </li>
                <li>
                  <a class="dropdown-item" href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form-navbar').submit();">
                    <i class="bx bx-power-off me-2"></i>
                    <span class="align-middle">Logout</span>
                  </a>
                  <form id="logout-form-navbar" action="{{ route('logout') }}" method="POST" style="display: none;">
                    @csrf
                  </form>
                </li>
              </ul>
            </li>
            <!--/ User -->
            </ul>
          </div>
        </div>
      </nav>
      <!-- / Navbar -->

      <div class="layout-container">
        <!-- Menu -->
        
        <aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
          <div class="app-brand demo">
            <a href="{{ route('admin.lembaga.dashboard', ['lembaga' => $lembaga->id]) }}" class="app-brand-link">
              <span class="app-brand-logo demo">
                @if(file_exists(public_path('storage/logo.png')))
                  <img src="{{ asset('storage/logo.png') }}" alt="Logo" style="width: 40px; height: auto;">
                @else
                  <svg width="25" viewBox="0 0 25 42" version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                    <defs><path d="M13.7918663,0.358365126 L3.39788168,7.44174259 C0.566865006,9.69408886 -0.379795268,12.4788597 0.557900856,15.7960551 C0.68998853,16.2305145 1.09562888,17.7872135 3.12357076,19.2293357 C3.8146334,19.7207684 5.32369333,20.3834223 7.65075054,21.2172976 L7.59773219,21.2525164 L2.63468769,24.5493413 C0.445452254,26.3002124 0.0884951797,28.5083815 1.56381646,31.1738486 C2.83770406,32.8170431 5.20850219,33.2640127 7.09180128,32.5391577 C8.347334,32.0559211 11.4559176,30.0011079 16.4175519,26.3747182 C18.0338572,24.4997857 18.6973423,22.4544883 18.4080071,20.2388261 C17.963753,17.5346866 16.1776345,15.5799961 13.0496516,14.3747546 L10.9194936,13.4715819 L18.6192054,7.984237 L13.7918663,0.358365126 Z" id="path-1"></path><path d="M5.47320593,6.00457225 C4.05321814,8.216144 4.36334763,10.0722806 6.40359441,11.5729822 C8.61520715,12.571656 10.0999176,13.2171421 10.8577257,13.5094407 L15.5088241,14.433041 L18.6192054,7.984237 C15.5364148,3.11535317 13.9273018,0.573395879 13.7918663,0.358365126 C13.5790555,0.511491653 10.8061687,2.3935607 5.47320593,6.00457225 Z" id="path-3"></path><path d="M7.50063644,21.2294429 L12.3234468,23.3159332 C14.1688022,24.7579751 14.397098,26.4880487 13.008334,28.506154 C11.6195701,30.5242593 10.3099883,31.790241 9.07958868,32.3040991 C5.78142938,33.4346997 4.13234973,34 4.13234973,34 C4.13234973,34 2.75489982,33.0538207 2.37032616e-14,31.1614621 C-0.55822714,27.8186216 -0.55822714,26.0572515 -4.05231404e-15,25.8773518 C0.83734071,25.6075023 2.77988457,22.8248993 3.3049379,22.52991 C3.65497346,22.3332504 5.05353963,21.8997614 7.50063644,21.2294429 Z" id="path-4"></path><path d="M20.6,7.13333333 L25.6,13.8 C26.2627417,14.6836556 26.0836556,15.9372583 25.2,16.6 C24.8538077,16.8596443 24.4327404,17 24,17 L14,17 C12.8954305,17 12,16.1045695 12,15 C12,14.5672596 12.1403557,14.1461923 12.4,13.8 L17.4,7.13333333 C18.0627417,6.24967773 19.3163444,6.07059163 20.2,6.73333333 C20.3516113,6.84704183 20.4862915,6.981722 20.6,7.13333333 Z" id="path-5"></path></defs><g id="g-app-brand" stroke="none" stroke-width="1" fill="none" fill-rule="evenodd"><g id="Brand-Logo" transform="translate(-27.000000, -15.000000)"><g id="Icon" transform="translate(27.000000, 15.000000)"><g id="Mask" transform="translate(0.000000, 8.000000)"><mask id="mask-2" fill="white"><use xlink:href="#path-1"></use></mask><use fill="#696cff" xlink:href="#path-1"></use><g id="Path-3" mask="url(#mask-2)"><use fill="#696cff" xlink:href="#path-3"></use><use fill-opacity="0.2" fill="#FFFFFF" xlink:href="#path-3"></use></g><g id="Path-4" mask="url(#mask-2)"><use fill="#696cff" xlink:href="#path-4"></use><use fill-opacity="0.2" fill="#FFFFFF" xlink:href="#path-4"></use></g></g><g id="Triangle" transform="translate(19.000000, 11.000000) rotate(-300.000000) translate(-19.000000, -11.000000) "><use fill="#696cff" xlink:href="#path-5"></use><use fill-opacity="0.2" fill="#FFFFFF" xlink:href="#path-5"></use></g></g></g></g></svg>
                @endif
              </span>
              <span class="app-brand-text demo menu-text fw-bolder ms-2">
                @if($lembaga->nama_singkat)
                  {{ strtoupper($lembaga->nama_singkat) }}
                @endif
              </span>
            </a>
            <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto d-block d-xl-none">
              <i class="bx bx-chevron-left bx-sm align-middle"></i>
            </a>
          </div>
          <div class="menu-inner-shadow"></div>
          <ul class="menu-inner py-1">
            <!-- Dashboard -->
            <li class="menu-item {{ \Route::is('admin.lembaga.dashboard') ? 'active' : '' }}">
              <a href="{{ route('admin.lembaga.dashboard', ['lembaga' => $lembaga->id]) }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-home-circle"></i>
                <div data-i18n="Analytics">Dashboard</div>
              </a>
            </li>
            <!-- Academic Management -->
            <li class="menu-item {{ \Route::is('lembaga.academic.*') ? 'active open' : '' }}">
              <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon tf-icons bx bx-book-content"></i>
                <div data-i18n="Academic Management">Manajemen Akademik</div>
              </a>
              <ul class="menu-sub">
                <li class="menu-item {{ \Route::is('lembaga.academic.tahun-ajaran.*') ? 'active' : '' }}">
                  <a href="{{ route('lembaga.academic.tahun-ajaran.index', ['lembaga' => $lembaga->id]) }}" class="menu-link">
                    <div>Tahun Ajaran</div>
                  </a>
                </li>
                <li class="menu-item {{ \Route::is('lembaga.academic.semester.*') ? 'active' : '' }}">
                  <a href="{{ route('lembaga.academic.semester.index', ['lembaga' => $lembaga->id]) }}" class="menu-link">
                    <div>Semester</div>
                  </a>
                </li>
                @if($lembaga->jenis === 'MA')
                <li class="menu-item {{ \Route::is('lembaga.jurusan.*') ? 'active' : '' }}">
                  <a href="{{ route('lembaga.jurusan.index', ['lembaga' => $lembaga->id]) }}" class="menu-link">
                    <div>Jurusan</div>
                  </a>
                </li>
                @endif
                <li class="menu-item {{ \Route::is('lembaga.academic.kelas.*') ? 'active' : '' }}">
                  <a href="{{ route('lembaga.academic.kelas.index', ['lembaga' => $lembaga->id]) }}" class="menu-link">
                    <div>Kelas</div>
                  </a>
                </li>
                <li class="menu-item {{ \Route::is('lembaga.academic.mata-pelajaran.*') ? 'active' : '' }}">
                  <a href="{{ route('lembaga.academic.mata-pelajaran.index', ['lembaga' => $lembaga->id]) }}" class="menu-link">
                    <div>Mata Pelajaran</div>
                  </a>
                </li>
                <li class="menu-item {{ \Route::is('lembaga.academic.jadwal-pelajaran.*') ? 'active' : '' }}">
                  <a href="{{ route('lembaga.academic.jadwal-pelajaran.index', ['lembaga' => $lembaga->id]) }}" class="menu-link">
                    <div>Jadwal Pelajaran</div>
                  </a>
                </li>
                <li class="menu-item {{ \Route::is('lembaga.academic.naik-kelas.*') ? 'active' : '' }}">
                  <a href="{{ route('lembaga.academic.naik-kelas.index', ['lembaga' => $lembaga->id]) }}" class="menu-link">
                    <div>Naik Kelas</div>
                  </a>
                </li>
              </ul>
            </li>
            
            <!-- User Management -->
            <li class="menu-item {{ \Route::is('lembaga.users.*') ? 'active open' : '' }}">
              <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon tf-icons bx bx-user"></i>
                <div data-i18n="User Management">Master Data</div>
              </a>
              <ul class="menu-sub">
                <li class="menu-item {{ \Route::is('lembaga.users.guru.*') ? 'active' : '' }}">
                  <a href="{{ route('lembaga.users.guru.index', ['lembaga' => $lembaga->id]) }}" class="menu-link">
                    <div>Data Guru</div>
                  </a>
                </li>
                <li class="menu-item {{ \Route::is('lembaga.users.siswa.*') ? 'active' : '' }}">
                  <a href="{{ route('lembaga.users.siswa.index', ['lembaga' => $lembaga->id]) }}" class="menu-link">
                    <div>Data Siswa</div>
                  </a>
                </li>
                <li class="menu-item {{ \Route::is('lembaga.users.wali-murid.*') ? 'active' : '' }}">
                  <a href="{{ route('lembaga.users.wali-murid.index', ['lembaga' => $lembaga->id]) }}" class="menu-link">
                    <div>Data Wali Murid</div>
                  </a>
                </li>
                <li class="menu-item {{ \Route::is('lembaga.users.manage.*') ? 'active' : '' }}">
                  <a href="{{ route('lembaga.users.manage.index', ['lembaga' => $lembaga->id]) }}" class="menu-link">
                    <div>Kelola Akun User</div>
                  </a>
                </li>
              </ul>
            </li>

            <!-- Student Records -->
            <li class="menu-item {{ \Route::is('lembaga.records.*') ? 'active open' : '' }}">
              <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon tf-icons bx bx-folder-open"></i>
                <div data-i18n="Student Records">Data Siswa</div>
              </a>
              <ul class="menu-sub">
                <li class="menu-item {{ \Route::is('lembaga.users.buku-induk.*') ? 'active' : '' }}">
                  <a href="{{ route('lembaga.users.buku-induk.index', ['lembaga' => $lembaga->id]) }}" class="menu-link">
                    <div>Buku Induk Siswa</div>
                  </a>
                </li>
                <li class="menu-item {{ \Route::is('lembaga.records.mutasi-masuk.*') ? 'active' : '' }}">
                  <a href="{{ route('lembaga.records.mutasi-masuk.index', ['lembaga' => $lembaga->id]) }}" class="menu-link">
                    <div>Mutasi Masuk</div>
                  </a>
                </li>
                <li class="menu-item {{ \Route::is('lembaga.records.mutasi-keluar.*') ? 'active' : '' }}">
                  <a href="{{ route('lembaga.records.mutasi-keluar.index', ['lembaga' => $lembaga->id]) }}" class="menu-link">
                    <div>Mutasi Keluar</div>
                  </a>
                </li>
                <!-- Absensi Legacy menu dihapus - gunakan Absensi Gerbang/QR Code yang lebih modern -->
                <li class="menu-item {{ \Route::is('lembaga.records.nilai.*') ? 'active' : '' }}">
                  <a href="{{ route('lembaga.records.nilai.index', ['lembaga' => $lembaga->id]) }}" class="menu-link">
                    <div>Nilai Siswa</div>
                  </a>
                </li>
                <li class="menu-item {{ \Route::is('lembaga.records.rapor.*') ? 'active' : '' }}">
                  <a href="{{ route('lembaga.records.rapor.index', ['lembaga' => $lembaga->id]) }}" class="menu-link">
                    <div>Rapor</div>
                  </a>
                </li>
              </ul>
            </li>

            <!-- Financial Management -->
            <li class="menu-item {{ \Route::is('lembaga.financial.*') ? 'active open' : '' }}">
              <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon tf-icons bx bx-money"></i>
                <div data-i18n="Financial Management">Keuangan</div>
              </a>
              <ul class="menu-sub">
                <li class="menu-item {{ \Route::is('lembaga.financial.jenis-biaya.*') ? 'active' : '' }}">
                  <a href="{{ route('lembaga.financial.jenis-biaya.index', ['lembaga' => $lembaga->id]) }}" class="menu-link">
                    <div>Jenis Biaya</div>
                  </a>
                </li>
                <li class="menu-item {{ \Route::is('lembaga.financial.spp.*') ? 'active' : '' }}">
                  <a href="{{ route('lembaga.financial.spp.index', ['lembaga' => $lembaga->id]) }}" class="menu-link">
                    <div>SPP Bulanan</div>
                  </a>
                </li>
                <li class="menu-item {{ \Route::is('lembaga.financial.tagihan.*') ? 'active' : '' }}">
                  <a href="{{ route('lembaga.financial.tagihan.index', ['lembaga' => $lembaga->id]) }}" class="menu-link">
                    <div>Tagihan Siswa</div>
                  </a>
                </li>
                <li class="menu-item {{ \Route::is('lembaga.financial.pembayaran.*') ? 'active' : '' }}">
                  <a href="{{ route('lembaga.financial.pembayaran.index', ['lembaga' => $lembaga->id]) }}" class="menu-link">
                    <div>Pembayaran</div>
                  </a>
                </li>
              </ul>
            </li>

            <!-- Reports -->
            <li class="menu-item {{ \Route::is('lembaga.reports.*') ? 'active open' : '' }}">
              <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon tf-icons bx bx-chart"></i>
                <div data-i18n="Reports">Laporan</div>
              </a>
              <ul class="menu-sub">
                <li class="menu-item {{ \Route::is('lembaga.reports.akademik.*') ? 'active' : '' }}">
                  <a href="{{ route('lembaga.reports.akademik', ['lembaga' => $lembaga->id]) }}" class="menu-link">
                    <div>Laporan Akademik</div>
                  </a>
                </li>
                <li class="menu-item {{ \Route::is('lembaga.reports.keuangan.*') ? 'active' : '' }}">
                  <a href="{{ route('lembaga.reports.keuangan', ['lembaga' => $lembaga->id]) }}" class="menu-link">
                    <div>Laporan Keuangan</div>
                  </a>
                </li>
                <li class="menu-item {{ \Route::is('lembaga.reports.siswa.*') ? 'active' : '' }}">
                  <a href="{{ route('lembaga.reports.siswa', ['lembaga' => $lembaga->id]) }}" class="menu-link">
                    <div>Laporan Siswa</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="{{ route('lembaga.reports.kehadiran', ['lembaga' => request()->route('lembaga')]) }}" class="menu-link">
                    <div>Laporan Kehadiran</div>
                  </a>
                </li>
              </ul>
            </li>

            <!-- New Features -->
            <!-- Ujian Online -->
            <li class="menu-item {{ \Route::is('lembaga.ujian-online.*') ? 'active' : '' }}">
              <a href="{{ route('lembaga.ujian-online.index', ['lembaga' => $lembaga->id]) }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-laptop"></i>
                <div data-i18n="Online Exam">Ujian Online</div>
              </a>
            </li>

            <!-- Sistem Absensi Gerbang (BARU) -->
            <li class="menu-item {{ \Route::is('lembaga.gate-attendance.*') ? 'active open' : '' }}">
              <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon tf-icons bx bx-door-open"></i>
                <div data-i18n="Gate Attendance">Absensi Gerbang</div>
              </a>
              <ul class="menu-sub">
                <li class="menu-item {{ \Route::is('lembaga.gate-attendance.demo') ? 'active' : '' }}">
                  <a href="{{ route('lembaga.gate-attendance.demo', ['lembaga' => $lembaga->id]) }}" class="menu-link">
                    <div>🎮 Demo Sistem</div>
                  </a>
                </li>
                <li class="menu-item {{ \Route::is('lembaga.gate-attendance.dashboard') ? 'active' : '' }}">
                  <a href="{{ route('lembaga.gate-attendance.dashboard', ['lembaga' => $lembaga->id]) }}" class="menu-link">
                    <div>📊 Dashboard Live</div>
                  </a>
                </li>
                <li class="menu-item {{ \Route::is('lembaga.gate-attendance.index') ? 'active' : '' }}">
                  <a href="{{ route('lembaga.gate-attendance.index', ['lembaga' => $lembaga->id]) }}" class="menu-link">
                    <div>📋 Kelola Session</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="javascript:void(0);" onclick="createDailySessionFromMenu()" class="menu-link">
                    <div>🕐 Buat Session Harian</div>
                  </a>
                </li>
              </ul>
            </li>

            <!-- Sistem Absensi QR Code -->
            <li class="menu-item {{ \Route::is('lembaga.absensi.*') ? 'active open' : '' }}">
              <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon tf-icons bx bx-qr-scan"></i>
                <div data-i18n="QR Attendance">Absensi QR Code</div>
              </a>
              <ul class="menu-sub">
                <li class="menu-item {{ \Route::is('lembaga.absensi.dashboard') ? 'active' : '' }}">
                  <a href="{{ route('lembaga.absensi.dashboard', ['lembaga' => $lembaga->id]) }}" class="menu-link">
                    <div>Dashboard Absensi</div>
                  </a>
                </li>
                <li class="menu-item {{ \Route::is('lembaga.absensi.sessions.*') ? 'active' : '' }}">
                  <a href="{{ route('lembaga.absensi.sessions.index', ['lembaga' => $lembaga->id]) }}" class="menu-link">
                    <div>Kelola Session</div>
                  </a>
                </li>
                <li class="menu-item {{ \Route::is('lembaga.absensi.records.*') ? 'active' : '' }}">
                  <a href="{{ route('lembaga.absensi.records.index', ['lembaga' => $lembaga->id]) }}" class="menu-link">
                    <div>Data Absensi</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="{{ route('lembaga.absensi.sessions.create', ['lembaga' => $lembaga->id]) }}" class="menu-link">
                    <div>Buat Session Baru</div>
                  </a>
                </li>
                <li class="menu-item {{ \Route::is('lembaga.absensi.notifications.*') ? 'active' : '' }}">
                  <a href="{{ route('lembaga.absensi.notifications.settings', ['lembaga' => $lembaga->id]) }}" class="menu-link">
                    <div>Notifikasi WhatsApp</div>
                  </a>
                </li>
              </ul>
            </li>

            <!-- Penerimaan Siswa Baru -->
            <li class="menu-item {{ \Route::is('lembaga.penerimaan-siswa.*') ? 'active' : '' }}">
              <a href="{{ route('lembaga.penerimaan-siswa.index', ['lembaga' => $lembaga->id]) }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-user-plus"></i>
                <div data-i18n="New Student Registration">Penerimaan Siswa Baru</div>
              </a>
            </li>

            <!-- Berita & Konten -->
            <li class="menu-item {{ \Route::is('lembaga.berita.*') ? 'active' : '' }}">
              <a href="{{ route('lembaga.berita.index', ['lembaga' => $lembaga->id]) }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-news"></i>
                <div data-i18n="News & Content">Berita & Konten</div>
              </a>
            </li>

            <!-- Settings -->
            <li class="menu-item {{ \Route::is('lembaga.settings.*') || \Route::is('lembaga.profile.*') ? 'active open' : '' }}">
              <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon tf-icons bx bx-cog"></i>
                <div data-i18n="Settings">Pengaturan</div>
              </a>
              <ul class="menu-sub">
                <li class="menu-item {{ \Route::is('lembaga.profile.*') ? 'active' : '' }}">
                  <a href="{{ route('lembaga.profile.edit', ['lembaga' => $lembaga->id]) }}" class="menu-link">
                    <div>Profil Lembaga</div>
                  </a>
                </li>
                <li class="menu-item {{ \Route::is('lembaga.settings.*') ? 'active' : '' }}">
                  <a href="{{ route('lembaga.settings.index', ['lembaga' => $lembaga->id]) }}" class="menu-link">
                    <div>Pengaturan Umum</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="javascript:void(0);" class="menu-link" onclick="alert('Fitur ini akan segera tersedia')">
                    <div>Ganti Password</div>
                  </a>
                </li>
              </ul>
            </li>

            <!-- Divider -->
            <li class="menu-header small text-uppercase">
              <span class="menu-header-text">Akses Cepat</span>
            </li>

            <!-- Quick Access -->
            <li class="menu-item">
              <a href="{{ route('lembaga.users.siswa.create', ['lembaga' => $lembaga->id]) }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-user-plus"></i>
                <div data-i18n="Add Student">Tambah Siswa</div>
              </a>
            </li>

            <li class="menu-item">
              <a href="{{ route('lembaga.financial.tagihan.index', ['lembaga' => $lembaga->id]) }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-receipt"></i>
                <div data-i18n="Generate Bill">Kelola Tagihan</div>
              </a>
            </li>

            <!-- Logout -->
            <li class="menu-item">
              <a href="{{ route('logout') }}" class="menu-link" 
                onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                <i class="menu-icon tf-icons bx bx-power-off"></i>
                <div data-i18n="Logout">Logout</div>
              </a>
              <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                @csrf
              </form>
            </li>
          </ul>
        </aside>
        <!-- / Menu -->
        <!-- Layout container -->
        <div class="layout-page">
          <!-- Content wrapper -->
          <div class="content-wrapper">
            <!-- Content -->
            <div class="container-xxl flex-grow-1 container-p-y">
                @if($errors->any())
                <!-- Errors akan ditampilkan via SweetAlert -->
                @endif
                
                <!-- Notifikasi akan ditampilkan via SweetAlert, bukan Bootstrap alert -->
                
                <!-- Flash message error (if any) akan ditampilkan via SweetAlert -->
                <!-- Content dari views -->
                
                @if(session('warning'))
                <div class="alert alert-warning alert-dismissible fade show" role="alert">
                    {{ session('warning') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                @endif
                
                @if(session('info'))
                <div class="alert alert-info alert-dismissible fade show" role="alert">
                    {{ session('info') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                @endif
                
                @include('flash::message')
                @yield('content')
            </div>
            <!-- / Content -->
            <div class="content-backdrop fade"></div>
          </div>
          <!-- Content wrapper -->
        </div>
        <!-- / Layout page -->
      </div>
      <!-- Overlay -->
      <div class="layout-overlay layout-menu-toggle"></div>
      
    </div>
    <!-- / Layout wrapper -->
    <!-- Core JS -->
    <script src="{{ asset('sneat') }}/assets/vendor/libs/jquery/jquery.js"></script>
    <script src="{{ asset('sneat') }}/assets/vendor/libs/popper/popper.js"></script>
    <script src="{{ asset('sneat') }}/assets/vendor/js/bootstrap.js"></script>
    <script src="{{ asset('sneat') }}/assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js"></script>
    <script src="{{ asset('sneat') }}/assets/vendor/js/menu.js"></script>
    <!-- Vendors JS -->
    <script src="{{ asset('sneat') }}/assets/vendor/libs/apex-charts/apexcharts.js"></script>
    <!-- Main JS -->
    <script src="{{ asset('sneat') }}/assets/js/main.js"></script>
    <!-- Page JS -->
    <script src="{{ asset('sneat') }}/assets/js/dashboards-analytics.js"></script>
    
    <!-- Global Search Script -->
    <script>
    $(document).ready(function() {
        let searchTimeout;
        const searchInput = $('#globalSearch');
        const searchResults = $('#searchResults');
        
        searchInput.on('input', function() {
            const query = $(this).val().trim();
            
            clearTimeout(searchTimeout);
            
            if (query.length < 2) {
                searchResults.hide();
                return;
            }
            
            searchTimeout = setTimeout(function() {
                performSearch(query);
            }, 300);
        });
        
        // Hide search results when clicking outside
        $(document).on('click', function(e) {
            if (!$(e.target).closest('.nav-item').length) {
                searchResults.hide();
            }
        });
        
        function performSearch(query) {
            $.ajax({
                url: '{{ route("global.search") }}',
                method: 'GET',
                data: { q: query },
                beforeSend: function() {
                    searchResults.html('<div class="dropdown-item-text"><i class="bx bx-loader-alt bx-spin me-2"></i>Mencari...</div>').show();
                },
                success: function(response) {
                    displaySearchResults(response);
                },
                error: function() {
                    searchResults.html('<div class="dropdown-item-text text-danger"><i class="bx bx-error me-2"></i>Terjadi kesalahan</div>').show();
                }
            });
        }
        
        function displaySearchResults(data) {
            let html = '';
            
            if (data.siswa && data.siswa.length > 0) {
                html += '<h6 class="dropdown-header">Siswa</h6>';
                data.siswa.forEach(function(siswa) {
                    html += `<a class="dropdown-item" href="/lembaga/${siswa.lembaga_id}/siswa/${siswa.id}">
                        <i class="bx bx-user me-2"></i>
                        <span>${siswa.nama}</span>
                        <small class="text-muted d-block">${siswa.nis} - ${siswa.kelas_nama || 'Belum ada kelas'}</small>
                    </a>`;
                });
                html += '<div class="dropdown-divider"></div>';
            }
            
            if (data.guru && data.guru.length > 0) {
                html += '<h6 class="dropdown-header">Guru</h6>';
                data.guru.forEach(function(guru) {
                    html += `<a class="dropdown-item" href="/lembaga/${guru.lembaga_id}/guru/${guru.id}">
                        <i class="bx bx-user-check me-2"></i>
                        <span>${guru.nama}</span>
                        <small class="text-muted d-block">${guru.nip || 'Tidak ada NIP'} - ${guru.mata_pelajaran || 'Belum ada mapel'}</small>
                    </a>`;
                });
                html += '<div class="dropdown-divider"></div>';
            }
            
            if (data.kelas && data.kelas.length > 0) {
                html += '<h6 class="dropdown-header">Kelas</h6>';
                data.kelas.forEach(function(kelas) {
                    html += `<a class="dropdown-item" href="/lembaga/${kelas.lembaga_id}/kelas/${kelas.id}">
                        <i class="bx bx-group me-2"></i>
                        <span>${kelas.nama_kelas}</span>
                        <small class="text-muted d-block">${kelas.jenjang_nama} - ${kelas.jumlah_siswa || 0} siswa</small>
                    </a>`;
                });
                html += '<div class="dropdown-divider"></div>';
            }
            
            if (data.pendaftaran && data.pendaftaran.length > 0) {
                html += '<h6 class="dropdown-header">Pendaftaran PPDB</h6>';
                data.pendaftaran.forEach(function(pendaftaran) {
                    html += `<a class="dropdown-item" href="/lembaga/${pendaftaran.lembaga_id}/penerimaan-siswa-baru/${pendaftaran.id}">
                        <i class="bx bx-file me-2"></i>
                        <span>${pendaftaran.nama_lengkap}</span>
                        <small class="text-muted d-block">Status: ${pendaftaran.status}</small>
                    </a>`;
                });
            }
            
            if (html === '') {
                html = '<div class="dropdown-item-text text-muted"><i class="bx bx-search me-2"></i>Tidak ada hasil ditemukan</div>';
            }
            
            searchResults.html(html).show();
        }
    });
    </script>
    
    <script>
    $(document).ready(function() {
        // Global success notification (pojok kanan atas)
        @if(session('success'))
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: '{{ session('success') }}',
            toast: true,
            position: 'top-end',
            timer: 4000,
            showConfirmButton: false,
            timerProgressBar: true
        });
        @endif

        // Global error notification (pojok kanan atas)
        @if(session('error'))
        Swal.fire({
            icon: 'error',
            title: 'Error!',
            text: '{{ session('error') }}',
            toast: true,
            position: 'top-end',
            timer: 5000,
            showConfirmButton: false,
            timerProgressBar: true
        });
        @endif

        // Global validation error notification
        @if($errors->any())
        Swal.fire({
            icon: 'error',
            title: 'Validation Error',
            html: '{!! implode("<br>", $errors->all()) !!}',
            toast: true,
            position: 'top-end',
            timer: 6000,
            showConfirmButton: false,
            timerProgressBar: true
        });
        @endif
        
        // Global warning notification (if exists)
        @if(session('warning'))
        Swal.fire({
            icon: 'warning',
            title: 'Peringatan!',
            text: '{{ session('warning') }}',
            toast: true,
            position: 'top-end',
            timer: 4000,
            showConfirmButton: false,
            timerProgressBar: true
        });
        @endif
        
        // Global info notification (if exists)
        @if(session('info'))
        Swal.fire({
            icon: 'info',
            title: 'Informasi',
            text: '{{ session('info') }}',
            toast: true,
            position: 'top-end',
            timer: 4000,
            showConfirmButton: false,
            timerProgressBar: true
        });
        @endif
        
        // Gate Attendance Menu Functions
        window.createDailySessionFromMenu = function() {
            const lembagaId = {{ $lembaga->id ?? 'null' }};
            if (!lembagaId) {
                Swal.fire('Error', 'Lembaga ID tidak ditemukan', 'error');
                return;
            }
            
            Swal.fire({
                title: 'Buat Session Harian?',
                text: 'Akan membuat session absensi gerbang untuk hari ini',
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Ya, Buat!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    fetch(`/lembaga/${lembagaId}/gate-attendance/create-daily-session`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            Swal.fire('Berhasil!', data.message, 'success').then(() => {
                                window.location.href = `/lembaga/${lembagaId}/gate-attendance/demo`;
                            });
                        } else {
                            Swal.fire('Error!', data.message, 'error');
                        }
                    })
                    .catch(error => {
                        Swal.fire('Error!', 'Terjadi kesalahan sistem', 'error');
                    });
                }
            });
        }
    });
    </script>
    
    <!-- Select2 JavaScript -->
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    
    <!-- Global Select2 Configuration - DISABLED FOR GATE ATTENDANCE -->
    <script>
    $(document).ready(function() {
        // TEMPORARY DISABLE: Initialize all select elements with select2
        // NOTE: Select2 disabled untuk sementara karena konflik dengan modal forms
        // Hanya akan diaktifkan untuk dropdown dengan data banyak yang butuh search
        
        console.log('🚫 Select2 global initialization DISABLED');
        console.log('💡 Select2 akan diaktifkan manual hanya untuk dropdown dengan data banyak');
        
        /*
        // COMMENTED OUT - Original Select2 initialization
        $('select:not(.no-select2)').each(function() {
            var $this = $(this);
            var config = {
                theme: 'bootstrap4',
                width: '100%',
                placeholder: $this.attr('placeholder') || 'Pilih...',
                allowClear: $this.attr('data-allow-clear') === 'true' || $this.find('option[value=""]').length > 0,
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
            
            // Handle search functionality
            if ($this.attr('data-search') !== 'false') {
                config.minimumResultsForSearch = 0;
            } else {
                config.minimumResultsForSearch = Infinity;
            }
            
            $this.select2(config);
        });
        */
        
        // COMMENTED OUT - AJAX reinitialize
        /*
        // Reinitialize select2 when new content is loaded via AJAX
        $(document).on('ajaxComplete', function() {
            $('select:not(.no-select2):not(.select2-hidden-accessible)').each(function() {
                var $this = $(this);
                var config = {
                    theme: 'bootstrap4',
                    width: '100%',
                    placeholder: $this.attr('placeholder') || 'Pilih...',
                    allowClear: $this.attr('data-allow-clear') === 'true' || $this.find('option[value=""]').length > 0,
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
                
                if ($this.attr('data-search') !== 'false') {
                    config.minimumResultsForSearch = 0;
                } else {
                    config.minimumResultsForSearch = Infinity;
                }
                
                $this.select2(config);
            });
        });
        */
    });
    </script>
    
    @stack('scripts')
  </body>
</html>

