<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sidebar E-PAMSIMAS</title>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">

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
    }

    .sidebar-brand {
      text-align: center;
      margin-bottom: 15px;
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
      margin-top: 15px;        
      margin-bottom: 5px;         
    }

    .sidebar-menu {
      list-style: none;
      margin: 0;
      padding: 0;
    }

    .sidebar-menu li {
      margin: 6px 10px;
    }

    .sidebar-menu li a {
      display: flex;
      align-items: center;
      padding: 10px 15px;        
      color: #444;
      font-weight: 500;
      transition: all 0.3s ease;
      border-radius: 12px;
      text-decoration: none;
    }

    .sidebar-menu li a i {
      font-size: 18px;
      width: 25px;
      text-align: center;
      margin-right: 10px;
      color: #6c757d;
      transition: color 0.3s;
    }

    /* Hover */
    .sidebar-menu li a:hover {
      background: linear-gradient(90deg, #a78bfa, #7c3aed);
      color: #fff !important;
      transform: translateX(4px);
      border-radius: 12px;
      box-shadow: 0 2px 6px rgba(0,0,0,0.05);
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
      box-shadow: 0 2px 6px rgba(0,0,0,0.1);
      transform: none; /* biar tidak geser */
    }
    .sidebar-menu li.active > a i {
      color: #fff !important;
    }
 </style>
</head>
<body>
<div class="main-sidebar sidebar-style-2">
  <aside id="sidebar-wrapper">
    <div class="sidebar-brand">
      <a href="#">
        <img src="http://127.0.0.1:8000/assets/templates/user/img/fav.png" alt="Logo">
      </a>
    </div>

    <div class="menu-title">MENU</div>
   <ul class="sidebar-menu">
  <li class="{{ Route::is('rt.dashboard') ? 'active' : '' }}">
    <a class="nav-link" href="{{ route('rt.dashboard') }}">
      <i class="fas fa-tachometer-alt"></i> <span>Beranda</span>
    </a>
  </li>

  <li class="{{ Request::is('rt/warga*') ? 'active' : '' }}">
    <a class="nav-link" href="{{ route('rt.warga.index') }}">
      <i class="fas fa-users"></i> <span>Warga</span>
    </a>
  </li>
</ul>
  </aside>
</div>
</body>
</html>
