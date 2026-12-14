<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no" name="viewport">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <meta name="theme-color" content="#5b6be8">
  <link rel="manifest" href="{{ asset('manifest.json') }}">
  <title>ERP UD. Erick Tobing — Sistem Informasi Enterprise</title>

  <!-- General CSS Files -->
  <link rel="stylesheet" href="{{ asset('assets/modules/bootstrap/css/bootstrap.min.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/modules/fontawesome/css/all.min.css') }}">

  <!-- Template CSS -->
  <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/css/components.css') }}">

  <!-- Dual-Mode Responsive Mobile App CSS -->
  <link rel="stylesheet" href="{{ asset('assets/css/mobile-mode.css') }}">

  <script src="https://code.jquery.com/jquery-3.7.0.min.js" integrity="sha256-2Pmvv0kuTBOenSvLm6bvfBSSHrUJ+3A7x6P5Ebd07/g=" crossorigin="anonymous"></script>

  <!-- Select2 -->
  <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

  <!-- Datatable Jquery -->
  <link rel="stylesheet" href="//cdn.datatables.net/1.13.4/css/jquery.dataTables.min.css">
  <link rel="stylesheet" href="https://cdn.datatables.net/datetime/1.4.1/css/dataTables.dateTime.min.css">
</head>

<body>
  {{-- Pre-render instant mode check to prevent desktop/mobile layout flash --}}
  <script>
    (function(){
      try {
        var m = localStorage.getItem('erp_view_mode') || 'auto';
        if (m === 'mobile' || (m === 'auto' && window.innerWidth <= 768)) {
          document.body.classList.add('erp-mobile-mode');
        }
      } catch(e) {}
    })();
  </script>

  @php $role = auth()->user()?->role?->role; @endphp
  <div id="app">
    <div class="main-wrapper main-wrapper-1">
      <div class="navbar-bg"></div>
      <nav class="navbar navbar-expand-lg main-navbar">
        <div class="d-flex align-items-center mr-auto">
          <ul class="navbar-nav mr-2">
            <li><a href="#" data-toggle="sidebar" class="nav-link nav-link-lg"><i class="fas fa-bars"></i></a></li>
          </ul>
          <a href="/" class="mobile-app-brand">
            <i class="fas fa-seedling"></i>
            <span>UD. Erick Tobing</span>
          </a>
          <span class="text-white font-weight-bold d-none d-md-inline desktop-brand-text">ERP Terintegrasi — UD. Erick Tobing</span>
        </div>

        <ul class="navbar-nav navbar-right align-items-center">
          {{-- Dual-Mode Switcher (Otomatis / Desktop / Mobile) --}}
          <li class="dropdown mr-2">
            <a href="#" data-toggle="dropdown" class="btn btn-light btn-sm mode-switcher-btn dropdown-toggle" title="Ganti Mode Tampilan">
              <i id="modeSwitcherIcon" class="fas fa-desktop"></i>
              <span id="modeSwitcherLabel">Auto</span>
            </a>
            <div class="dropdown-menu dropdown-menu-right">
              <div class="dropdown-title">Mode Tampilan</div>
              <a href="#" class="dropdown-item has-icon" data-set-mode="auto">
                <i class="fas fa-magic text-primary"></i> Otomatis (Sesuai Layar)
              </a>
              <a href="#" class="dropdown-item has-icon" data-set-mode="desktop">
                <i class="fas fa-desktop text-info"></i> Mode Desktop
              </a>
              <a href="#" class="dropdown-item has-icon" data-set-mode="mobile">
                <i class="fas fa-mobile-alt text-success"></i> Mode Mobile App
              </a>
            </div>
          </li>

          @if(in_array($role, ['superadmin', 'driver']))
          <li class="nav-item mr-2 mobile-hide-btn">
            <a href="{{ route('mobile-sales.index') }}" class="btn btn-warning btn-sm font-weight-bold text-dark">
              <i class="fas fa-wifi"></i> Sales Offline PWA
            </a>
          </li>
          @endif

          <li class="dropdown">
            <a href="#" data-toggle="dropdown" class="nav-link dropdown-toggle nav-link-lg nav-link-user">
              <img alt="image" src="{{ asset('assets/img/avatar/avatar-1.png') }}" class="rounded-circle mr-1">
              <div class="d-sm-none d-lg-inline-block">Hi, {{ auth()->user()->name }}</div>
            </a>
            <div class="dropdown-menu dropdown-menu-right">
              <div class="dropdown-title text-uppercase">{{ auth()->user()->name }} ({{ $role }})</div>
              <a href="/ubah-password" class="dropdown-item has-icon">
                <i class="fas fa-lock"></i> Ubah Password
              </a>
              <div class="dropdown-divider"></div>
              <a class="dropdown-item has-icon text-danger" href="{{ route('logout') }}"
                onclick="event.preventDefault();
                  Swal.fire({
                    title: 'Konfirmasi Keluar',
                    text: 'Apakah Anda yakin ingin keluar?',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Ya, Keluar!'
                  }).then((result) => {
                    if (result.isConfirmed) {
                      document.getElementById('logout-form').submit();
                    }
                  });">
                <i class="fas fa-sign-out-alt"></i> Keluar
              </a>
              <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>
            </div>
          </li>
        </ul>
      </nav>

      {{-- DESKTOP SIDEBAR --}}
      <div class="main-sidebar sidebar-style-2">
        <aside id="sidebar-wrapper">
          <div class="sidebar-brand">
            <a href="/">UD. ERICK TOBING</a>
          </div>
          <div class="sidebar-brand sidebar-brand-sm">
            <a href="/">ET</a>
          </div>

          <ul class="sidebar-menu">
            <li class="{{ Request::is('/') || Request::is('dashboard') ? 'active' : '' }}">
              <a class="nav-link" href="/"><i class="fas fa-fire"></i><span>Dashboard</span></a>
            </li>

            {{-- MODUL 1: PURCHASING --}}
            @if(in_array($role, ['superadmin', 'purchasing', 'admin gudang']))
              <li class="menu-header">PURCHASING (PENGADAAN)</li>
              <li class="{{ Request::is('pembelian*') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('pembelian.index') }}"><i class="fas fa-shopping-cart"></i><span>Pembelian (PO &amp; QC)</span></a>
              </li>
              <li class="{{ Request::is('supplier*') ? 'active' : '' }}">
                <a class="nav-link" href="/supplier"><i class="fas fa-tractor"></i><span>Data Supplier</span></a>
              </li>
            @endif

            {{-- MODUL 2: WAREHOUSE & BATCH FIFO --}}
            @if(in_array($role, ['superadmin', 'warehouse', 'admin gudang', 'kepala gudang']))
              <li class="menu-header">WAREHOUSE &amp; FIFO</li>
              <li class="{{ Request::is('batch-stok*') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('batch-stok.index') }}"><i class="fas fa-boxes"></i><span>Batch FIFO &amp; Susut</span></a>
              </li>
              @if(in_array($role, ['superadmin', 'warehouse', 'admin gudang']))
              <li class="dropdown {{ Request::is('barang') || Request::is('jenis-barang') || Request::is('satuan-barang') ? 'active' : '' }}">
                <a href="#" class="nav-link has-dropdown" data-toggle="dropdown"><i class="fas fa-cubes"></i><span>Master Komoditas</span></a>
                <ul class="dropdown-menu">
                  <li class="{{ Request::is('barang') ? 'active' : '' }}"><a class="nav-link" href="/barang">Daftar Komoditas</a></li>
                  <li class="{{ Request::is('jenis-barang') ? 'active' : '' }}"><a class="nav-link" href="/jenis-barang">Jenis Komoditas</a></li>
                  <li class="{{ Request::is('satuan-barang') ? 'active' : '' }}"><a class="nav-link" href="/satuan-barang">Satuan</a></li>
                </ul>
              </li>
              @endif
            @endif

            {{-- MODUL 3 & 4: LOGISTICS, FLEET & SALES --}}
            @if(in_array($role, ['superadmin', 'warehouse', 'driver', 'hr', 'admin gudang', 'finance']))
              <li class="menu-header">LOGISTIK &amp; PENJUALAN</li>
              @if(in_array($role, ['superadmin', 'warehouse', 'hr', 'admin gudang']))
              <li class="{{ Request::is('armada*') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('armada.index') }}"><i class="fas fa-truck"></i><span>Armada (Fleet)</span></a>
              </li>
              @endif
              @if(in_array($role, ['superadmin', 'warehouse', 'driver', 'admin gudang', 'finance']))
              <li class="{{ Request::is('dispatch*') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('dispatch.index') }}"><i class="fas fa-dolly"></i><span>Handover / Dispatch</span></a>
              </li>
              @endif
              @if(in_array($role, ['superadmin', 'driver']))
              <li class="{{ Request::is('mobile-sales*') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('mobile-sales.index') }}"><i class="fas fa-mobile-alt"></i><span>Mobile Sales (Offline)</span></a>
              </li>
              @endif
              @if(in_array($role, ['superadmin', 'driver', 'finance', 'warehouse']))
              <li class="{{ Request::is('penjualan*') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('penjualan.index') }}"><i class="fas fa-receipt"></i><span>Penjualan Lapangan</span></a>
              </li>
              @endif
              @if(in_array($role, ['superadmin', 'finance', 'warehouse', 'admin gudang']))
              <li class="{{ Request::is('customer*') ? 'active' : '' }}">
                <a class="nav-link" href="/customer"><i class="fas fa-store"></i><span>Pelanggan &amp; Limit</span></a>
              </li>
              @endif
            @endif

            {{-- MODUL 5: FINANCE & ACCOUNTING --}}
            @if(in_array($role, ['superadmin', 'finance', 'kepala gudang']))
              <li class="menu-header">FINANCE &amp; ACCOUNTING</li>
              @if(in_array($role, ['superadmin', 'finance']))
              <li class="{{ Request::is('setoran-kas*') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('setoran-kas.index') }}"><i class="fas fa-cash-register"></i><span>Rekonsiliasi Setoran</span></a>
              </li>
              <li class="{{ Request::is('hutang-piutang*') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('hutang-piutang.index') }}"><i class="fas fa-book"></i><span>Hutang &amp; Piutang</span></a>
              </li>
              <li class="{{ Request::is('jurnal-keuangan*') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('jurnal-keuangan.index') }}"><i class="fas fa-file-invoice-dollar"></i><span>Jurnal Keuangan</span></a>
              </li>
              @endif
              <li class="{{ Request::is('laporan-laba-rugi*') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('laporan-laba-rugi.index') }}"><i class="fas fa-chart-line"></i><span>Laporan Laba Rugi</span></a>
              </li>
            @endif

            {{-- MODUL 6: HRM & PAYROLL --}}
            @if(in_array($role, ['superadmin', 'hr']))
              <li class="menu-header">HRM &amp; PAYROLL</li>
              <li class="{{ Request::is('hrm/pegawai*') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('hrm.pegawai') }}"><i class="fas fa-id-badge"></i><span>Data Pegawai</span></a>
              </li>
              <li class="{{ Request::is('hrm/presensi*') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('hrm.presensi') }}"><i class="fas fa-calendar-check"></i><span>Presensi &amp; Rute</span></a>
              </li>
              <li class="{{ Request::is('hrm/payroll*') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('hrm.payroll') }}"><i class="fas fa-money-check-alt"></i><span>Penggajian (Payroll)</span></a>
              </li>
            @endif

            {{-- LAPORAN STOK --}}
            @if(in_array($role, ['superadmin', 'kepala gudang', 'admin gudang', 'warehouse']))
              <li class="menu-header">LAPORAN STOK</li>
              <li class="{{ Request::is('laporan-stok*') ? 'active' : '' }}"><a class="nav-link" href="/laporan-stok"><i class="fas fa-file-alt"></i><span>Laporan Stok</span></a></li>
            @endif

            {{-- SISTEM, KEBIJAKAN & AUDIT TRAIL --}}
            @if(in_array($role, ['superadmin', 'kepala gudang']))
              <li class="menu-header">ADMINISTRASI &amp; AUDIT</li>
              @if($role === 'superadmin')
              <li class="{{ Request::is('settings*') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('settings.index') }}"><i class="fas fa-sliders-h"></i><span>Kebijakan &amp; Backup</span></a>
              </li>
              <li class="{{ Request::is('data-pengguna*') ? 'active' : '' }}">
                <a class="nav-link" href="/data-pengguna"><i class="fas fa-users"></i><span>Akun Pengguna</span></a>
              </li>
              <li class="{{ Request::is('hak-akses*') ? 'active' : '' }}">
                <a class="nav-link" href="/hak-akses"><i class="fas fa-user-lock"></i><span>Hak Akses (RBAC)</span></a>
              </li>
              @endif
              <li class="{{ Request::is('aktivitas-user*') ? 'active' : '' }}">
                <a class="nav-link" href="/aktivitas-user"><i class="fas fa-history"></i><span>Audit Trail Log</span></a>
              </li>
            @endif
          </ul>
        </aside>
      </div>

      <!-- Main Content -->
      <div class="main-content">
        <section class="section">
          @yield('content')
          <div class="section-body"></div>
        </section>
      </div>

      <footer class="main-footer">
        <div class="footer-left">
          Copyright 2026 &copy; Kelompok 2 S1 TI USU — ERP UD. Erick Tobing
        </div>
        <div class="footer-right">v2.1 Dual-Mode ERP</div>
      </footer>

      {{-- ==================== MOBILE BOTTOM NAVIGATION (ROLE-AWARE, SAME ROUTES) ==================== --}}
      <nav class="mobile-bottom-nav" aria-label="Mobile Navigation">
        <a href="/" class="{{ Request::is('/') || Request::is('dashboard') ? 'active' : '' }}">
          <i class="fas fa-home"></i><span>Home</span>
        </a>

        @if($role === 'superadmin')
          <a href="{{ route('batch-stok.index') }}" class="{{ Request::is('batch-stok*') ? 'active' : '' }}">
            <i class="fas fa-boxes"></i><span>Batch</span>
          </a>
          <a href="{{ route('dispatch.index') }}" class="{{ Request::is('dispatch*') ? 'active' : '' }}">
            <i class="fas fa-truck"></i><span>Dispatch</span>
          </a>
          <a href="{{ route('setoran-kas.index') }}" class="{{ Request::is('setoran-kas*') ? 'active' : '' }}">
            <i class="fas fa-cash-register"></i><span>Rekon</span>
          </a>
        @elseif($role === 'purchasing')
          <a href="{{ route('pembelian.index') }}" class="{{ Request::is('pembelian*') ? 'active' : '' }}">
            <i class="fas fa-shopping-cart"></i><span>Beli PO</span>
          </a>
          <a href="/supplier" class="{{ Request::is('supplier*') ? 'active' : '' }}">
            <i class="fas fa-tractor"></i><span>Supplier</span>
          </a>
        @elseif($role === 'warehouse' || $role === 'admin gudang')
          <a href="{{ route('batch-stok.index') }}" class="{{ Request::is('batch-stok*') ? 'active' : '' }}">
            <i class="fas fa-boxes"></i><span>Batch</span>
          </a>
          <a href="{{ route('dispatch.index') }}" class="{{ Request::is('dispatch*') ? 'active' : '' }}">
            <i class="fas fa-dolly"></i><span>Dispatch</span>
          </a>
          <a href="{{ route('armada.index') }}" class="{{ Request::is('armada*') ? 'active' : '' }}">
            <i class="fas fa-truck"></i><span>Armada</span>
          </a>
        @elseif($role === 'driver')
          <a href="{{ route('mobile-sales.index') }}" class="{{ Request::is('mobile-sales*') ? 'active' : '' }}">
            <i class="fas fa-cash-register"></i><span>Jual PWA</span>
          </a>
          <a href="{{ route('dispatch.index') }}" class="{{ Request::is('dispatch*') ? 'active' : '' }}">
            <i class="fas fa-truck"></i><span>Muatan</span>
          </a>
          <a href="{{ route('penjualan.index') }}" class="{{ Request::is('penjualan*') ? 'active' : '' }}">
            <i class="fas fa-receipt"></i><span>Riwayat</span>
          </a>
        @elseif($role === 'finance')
          <a href="{{ route('setoran-kas.index') }}" class="{{ Request::is('setoran-kas*') ? 'active' : '' }}">
            <i class="fas fa-cash-register"></i><span>Rekon</span>
          </a>
          <a href="{{ route('hutang-piutang.index') }}" class="{{ Request::is('hutang-piutang*') ? 'active' : '' }}">
            <i class="fas fa-book"></i><span>Kasbon</span>
          </a>
          <a href="{{ route('laporan-laba-rugi.index') }}" class="{{ Request::is('laporan-laba-rugi*') ? 'active' : '' }}">
            <i class="fas fa-chart-line"></i><span>Laba Rugi</span>
          </a>
        @elseif($role === 'hr')
          <a href="{{ route('hrm.pegawai') }}" class="{{ Request::is('hrm/pegawai*') ? 'active' : '' }}">
            <i class="fas fa-id-badge"></i><span>Pegawai</span>
          </a>
          <a href="{{ route('hrm.presensi') }}" class="{{ Request::is('hrm/presensi*') ? 'active' : '' }}">
            <i class="fas fa-calendar-check"></i><span>Presensi</span>
          </a>
          <a href="{{ route('hrm.payroll') }}" class="{{ Request::is('hrm/payroll*') ? 'active' : '' }}">
            <i class="fas fa-money-check-alt"></i><span>Payroll</span>
          </a>
        @else
          <a href="{{ route('batch-stok.index') }}" class="{{ Request::is('batch-stok*') ? 'active' : '' }}">
            <i class="fas fa-boxes"></i><span>Batch</span>
          </a>
          <a href="/laporan-stok" class="{{ Request::is('laporan-stok*') ? 'active' : '' }}">
            <i class="fas fa-file-alt"></i><span>Stok</span>
          </a>
        @endif

        <button type="button" id="btnMobileDrawerOpen">
          <i class="fas fa-th-large"></i><span>Menu</span>
        </button>
      </nav>

      {{-- ==================== MOBILE SLIDE-UP FULL MENU SHEET ==================== --}}
      <div id="mobileDrawerBackdrop" class="mobile-drawer-backdrop"></div>
      <div id="mobileDrawerSheet" class="mobile-drawer-sheet">
        <div class="mobile-drawer-handle"></div>
        <div class="d-flex justify-content-between align-items-center mb-2">
          <div>
            <h6 class="mb-0 font-weight-bold text-primary">Menu ERP UD. Erick Tobing</h6>
            <small class="text-muted text-uppercase">{{ auth()->user()->name }} &bull; {{ $role }}</small>
          </div>
          <button type="button" id="btnMobileDrawerClose" class="btn btn-sm btn-light rounded-circle">
            <i class="fas fa-times"></i>
          </button>
        </div>

        @if(in_array($role, ['superadmin', 'purchasing', 'admin gudang']))
          <div class="mobile-menu-group-title">Purchasing (Pengadaan)</div>
          <div class="mobile-menu-grid">
            <a href="{{ route('pembelian.index') }}" class="mobile-menu-tile {{ Request::is('pembelian*') ? 'active' : '' }}">
              <i class="fas fa-shopping-cart"></i><span>Pembelian PO</span>
            </a>
            <a href="/supplier" class="mobile-menu-tile {{ Request::is('supplier*') ? 'active' : '' }}">
              <i class="fas fa-tractor"></i><span>Supplier</span>
            </a>
          </div>
        @endif

        @if(in_array($role, ['superadmin', 'warehouse', 'admin gudang', 'kepala gudang']))
          <div class="mobile-menu-group-title">Warehouse &amp; FIFO</div>
          <div class="mobile-menu-grid">
            <a href="{{ route('batch-stok.index') }}" class="mobile-menu-tile {{ Request::is('batch-stok*') ? 'active' : '' }}">
              <i class="fas fa-boxes"></i><span>Batch FIFO</span>
            </a>
            @if(in_array($role, ['superadmin', 'warehouse', 'admin gudang']))
            <a href="/barang" class="mobile-menu-tile {{ Request::is('barang') ? 'active' : '' }}">
              <i class="fas fa-cubes"></i><span>Komoditas</span>
            </a>
            <a href="/jenis-barang" class="mobile-menu-tile {{ Request::is('jenis-barang') ? 'active' : '' }}">
              <i class="fas fa-tags"></i><span>Jenis</span>
            </a>
            <a href="/satuan-barang" class="mobile-menu-tile {{ Request::is('satuan-barang') ? 'active' : '' }}">
              <i class="fas fa-balance-scale"></i><span>Satuan</span>
            </a>
            @endif
            <a href="/laporan-stok" class="mobile-menu-tile {{ Request::is('laporan-stok*') ? 'active' : '' }}">
              <i class="fas fa-file-alt"></i><span>Lap. Stok</span>
            </a>
          </div>
        @endif

        @if(in_array($role, ['superadmin', 'warehouse', 'driver', 'hr', 'admin gudang', 'finance']))
          <div class="mobile-menu-group-title">Logistik &amp; Penjualan</div>
          <div class="mobile-menu-grid">
            @if(in_array($role, ['superadmin', 'warehouse', 'hr', 'admin gudang']))
            <a href="{{ route('armada.index') }}" class="mobile-menu-tile {{ Request::is('armada*') ? 'active' : '' }}">
              <i class="fas fa-truck"></i><span>Armada</span>
            </a>
            @endif
            @if(in_array($role, ['superadmin', 'warehouse', 'driver', 'admin gudang', 'finance']))
            <a href="{{ route('dispatch.index') }}" class="mobile-menu-tile {{ Request::is('dispatch*') ? 'active' : '' }}">
              <i class="fas fa-dolly"></i><span>Dispatch</span>
            </a>
            @endif
            @if(in_array($role, ['superadmin', 'driver']))
            <a href="{{ route('mobile-sales.index') }}" class="mobile-menu-tile {{ Request::is('mobile-sales*') ? 'active' : '' }}">
              <i class="fas fa-mobile-alt text-success"></i><span>Sales Offline</span>
            </a>
            @endif
            @if(in_array($role, ['superadmin', 'driver', 'finance', 'warehouse']))
            <a href="{{ route('penjualan.index') }}" class="mobile-menu-tile {{ Request::is('penjualan*') ? 'active' : '' }}">
              <i class="fas fa-receipt"></i><span>Penjualan</span>
            </a>
            @endif
            @if(in_array($role, ['superadmin', 'finance', 'warehouse', 'admin gudang']))
            <a href="/customer" class="mobile-menu-tile {{ Request::is('customer*') ? 'active' : '' }}">
              <i class="fas fa-store"></i><span>Pelanggan</span>
            </a>
            @endif
          </div>
        @endif

        @if(in_array($role, ['superadmin', 'finance', 'kepala gudang']))
          <div class="mobile-menu-group-title">Finance &amp; Accounting</div>
          <div class="mobile-menu-grid">
            @if(in_array($role, ['superadmin', 'finance']))
            <a href="{{ route('setoran-kas.index') }}" class="mobile-menu-tile {{ Request::is('setoran-kas*') ? 'active' : '' }}">
              <i class="fas fa-cash-register"></i><span>Rekonsiliasi</span>
            </a>
            <a href="{{ route('hutang-piutang.index') }}" class="mobile-menu-tile {{ Request::is('hutang-piutang*') ? 'active' : '' }}">
              <i class="fas fa-book"></i><span>Hutang/Kasbon</span>
            </a>
            <a href="{{ route('jurnal-keuangan.index') }}" class="mobile-menu-tile {{ Request::is('jurnal-keuangan*') ? 'active' : '' }}">
              <i class="fas fa-file-invoice-dollar"></i><span>Jurnal Kas</span>
            </a>
            @endif
            <a href="{{ route('laporan-laba-rugi.index') }}" class="mobile-menu-tile {{ Request::is('laporan-laba-rugi*') ? 'active' : '' }}">
              <i class="fas fa-chart-line"></i><span>Laba Rugi</span>
            </a>
          </div>
        @endif

        @if(in_array($role, ['superadmin', 'hr']))
          <div class="mobile-menu-group-title">HRM &amp; Payroll</div>
          <div class="mobile-menu-grid">
            <a href="{{ route('hrm.pegawai') }}" class="mobile-menu-tile {{ Request::is('hrm/pegawai*') ? 'active' : '' }}">
              <i class="fas fa-id-badge"></i><span>Pegawai</span>
            </a>
            <a href="{{ route('hrm.presensi') }}" class="mobile-menu-tile {{ Request::is('hrm/presensi*') ? 'active' : '' }}">
              <i class="fas fa-calendar-check"></i><span>Presensi</span>
            </a>
            <a href="{{ route('hrm.payroll') }}" class="mobile-menu-tile {{ Request::is('hrm/payroll*') ? 'active' : '' }}">
              <i class="fas fa-money-check-alt"></i><span>Payroll</span>
            </a>
          </div>
        @endif

        @if(in_array($role, ['superadmin', 'kepala gudang']))
          <div class="mobile-menu-group-title">Administrasi &amp; Audit</div>
          <div class="mobile-menu-grid">
            @if($role === 'superadmin')
            <a href="{{ route('settings.index') }}" class="mobile-menu-tile {{ Request::is('settings*') ? 'active' : '' }}">
              <i class="fas fa-sliders-h"></i><span>Kebijakan</span>
            </a>
            <a href="/data-pengguna" class="mobile-menu-tile {{ Request::is('data-pengguna*') ? 'active' : '' }}">
              <i class="fas fa-users"></i><span>Pengguna</span>
            </a>
            <a href="/hak-akses" class="mobile-menu-tile {{ Request::is('hak-akses*') ? 'active' : '' }}">
              <i class="fas fa-user-lock"></i><span>RBAC Role</span>
            </a>
            @endif
            <a href="/aktivitas-user" class="mobile-menu-tile {{ Request::is('aktivitas-user*') ? 'active' : '' }}">
              <i class="fas fa-history"></i><span>Audit Log</span>
            </a>
          </div>
        @endif

        <div class="mt-3 pt-3 border-top d-flex justify-content-between">
          <button type="button" class="btn btn-outline-primary btn-sm" data-set-mode="desktop">
            <i class="fas fa-desktop"></i> Pindah ke Desktop
          </button>
          <button type="button" class="btn btn-outline-secondary btn-sm" data-set-mode="auto">
            <i class="fas fa-magic"></i> Mode Otomatis
          </button>
        </div>
      </div>
    </div>
  </div>

  <!-- General JS Scripts -->
  <script src="{{ asset('assets/modules/jquery.min.js') }}"></script>
  <script src="{{ asset('assets/modules/popper.js') }}"></script>
  <script src="{{ asset('assets/modules/tooltip.js') }}"></script>
  <script src="{{ asset('assets/modules/bootstrap/js/bootstrap.min.js') }}"></script>
  <script src="{{ asset('assets/modules/nicescroll/jquery.nicescroll.min.js') }}"></script>
  <script src="{{ asset('assets/modules/moment.min.js') }}"></script>
  <script src="{{ asset('assets/js/stisla.js') }}"></script>

  <!-- Select2 & jQuery UI -->
  <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
  <script src="https://code.jquery.com/ui/1.13.2/jquery-ui.min.js" integrity="sha256-lSjKY0/srUM9BE3dPm+c4fBo1dky2v27Gdjm2uoZaL0=" crossorigin="anonymous"></script>

  <!-- Template JS File -->
  <script src="{{ asset('assets/js/scripts.js') }}"></script>
  <script src="{{ asset('assets/js/custom.js') }}"></script>

  <!-- Datatables -->
  <script type="text/javascript" src="//cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>

  <!-- Sweet Alert -->
  @include('sweetalert::alert')
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>

  <!-- Day Js -->
  <script src="https://cdn.jsdelivr.net/npm/dayjs@1/dayjs.min.js"></script>

  <!-- Dual-Mode Auto Desktop/Mobile Script -->
  <script src="{{ asset('assets/js/mobile-mode.js') }}"></script>

  @stack('scripts')
</body>
</html>
