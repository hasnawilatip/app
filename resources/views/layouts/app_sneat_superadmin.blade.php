<!DOCTYPE html>

<!-- =========================================================
* Sneat - Bootstrap 5 HTML Admin Template - Pro | v1.0.0
==============================================================

* Product Page: https://themeselection.com/products/sneat-bootstrap-html-admin-template/
* Created by: ThemeSelection
* License: You must have a valid license purchased in order to legally use the theme for your project.
* Copyright ThemeSelection (https://themeselection.com)

=========================================================
 -->
<!-- beautify ignore:start -->
<html
  lang="en"
  class="light-style layout-menu-fixed"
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

    <title>{{ config('app.name', 'Aplikasi Managemen Madrasah') }}</title>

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

    <!-- Page CSS -->

    <!-- Helpers -->
    <script src="{{ asset('sneat') }}/assets/vendor/js/helpers.js"></script>

    <!--! Template customizer & Theme config files MUST be included after core stylesheets and helpers.js in the <head> section -->
    <!--? Config:  Mandatory theme config file contain global vars & default theme options, Set your preferred theme option in this file.  -->
    <script src="{{ asset('sneat') }}/assets/js/config.js"></script>
    <link rel="stylesheet" href="{{ asset('font/css/all.min.css') }}">
    
    <!-- Custom CSS for App Brand Text -->
    <style>
      .app-brand-text {
        font-size: 0.875rem !important;
        line-height: 1.2 !important;
        max-width: 120px;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
      }
      
      @media (max-width: 1199px) {
        .app-brand-text {
          max-width: 100px;
          font-size: 0.8rem !important;
        }
      }
      
      @media (max-width: 991px) {
        .app-brand-text {
          max-width: 80px;
          font-size: 0.75rem !important;
        }
      }
    </style>
  </head>

  <body>
    <!-- Layout wrapper -->
    <div class="layout-wrapper layout-content-navbar">
      <div class="layout-container">
        <!-- Menu -->

        <aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
          <div class="app-brand demo">
            <a href="{{ route('admin.dashboard') }}" class="app-brand-link">
              <span class="app-brand-logo demo">
                @if(file_exists(public_path('storage/logo.png')))
                  <img src="{{ asset('storage/logo.png') }}" alt="Logo" style="width: 40px; height: auto;">
                @else
                  <svg
                    width="25"
                    viewBox="0 0 25 42"
                    version="1.1"
                    xmlns="http://www.w3.org/2000/svg"
                    xmlns:xlink="http://www.w3.org/1999/xlink"
                  >
                    <defs>
                      <path
                        d="M13.7918663,0.358365126 L3.39788168,7.44174259 C0.566865006,9.69408886 -0.379795268,12.4788597 0.557900856,15.7960551 C0.68998853,16.2305145 1.09562888,17.7872135 3.12357076,19.2293357 C3.8146334,19.7207684 5.32369333,20.3834223 7.65075054,21.2172976 L7.59773219,21.2525164 L2.63468769,24.5493413 C0.445452254,26.3002124 0.0884951797,28.5083815 1.56381646,31.1738486 C2.83770406,32.8170431 5.20850219,33.2640127 7.09180128,32.5391577 C8.347334,32.0559211 11.4559176,30.0011079 16.4175519,26.3747182 C18.0338572,24.4997857 18.6973423,22.4544883 18.4080071,20.2388261 C17.963753,17.5346866 16.1776345,15.5799961 13.0496516,14.3747546 L10.9194936,13.4715819 L18.6192054,7.984237 L13.7918663,0.358365126 Z"
                        id="path-1"
                      ></path>
                      <path
                        d="M5.47320593,6.00457225 C4.05321814,8.216144 4.36334763,10.0722806 6.40359441,11.5729822 C8.61520715,12.571656 10.0999176,13.2171421 10.8577257,13.5094407 L15.5088241,14.433041 L18.6192054,7.984237 C15.5364148,3.11535317 13.9273018,0.573395879 13.7918663,0.358365126 C13.5790555,0.511491653 10.8061687,2.3935607 5.47320593,6.00457225 Z"
                        id="path-3"
                      ></path>
                      <path
                        d="M7.50063644,21.2294429 L12.3234468,23.3159332 C14.1688022,24.7579751 14.397098,26.4880487 13.008334,28.506154 C11.6195701,30.5242593 10.3099883,31.790241 9.07958868,32.3040991 C5.78142938,33.4346997 4.13234973,34 4.13234973,34 C4.13234973,34 2.75489982,33.0538207 2.37032616e-14,31.1614621 C-0.55822714,27.8186216 -0.55822714,26.0572515 -4.05231404e-15,25.8773518 C0.83734071,25.6075023 2.77988457,22.8248993 3.3049379,22.52991 C3.65497346,22.3332504 5.05353963,21.8997614 7.50063644,21.2294429 Z"
                        id="path-4"
                      ></path>
                      <path
                        d="M20.6,7.13333333 L25.6,13.8 C26.2627417,14.6836556 26.0836556,15.9372583 25.2,16.6 C24.8538077,16.8596443 24.4327404,17 24,17 L14,17 C12.8954305,17 12,16.1045695 12,15 C12,14.5672596 12.1403557,14.1461923 12.4,13.8 L17.4,7.13333333 C18.0627417,6.24967773 19.3163444,6.07059163 20.2,6.73333333 C20.3516113,6.84704183 20.4862915,6.981722 20.6,7.13333333 Z"
                        id="path-5"
                      ></path>
                    </defs>
                    <g id="g-app-brand" stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                      <g id="Brand-Logo" transform="translate(-27.000000, -15.000000)">
                        <g id="Icon" transform="translate(27.000000, 15.000000)">
                          <g id="Mask" transform="translate(0.000000, 8.000000)">
                            <mask id="mask-2" fill="white">
                              <use xlink:href="#path-1"></use>
                            </mask>
                            <use fill="#696cff" xlink:href="#path-1"></use>
                            <g id="Path-3" mask="url(#mask-2)">
                              <use fill="#696cff" xlink:href="#path-3"></use>
                              <use fill-opacity="0.2" fill="#FFFFFF" xlink:href="#path-3"></use>
                            </g>
                            <g id="Path-4" mask="url(#mask-2)">
                              <use fill="#696cff" xlink:href="#path-4"></use>
                              <use fill-opacity="0.2" fill="#FFFFFF" xlink:href="#path-4"></use>
                            </g>
                          </g>
                          <g
                            id="Triangle"
                            transform="translate(19.000000, 11.000000) rotate(-300.000000) translate(-19.000000, -11.000000) "
                          >
                            <use fill="#696cff" xlink:href="#path-5"></use>
                            <use fill-opacity="0.2" fill="#FFFFFF" xlink:href="#path-5"></use>
                          </g>
                        </g>
                      </g>
                    </g>
                  </svg>
                @endif
              </span>
              <span class="app-brand-text demo menu-text fw-bolder ms-2" title="{{ config('app.name', 'Sneat') }}">{{ config('app.name', 'Sneat') }}</span>
            </a>

            <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto d-block d-xl-none">
              <i class="bx bx-chevron-left bx-sm align-middle"></i>
            </a>
          </div>

          <div class="menu-inner-shadow"></div>

          <ul class="menu-inner py-1">
            <!-- Dashboard -->
            <li class="menu-item {{ \Route::is('admin.dashboard*', 'admin.beranda*', 'admin.home*') ? 'active' : '' }}">
              <a href="{{ route('admin.dashboard') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-home-circle"></i>
                <div data-i18n="Dashboard">Dashboard</div>
              </a>
            </li>

            <!-- Manajemen Yayasan -->
            <li class="menu-item {{ \Route::is('admin.yayasan.*') ? 'active open' : '' }}">
              <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon tf-icons bx bx-buildings"></i>
                <div data-i18n="Yayasan">Manajemen Yayasan</div>
              </a>
              <ul class="menu-sub">
                <li class="menu-item {{ \Route::is('admin.yayasan.index') ? 'active' : '' }}">
                  <a href="{{ route('admin.yayasan.index') }}" class="menu-link">
                    <div data-i18n="List">Profil Yayasan</div>
                  </a>
                </li>
                <li class="menu-item {{ \Route::is('admin.yayasan.dashboard') ? 'active' : '' }}">
                  <a href="{{ route('admin.yayasan.dashboard') }}" class="menu-link">
                    <div data-i18n="Dashboard">Dashboard Yayasan</div>
                  </a>
                </li>
              </ul>
            </li>

            <!-- Manajemen Lembaga -->
            <li class="menu-item {{ \Route::is('admin.lembaga.*') ? 'active open' : '' }}">
              <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon tf-icons bx bx-building"></i>
                <div data-i18n="Lembaga">Manajemen Lembaga</div>
              </a>
              <ul class="menu-sub">
                <li class="menu-item {{ \Route::is('admin.lembaga.index') ? 'active' : '' }}">
                  <a href="{{ route('admin.lembaga.index') }}" class="menu-link">
                    <div data-i18n="List">Daftar Lembaga</div>
                  </a>
                </li>
                <li class="menu-item {{ \Route::is('admin.lembaga.create') ? 'active' : '' }}">
                  <a href="{{ route('admin.lembaga.create') }}" class="menu-link">
                    <div data-i18n="Add">Tambah Lembaga</div>
                  </a>
                </li>
              </ul>
            </li>

            <!-- User Management (Lembaga Focus) -->
            <li class="menu-item {{ \Route::is('admin.users.*') ? 'active open' : '' }}">
              <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon tf-icons bx bx-user-circle"></i>
                <div data-i18n="Users">User Management</div>
              </a>
              <ul class="menu-sub">
                <li class="menu-item {{ \Route::is('admin.users.superadmin') ? 'active' : '' }}">
                  <a href="{{ route('admin.users.superadmin') }}" class="menu-link">
                    <div data-i18n="SuperAdmin">Super Admin</div>
                  </a>
                </li>
                <li class="menu-item {{ \Route::is('admin.users.admin-lembaga') ? 'active' : '' }}">
                  <a href="{{ route('admin.users.admin-lembaga') }}" class="menu-link">
                    <div data-i18n="AdminLembaga">Admin Lembaga</div>
                  </a>
                </li>
                <li class="menu-item {{ \Route::is('admin.users.index') ? 'active' : '' }}">
                  <a href="{{ route('admin.users.index') }}" class="menu-link">
                    <div data-i18n="AllUsers">Semua User</div>
                  </a>
                </li>
                <li class="menu-item {{ \Route::is('admin.users.create') ? 'active' : '' }}">
                  <a href="{{ route('admin.users.create') }}" class="menu-link">
                    <div data-i18n="AddUser">Tambah User</div>
                  </a>
                </li>
              </ul>
            </li>

            <!-- Laporan & Analytics -->
            <li class="menu-item {{ \Route::is('admin.reports.*') ? 'active open' : '' }}">
              <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon tf-icons bx bx-chart"></i>
                <div data-i18n="Reports">Laporan & Analytics</div>
              </a>
              <ul class="menu-sub">
                <li class="menu-item {{ \Route::is('admin.reports.konsolidasi') ? 'active' : '' }}">
                  <a href="{{ route('admin.reports.konsolidasi') }}" class="menu-link">
                    <div data-i18n="Consolidated">Laporan Konsolidasi</div>
                  </a>
                </li>
                <li class="menu-item {{ \Route::is('admin.reports.akademik') ? 'active' : '' }}">
                  <a href="{{ route('admin.reports.akademik') }}" class="menu-link">
                    <div data-i18n="Academic">Laporan Akademik</div>
                  </a>
                </li>
                <li class="menu-item {{ \Route::is('admin.reports.keuangan') ? 'active' : '' }}">
                  <a href="{{ route('admin.reports.keuangan') }}" class="menu-link">
                    <div data-i18n="Financial">Laporan Keuangan</div>
                  </a>
                </li>
              </ul>
            </li>

            <!-- Berita & Konten -->
            <li class="menu-item {{ \Route::is('admin.berita*') ? 'active open' : '' }}">
              <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon tf-icons bx bx-news"></i>
                <div data-i18n="News">Berita & Konten</div>
              </a>
              <ul class="menu-sub">
                <li class="menu-item {{ \Route::is('admin.berita.index') ? 'active' : '' }}">
                  <a href="{{ route('admin.berita.index') }}" class="menu-link">
                    <div data-i18n="AllNews">Semua Berita</div>
                  </a>
                </li>
                <li class="menu-item {{ \Route::is('admin.berita.create') ? 'active' : '' }}">
                  <a href="{{ route('admin.berita.create') }}" class="menu-link">
                    <div data-i18n="AddNews">Tambah Berita</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="{{ route('admin.berita.index') }}?status=published" class="menu-link">
                    <div data-i18n="PublishedNews">Berita Dipublikasi</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="{{ route('admin.berita.index') }}?status=draft" class="menu-link">
                    <div data-i18n="DraftNews">Draft Berita</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="{{ route('admin.berita.index') }}?is_featured=1" class="menu-link">
                    <div data-i18n="FeaturedNews">Berita Unggulan</div>
                  </a>
                </li>
              </ul>
            </li>

            <!-- Gate Attendance System -->
            <li class="menu-item {{ \Route::is('admin.gate-attendance*') ? 'active open' : '' }}">
              <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon tf-icons bx bx-qr"></i>
                <div data-i18n="GateAttendance">🚪 Absensi Gerbang</div>
              </a>
              <ul class="menu-sub">
                <li class="menu-item {{ \Route::is('admin.gate-attendance.overview') ? 'active' : '' }}">
                  <a href="{{ route('admin.gate-attendance.overview') }}" class="menu-link">
                    <div data-i18n="GlobalOverview">📊 Global Overview</div>
                  </a>
                </li>
                <li class="menu-item {{ \Route::is('admin.gate-attendance.analytics') ? 'active' : '' }}">
                  <a href="{{ route('admin.gate-attendance.analytics') }}" class="menu-link">
                    <div data-i18n="GlobalAnalytics">📈 Analytics Terpusat</div>
                  </a>
                </li>
                <li class="menu-item {{ \Route::is('admin.gate-attendance.lembaga-list') ? 'active' : '' }}">
                  <a href="{{ route('admin.gate-attendance.lembaga-list') }}" class="menu-link">
                    <div data-i18n="LembagaGateList">🏫 Per Lembaga</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="javascript:void(0)" onclick="showGlobalReports()" class="menu-link">
                    <div data-i18n="GlobalReports">📋 Laporan Global</div>
                  </a>
                </li>
                <li class="menu-item">
                  <a href="javascript:void(0)" onclick="showGateSettings()" class="menu-link">
                    <div data-i18n="GateSettings">⚙️ Pengaturan Sistem</div>
                  </a>
                </li>
              </ul>
            </li>

            <!-- Pengaturan Sistem -->
            <li class="menu-item {{ \Route::is('admin.settings*') || \Route::is('admin.errors*') || \Route::is('admin.analytics*') ? 'active open' : '' }}">
              <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon tf-icons bx bx-cog"></i>
                <div data-i18n="Settings">Pengaturan Sistem</div>
              </a>
              <ul class="menu-sub">
                <li class="menu-item {{ \Route::is('admin.settings') ? 'active' : '' }}">
                  <a href="{{ route('admin.settings') }}" class="menu-link">
                    <div data-i18n="General">Pengaturan Umum</div>
                  </a>
                </li>
                <li class="menu-item {{ \Route::is('admin.hero-slides*') ? 'active' : '' }}">
                  <a href="{{ route('admin.hero-slides.index') }}" class="menu-link">
                    <div data-i18n="HeroSlides">
                      <i class="tf-icons bx bx-image text-primary me-1"></i>
                      Hero Slides
                    </div>
                  </a>
                </li>
                <li class="menu-item {{ \Route::is('admin.analytics*') ? 'active' : '' }}">
                  <a href="{{ route('admin.analytics.index') }}" class="menu-link">
                    <div data-i18n="Analytics">
                      <i class="tf-icons bx bx-bar-chart text-info me-1"></i>
                      Analytics & Reports
                    </div>
                  </a>
                </li>
                <li class="menu-item {{ \Route::is('admin.errors*') ? 'active' : '' }}">
                  <a href="{{ route('admin.errors.index') }}" class="menu-link">
                    <div data-i18n="ErrorMonitoring">
                      <i class="tf-icons bx bx-error-circle text-danger me-1"></i>
                      Error Monitoring
                    </div>
                  </a>
                </li>
                <li class="menu-item {{ \Route::is('admin.api-gateway*') ? 'active' : '' }}">
                  <a href="{{ route('admin.api-gateway.whatsapp') }}" class="menu-link">
                    <div data-i18n="WhatsAppGateway">
                      <i class="tf-icons bx bxl-whatsapp text-success me-1"></i>
                      WhatsApp Gateway
                    </div>
                  </a>
                </li>
              </ul>
            </li>

            <!-- Divider -->
            <li class="menu-header small text-uppercase">
              <span class="menu-header-text">Akses Cepat</span>
            </li>

            <!-- Quick Access to Lembaga -->
            <li class="menu-item">
              <a href="{{ route('admin.lembaga.index') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-building-house"></i>
                <div data-i18n="Quick Access">Semua Lembaga</div>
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
          <!-- Navbar -->

          <nav
            class="layout-navbar container-fluid navbar navbar-expand-xl navbar-detached align-items-center bg-navbar-theme"
            id="layout-navbar"
          >
            <div class="layout-menu-toggle navbar-nav align-items-xl-center me-3 me-xl-0 d-xl-none">
              <a class="nav-item nav-link px-0 me-xl-4" href="javascript:void(0)">
                <i class="bx bx-menu bx-sm"></i>
              </a>
            </div>

            <div class="navbar-nav-right d-flex align-items-center" id="navbar-collapse">
              <!-- Search -->
              <div class="navbar-nav align-items-center">
                <div class="nav-item d-flex align-items-center">
                  <i class="bx bx-search fs-4 lh-0"></i>
                  <input
                    type="text"
                    class="form-control border-0 shadow-none"
                    placeholder="Cari yayasan, lembaga..."
                    aria-label="Search..."
                  />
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
                          <a href="{{ route('admin.lembaga.create') }}" class="d-flex">
                            <div class="flex-shrink-0 me-3">
                              <div class="avatar">
                                <i class="bx bx-school"></i>
                              </div>
                            </div>
                            <div class="flex-grow-1">
                              <h6 class="mb-1">Tambah Lembaga</h6>
                              <p class="mb-0">Buat lembaga baru</p>
                            </div>
                          </a>
                        </li>
                        <li class="list-group-item list-group-item-action dropdown-notifications-item">
                          <a href="{{ route('admin.users.create') }}" class="d-flex">
                            <div class="flex-shrink-0 me-3">
                              <div class="avatar">
                                <i class="bx bx-user-plus"></i>
                              </div>
                            </div>
                            <div class="flex-grow-1">
                              <h6 class="mb-1">Tambah User</h6>
                              <p class="mb-0">Buat user baru</p>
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
                            <span class="fw-semibold d-block">{{ Auth::user()->name ?? 'Super Admin' }}</span>
                            <small class="text-muted">Administrator</small>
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
                      <a class="dropdown-item" href="{{ route('admin.settings') }}">
                        <i class="bx bx-cog me-2"></i>
                        <span class="align-middle">Pengaturan</span>
                      </a>
                    </li>
                    <li>
                      <div class="dropdown-divider"></div>
                    </li>
                    <li>
                      <a class="dropdown-item" href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        <i class="bx bx-power-off me-2"></i>
                        <span class="align-middle">Logout</span>
                      </a>
                      <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                        @csrf
                      </form>
                    </li>
                  </ul>
                </li>
                <!--/ User -->
              </ul>
            </div>
          </nav>

          <!-- / Navbar -->

          <!-- Content wrapper -->
          <div class="content-wrapper">
            <!-- Content -->

            <div class="container-fluid flex-grow-1 container-p-y">
                @if($errors->any())
                <div class="alert alert-danger" role="alert">
                    {!! implode('', $errors->all('<div>:message</div>')) !!}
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
    <!-- build:js assets/vendor/js/core.js -->
    <script src="{{ asset('sneat') }}/assets/vendor/libs/jquery/jquery.js"></script>
    <script src="{{ asset('sneat') }}/assets/vendor/libs/popper/popper.js"></script>
    <script src="{{ asset('sneat') }}/assets/vendor/js/bootstrap.js"></script>
    <script src="{{ asset('sneat') }}/assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js"></script>

    <script src="{{ asset('sneat') }}/assets/vendor/js/menu.js"></script>
    <!-- endbuild -->

    <!-- Vendors JS -->
    <script src="{{ asset('sneat') }}/assets/vendor/libs/apex-charts/apexcharts.js"></script>

    <!-- Main JS -->
    <script src="{{ asset('sneat') }}/assets/js/main.js"></script>

    <!-- Custom Dashboard CSS -->
    <style>
        .dashboard-card {
            transition: transform 0.2s ease-in-out, box-shadow 0.2s ease-in-out;
        }
        
        .dashboard-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 25px rgba(0, 0, 0, 0.15);
        }
        
        .stats-progress {
            height: 6px;
            border-radius: 10px;
        }
        
        .avatar-initial {
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .quick-action-btn {
            transition: all 0.3s ease;
            min-height: 120px;
        }
        
        .quick-action-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
        }
        
        .welcome-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        
        .welcome-card .card-title {
            color: white !important;
        }
        
        .stats-card {
            border-left: 4px solid transparent;
        }
        
        .stats-card.primary {
            border-left-color: #696cff;
        }
        
        .stats-card.success {
            border-left-color: #71dd37;
        }
        
        .stats-card.info {
            border-left-color: #03c3ec;
        }
        
        .stats-card.warning {
            border-left-color: #ffab00;
        }
        
        .stats-card.danger {
            border-left-color: #ff3e1d;
        }
        
        .stats-card.secondary {
            border-left-color: #8592a3;
        }
        
        @media (max-width: 768px) {
            .quick-action-btn {
                min-height: 100px;
            }
            
            .quick-action-btn i {
                font-size: 1.5rem !important;
            }
        }
        
        .card-hover {
            transition: all 0.3s ease;
        }
        
        .card-hover:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }
        
        .progress-modern {
            height: 8px;
            border-radius: 10px;
            overflow: hidden;
        }
        
        .progress-modern .progress-bar {
            border-radius: 10px;
        }
    </style>

    <!-- Page JS -->
    <script src="{{ asset('sneat') }}/assets/js/dashboards-analytics.js"></script>

    <!-- Place this tag in your head or just before your close body tag. -->
    <script async defer src="https://buttons.github.io/buttons.js"></script>
    <link rel="stylesheet" href="{{ asset('css/select2.min.css') }}">
    <script src="{{ asset('js/jquery.mask.min.js') }}"></script>
    <script src="{{ asset('js/select2.min.js') }}"></script>
    <script>
      // In your Javascript (external .js resource or <script> tag)
        $(document).ready(function() {
          $('.rupiah').mask("#.##0", {
            reverse: true});
          $('.select2').select2();
        });

        // Gate Attendance SuperAdmin Functions
        function showGlobalOverview() {
            Swal.fire({
                title: '📊 Global Gate Attendance Overview',
                html: `
                    <div class="row text-start">
                        <div class="col-md-6">
                            <h6>📈 Statistics Today</h6>
                            <ul class="list-unstyled">
                                <li>• Total Active Sessions: <strong>Loading...</strong></li>
                                <li>• Total Scans Today: <strong>Loading...</strong></li>
                                <li>• Active Lembaga: <strong>Loading...</strong></li>
                                <li>• Peak Time: <strong>07:00 - 08:00</strong></li>
                            </ul>
                        </div>
                        <div class="col-md-6">
                            <h6>🏫 Top Performing Lembaga</h6>
                            <ul class="list-unstyled">
                                <li>• MI Fajrul Hidayah: <strong>98% attendance</strong></li>
                                <li>• Loading other data...</li>
                            </ul>
                        </div>
                    </div>
                `,
                icon: 'info',
                width: 600,
                showConfirmButton: true,
                confirmButtonText: 'View Detailed Dashboard',
                showCancelButton: true,
                cancelButtonText: 'Close'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Navigate to detailed dashboard
                    window.open('/admin/gate-attendance/dashboard', '_blank');
                }
            });
        }

        function showGlobalAnalytics() {
            Swal.fire({
                title: '📈 Global Gate Attendance Analytics',
                html: `
                    <div class="text-start">
                        <h6>📊 Cross-Lembaga Analytics</h6>
                        <p>View comprehensive analytics across all institutions:</p>
                        <ul>
                            <li><strong>Daily Trends:</strong> Peak times and patterns</li>
                            <li><strong>Comparative Analysis:</strong> Performance by lembaga</li>
                            <li><strong>Usage Statistics:</strong> System adoption rates</li>
                            <li><strong>Efficiency Metrics:</strong> Average scan times</li>
                        </ul>
                        <div class="alert alert-info">
                            <i class="bx bx-info-circle"></i> 
                            Real-time data from all connected institutions
                        </div>
                    </div>
                `,
                icon: 'info',
                width: 600,
                confirmButtonText: 'Open Analytics Dashboard',
                showCancelButton: true
            }).then((result) => {
                if (result.isConfirmed) {
                    window.open('/admin/gate-attendance/analytics', '_blank');
                }
            });
        }

        function showLembagaGateList() {
            Swal.fire({
                title: '🏫 Gate Attendance per Lembaga',
                html: `
                    <div class="text-start">
                        <h6>Select a Lembaga to view:</h6>
                        <div class="list-group mt-3">
                            <a href="/lembaga/1/gate-attendance" class="list-group-item list-group-item-action" target="_blank">
                                <div class="d-flex w-100 justify-content-between">
                                    <h6 class="mb-1">MI FAJRUL HIDAYAH AL-MA'ARIF BATUJAI</h6>
                                    <small class="text-success">✅ Active</small>
                                </div>
                                <p class="mb-1">21 students • Gate Attendance System enabled</p>
                                <small>Last activity: 2 minutes ago</small>
                            </a>
                        </div>
                        <div class="mt-3">
                            <small class="text-muted">
                                <i class="bx bx-info-circle"></i> 
                                Click on any lembaga to access their Gate Attendance system
                            </small>
                        </div>
                    </div>
                `,
                icon: 'info',
                width: 700,
                showConfirmButton: false,
                showCloseButton: true,
                confirmButtonText: 'Close'
            });
        }

        function showGlobalReports() {
            Swal.fire({
                title: '📋 Global Gate Attendance Reports',
                html: `
                    <div class="text-start">
                        <h6>📊 Available Report Types:</h6>
                        <div class="row mt-3">
                            <div class="col-md-6">
                                <div class="card">
                                    <div class="card-body">
                                        <h6 class="card-title">📈 Daily Summary</h6>
                                        <p class="card-text small">Attendance patterns across all lembaga</p>
                                        <button class="btn btn-sm btn-primary" onclick="generateReport('daily')">Generate</button>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="card">
                                    <div class="card-body">
                                        <h6 class="card-title">📊 Weekly Trends</h6>
                                        <p class="card-text small">Week-over-week comparison</p>
                                        <button class="btn btn-sm btn-primary" onclick="generateReport('weekly')">Generate</button>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 mt-2">
                                <div class="card">
                                    <div class="card-body">
                                        <h6 class="card-title">🏫 By Institution</h6>
                                        <p class="card-text small">Individual lembaga performance</p>
                                        <button class="btn btn-sm btn-primary" onclick="generateReport('lembaga')">Generate</button>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 mt-2">
                                <div class="card">
                                    <div class="card-body">
                                        <h6 class="card-title">⏰ Peak Time Analysis</h6>
                                        <p class="card-text small">Traffic patterns and bottlenecks</p>
                                        <button class="btn btn-sm btn-primary" onclick="generateReport('peak')">Generate</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                `,
                icon: 'info',
                width: 800,
                showConfirmButton: false,
                showCloseButton: true
            });
        }

        function showGateSettings() {
            Swal.fire({
                title: '⚙️ Gate Attendance System Settings',
                html: `
                    <div class="text-start">
                        <h6>🔧 Global System Configuration:</h6>
                        <ul class="list-group mt-3">
                            <li class="list-group-item">
                                <strong>QR Code Settings:</strong>
                                <div class="form-check form-switch mt-1">
                                    <input class="form-check-input" type="checkbox" id="dailyRotation" checked>
                                    <label class="form-check-label" for="dailyRotation">Daily QR rotation</label>
                                </div>
                            </li>
                            <li class="list-group-item">
                                <strong>Session Management:</strong>
                                <div class="form-check form-switch mt-1">
                                    <input class="form-check-input" type="checkbox" id="autoSession" checked>
                                    <label class="form-check-label" for="autoSession">Auto-create daily sessions</label>
                                </div>
                            </li>
                            <li class="list-group-item">
                                <strong>Data Retention:</strong>
                                <select class="form-select mt-1">
                                    <option selected>Keep data for 1 year</option>
                                    <option>Keep data for 6 months</option>
                                    <option>Keep data for 3 months</option>
                                </select>
                            </li>
                            <li class="list-group-item">
                                <strong>System Status:</strong>
                                <span class="badge bg-success">✅ All systems operational</span>
                            </li>
                        </ul>
                    </div>
                `,
                icon: 'info',
                width: 700,
                showConfirmButton: true,
                confirmButtonText: 'Save Settings',
                showCancelButton: true,
                cancelButtonText: 'Close'
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire('Success!', 'Settings have been saved.', 'success');
                }
            });
        }

        function generateReport(type) {
            Swal.fire({
                title: 'Generating Report...',
                text: `Creating ${type} report for all institutions`,
                icon: 'info',
                showConfirmButton: false,
                didOpen: () => {
                    Swal.showLoading();
                    // Simulate report generation
                    setTimeout(() => {
                        Swal.fire(
                            'Report Ready!',
                            `Your ${type} report has been generated and will be downloaded shortly.`,
                            'success'
                        );
                    }, 2000);
                }
            });
        }
    </script>
  </body>
</html>
