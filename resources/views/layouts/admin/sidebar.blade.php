<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Sidebar E-PAMSIMAS</title>
  <link
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css"
    rel="stylesheet"
  />

  <style>
    body {
      margin: 0;
      font-family: Arial, sans-serif;
    }

    .main-sidebar {
      width: 250px;
      height: 100vh;
      background: #fff;
      border-right: 1px solid #ddd;
      position: fixed;
      padding-top: 10px;
      display: flex;
      flex-direction: column;
    }

    #sidebar-wrapper {
      flex: 1;
      overflow-y: auto;
    }

    .sidebar-brand {
      text-align: center;
      margin-bottom: 35px;
      margin-top: -10px;
    }

    .sidebar-brand img {
      height: 125px;
      width: auto;
      display: block;
      margin: 0 auto 8px auto;
    }

    .menu-title {
      text-align: left;
      font-size: 11px;
      font-weight: bold;
      letter-spacing: 1px;
      color: #6c757d;
      padding: 8px 20px;
      margin-top: 5px;
      margin-bottom: 5px;
    }

    .sidebar-menu {
      list-style: none;
      margin: 0;
      padding: 0;
    }

    .sidebar-menu li {
      margin: 3px 10px;
    }

    .sidebar-menu li a {
      display: flex;
      align-items: center;
      padding: 5px 15px;
      color: #444;
      font-weight: 500;
      transition: all 0.3s ease;
      border-radius: 12px;
      text-decoration: none;
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
    }

    .sidebar-menu li a i {
      font-size: 18px;
      width: 25px;
      text-align: center;
      margin-right: 10px;
      color: #6c757d;
      transition: color 0.3s;
      flex-shrink: 0;
    }

    /* Hover */
    .sidebar-menu li a:hover {
      background: linear-gradient(90deg, #a78bfa, #7c3aed);
      color: #fff !important;
      transform: translateX(4px);
      border-radius: 12px;
      box-shadow: 0 2px 6px rgba(0, 0, 0, 0.05);
    }
    .sidebar-menu li a:hover i {
      color: #fff !important;
    }

    /* Aktif selalu ungu */
    .sidebar-menu li.active > a {
      background: linear-gradient(90deg, #a78bfa, #7c3aed);
      color: #fff !important;
      font-weight: 600;
      border-radius: 12px;
      box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
      transform: none;
    }
    .sidebar-menu li.active > a i {
      color: #fff !important;
    }

    /* Angka merah minimalis, tanpa shape */
    .badge-count {
      color: #ff3b3b;
      font-size: 13px;
      font-weight: 700;
      margin-left: 8px;
      background: none;
      padding: 0;
      letter-spacing: 0.5px;
    }

    /* Sidebar Copyright */
    .sidebar-footer {
      padding: 20px;
      border-top: 1px solid #eee;
      text-align: center;
    }

    .sidebar-copyright {
      font-size: 12px;
      color: #9ca3af;
      line-height: 1.5;
      margin: 0;
      word-break: break-word;
      overflow-wrap: break-word;
    }

    .sidebar-copyright a {
      color: #7c3aed;
      text-decoration: none;
      transition: color 0.3s ease;
    }

    .sidebar-copyright a:hover {
      color: #a78bfa;
      text-decoration: underline;
    }

    /* Responsive untuk tablet */
    @media (max-width: 1024px) {
      .main-sidebar {
        width: 220px;
      }

      .sidebar-menu li a {
        padding: 8px 12px;
        font-size: 14px;
      }

      .sidebar-menu li a i {
        font-size: 16px;
        margin-right: 8px;
      }

      .sidebar-brand img {
        height: 100px;
      }

      .sidebar-footer {
        padding: 15px;
      }

      .sidebar-copyright {
        font-size: 11px;
        line-height: 1.4;
      }
    }

    /* Responsive untuk mobile landscape */
    @media (max-width: 768px) {
      .main-sidebar {
        width: 200px;
        padding-top: 5px;
      }

      .sidebar-brand {
        margin-bottom: 10px;
      }

      .sidebar-brand img {
        height: 80px;
        margin: 0 auto 5px auto;
      }

      .menu-title {
        font-size: 10px;
        padding: 6px 15px;
        margin-top: 10px;
        margin-bottom: 3px;
      }

      .sidebar-menu li {
        margin: 4px 5px;
      }

      .sidebar-menu li a {
        padding: 8px 10px;
        font-size: 13px;
      }

      .sidebar-menu li a i {
        font-size: 15px;
        width: 20px;
        margin-right: 6px;
      }

      .badge-count {
        font-size: 11px;
        margin-left: 4px;
      }

      .sidebar-footer {
        padding: 12px 10px;
      }

      .sidebar-copyright {
        font-size: 10px;
        line-height: 1.3;
      }
    }

    /* Responsive untuk mobile kecil */
    @media (max-width: 480px) {
      .main-sidebar {
        width: 100%;
        height: auto;
        position: relative;
        border-right: none;
        border-bottom: 1px solid #ddd;
        flex-direction: row;
        overflow-x: auto;
        padding-top: 0;
      }

      #sidebar-wrapper {
        display: flex;
        flex: 1;
        overflow-y: visible;
        overflow-x: auto;
        align-items: center;
      }

      .sidebar-brand {
        display: none;
      }

      .menu-title {
        display: none;
      }

      .sidebar-menu {
        display: flex;
        flex-direction: row;
        gap: 0;
      }

      .sidebar-menu li {
        margin: 0;
        min-width: auto;
      }

      .sidebar-menu li a {
        padding: 10px 8px;
        font-size: 11px;
        flex-direction: column;
        text-align: center;
        height: 60px;
        justify-content: center;
      }

      .sidebar-menu li a span {
        display: none;
      }

      .sidebar-menu li a i {
        font-size: 16px;
        width: 100%;
        margin-right: 0;
        margin-bottom: 2px;
      }

      .badge-count {
        position: absolute;
        font-size: 9px;
        top: -5px;
        right: -5px;
        margin-left: 0;
      }

      .sidebar-footer {
        display: none;
      }
    }
  </style>
</head>
<body>
  <div class="main-sidebar sidebar-style-2">
    <aside id="sidebar-wrapper">
      <div class="sidebar-brand">
        <a href="#">
          <img
            src="http://127.0.0.1:8000/assets/templates/user/img/fav.png"
            alt="Logo"
          />
        </a>
      </div>

      <!-- MENU UTAMA -->
      <div class="menu-title">MENU UTAMA</div>
      <ul class="sidebar-menu">
        <li class="{{ Route::is('admin.dashboard') ? 'active' : '' }}">
          <a class="nav-link" href="{{ route('admin.dashboard') }}">
            <i class="fas fa-tachometer-alt"></i> <span>Beranda</span>
          </a>
        </li>
      </ul>

      <!-- KELOLA DATA -->
      <div class="menu-title">KELOLA DATA</div>
      <ul class="sidebar-menu">
        <li class="{{ Request::is('admin/warga*') ? 'active' : '' }}">
          <a class="nav-link" href="{{ route('admin.warga.index') }}">
            <i class="fas fa-users"></i> <span>Data Warga</span>
          </a>
        </li>

        <li class="{{ Request::is('admin/rt*') ? 'active' : '' }}">
          <a class="nav-link" href="{{ route('admin.rt.index') }}">
            <i class="fas fa-sitemap"></i>
            <span>Data RT</span>
          </a>
        </li>
      </ul>

      <!-- LAYANAN -->
      <div class="menu-title">LAYANAN</div>
      <ul class="sidebar-menu">
        <li class="{{ Request::is('admin/pembayaran*') ? 'active' : '' }}">
          <a class="nav-link" href="{{ route('admin.pembayaran.index') }}">
            <i class="fas fa-money-bill-wave"></i>
            <span>Pembayaran</span>
          </a>
        </li>

        <li class="nav-item {{ request()->is('admin/pemasangan-baru*') ? 'active' : '' }}">
          <a href="{{ route('admin.pemasangan-baru.index') }}" class="nav-link">
            <i class="fas fa-user-plus"></i>
            <span>Pengajuan</span>
            @if(isset($countPemasanganBaru) && $countPemasanganBaru > 0)
            <span class="badge-count">{{ $countPemasanganBaru }}</span>
            @endif
          </a>
        </li>

        <li class="nav-item {{ request()->is('admin/pengaduan-warga*') ? 'active' : '' }}">
          <a class="nav-link" href="{{ route('admin.pengaduan-warga.index') }}">
            <i class="fas fa-comments"></i>
            <span>Pengaduan</span>
            @if(isset($countPengaduanBaru) && $countPengaduanBaru > 0)
            <span class="badge-count">{{ $countPengaduanBaru }}</span>
            @endif
          </a>
        </li>

        <li class="{{ Request::is('admin/pemberitahuan*') ? 'active' : '' }}">
          <a class="nav-link" href="{{ route('admin.pemberitahuan.index') }}">
            <i class="fas fa-bell"></i>
            <span>Pemberitahuan</span>
          </a>
        </li>
        <li class="{{ Request::is('admin/laporan-keuangan*') || Request::is('admin/pengeluaran*') ? 'active' : '' }}">
          <a class="nav-link" href="{{ route('admin.laporan-keuangan') }}">
            <i class="fas fa-file-invoice-dollar"></i>
            <span>Laporan Keuangan</span>
          </a>
        </li>
      </ul>
    </aside>

    <div class="sidebar-footer">
      <p class="sidebar-copyright">
        © 2026 <a href="#">E-PAMSIMAS</a><br>
        <span style="color: #d1d5db;">Desa Bagan Melibur</span>
      </p>
    </div>
  </div>
</body>
</html>
