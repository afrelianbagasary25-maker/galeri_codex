<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('title', 'Dashboard Admin') - Galeri Sekolah</title>

  <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2.0/dist/css/adminlte.min.css">
  <!-- Custom styles -->
  <style>
    :root {
      --primary: #1a5f7a;
      --primary-soft: #e6f3f7;
      --primary-accent: #17a2b8;
      --secondary: #858796;
      --success: #1cc88a;
      --info: #36b9cc;
      --warning: #f6c23e;
      --danger: #e74a3b;
      --light: #ffffff;
      --dark: #4a4c5a;
      --navbar-height: 3.5rem;
    }

    body {
      font-family: 'Nunito', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
      background-color: #f8f9fc;
      color: #5a5c69;
      padding-top: 0;
    }

    /* Sidebar styling - minimal, light */
    .sidebar {
      background: #ffffff !important;
      border-right: 1px solid #e5ecf3;
      position: fixed;
      top: var(--navbar-height);
      left: 0;
      width: 250px;
      height: calc(100vh - var(--navbar-height));
      overflow-y: auto;
      overflow-x: hidden;
      z-index: 1;
    }

    /* Override default Bootstrap/AdminLTE primary navbar color to teal gradient */
    .navbar.bg-primary {
      background: linear-gradient(90deg, #1a5f7a 0%, #2a8fa3 100%) !important;
      border-bottom: 1px solid rgba(255,255,255,0.075);
    }

    .sidebar .nav-link {
      color: #4a5568;
      padding: 0.55rem 0.9rem;
      margin: 0.15rem 0.75rem;
      border-radius: 0.6rem;
      transition: all 0.2s ease;
      font-size: 0.95rem;
      display: flex;
      align-items: center;
      gap: 0.5rem;
    }

    .sidebar .nav-link:hover {
      color: #1a5f7a;
      background-color: #f2f6fb;
    }

    .sidebar .nav-link.active {
      color: #1a5f7a;
      background-color: #e4f1f7;
      font-weight: 700;
      box-shadow: inset 3px 0 0 0 var(--primary-accent);
    }

    .sidebar .nav-link i {
      margin-right: 0.25rem;
      width: 1.25rem;
      text-align: center;
      color: #a0aec0;
    }

    /* Content area styling */
    #content {
      margin-left: 250px;
      background-color: #fff;
      min-height: 100vh;
      padding-top: calc(var(--navbar-height) + 12px);
    }

    /* Card styling */
    .card {
      border: none;
      border-radius: 0.9rem;
      box-shadow: 0 12px 30px rgba(15, 23, 42, 0.08);
      margin-bottom: 1.5rem;
      overflow: hidden;
    }

    .card-header {
      background: #f9fafb;
      border-bottom: 1px solid #edf2f7;
      padding: 0.85rem 1.25rem;
    }

    /* Navbar styling */
    .navbar {
      padding: 0.5rem 1.5rem;
      background-color: #fff !important;
      box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.1);
    }

    .navbar.navbar-primary {
      padding: 0.5rem 1.5rem !important;
    }

    .navbar-nav .nav-item {
      margin: 0 0.25rem;
    }

    .navbar-nav .nav-link {
      padding: 0.5rem 0.75rem !important;
      font-size: 0.95rem;
    }

    .navbar-badge {
      position: absolute;
      top: 0.25rem;
      right: 0.25rem;
      font-size: 0.65rem;
      padding: 0.25rem 0.4rem;
    }

    /* Table styling */
    .table {
      color: #5a5c69;
    }

    .table thead th {
      border-bottom: 2px solid #e3e6f0;
      font-weight: 600;
      text-transform: uppercase;
      font-size: 0.8rem;
      letter-spacing: 0.5px;
    }

    /* Button styling */
    .btn {
      border-radius: 0.35rem;
      padding: 0.375rem 0.75rem;
      font-size: 0.85rem;
      font-weight: 500;
    }

    .sidebar .nav-link:hover {
      color: #fff;
      background-color: rgba(255, 255, 255, 0.1);
    }

    .sidebar .nav-link.active {
      color: #fff;
      background-color: rgba(255, 255, 255, 0.2);
    }

    .sidebar .nav-link i {
      margin-right: 0.5rem;
    }

    .sidebar .nav-header {
      color: #a0aec0;
      font-size: 0.7rem;
      font-weight: 700;
      text-transform: uppercase;
      padding: 1.25rem 1.75rem 0.35rem;
      letter-spacing: 0.06em;
    }

    .content-wrapper {
      padding: 1.5rem;
    }

    .card {
      border: none;
      border-radius: 0.35rem;
      box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
      margin-bottom: 1.5rem;
    }

    .card-header {
      background-color: #f8f9fc;
      border-bottom: 1px solid #e3e6f0;
      padding: 1rem 1.25rem;
    }

    .card-header h6 {
      font-weight: 700;
      color: #4e73df;
      margin: 0;
    }

    .navbar-nav .nav-item .nav-link {
      color: #d1d3e2;
    }

    .navbar-nav .nav-item .nav-link:hover {
      color: #b7b9cc;
    }

    .sidebar-brand {
      height: 3.5rem;
      text-decoration: none;
      font-size: 1rem;
      font-weight: 800;
      padding: 0.75rem 1.25rem;
      text-align: left;
      letter-spacing: 0.05rem;
      z-index: 1;
      color: #1a5f7a;
      background: #ffffff;
      border-bottom: 1px solid #e5ecf3;
    }

    .sidebar-brand-icon i {
      font-size: 1.5rem;
    }

    .sidebar-brand-text {
      display: inline;
      font-size: 0.9rem;
      margin-top: 0.25rem;
    }

    .sidebar-heading {
      padding: 0.75rem 1rem 0.5rem;
      font-size: 0.75rem;
    }

    .sidebar-divider {
      margin: 0.5rem 0;
    }

    .topbar {
      height: 4.375rem;
      box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
    }

    .topbar .navbar-search {
      width: 25rem;
    }

    .topbar .topbar-divider {
      width: 0;
      border-right: 1px solid #e3e6f0;
      height: calc(4.375rem - 2rem);
      margin: auto 1rem;
    }

    .navbar-primary .nav-link {
      border-radius: 0.35rem;
      transition: all 0.3s;
    }

    .navbar-primary .nav-link:hover {
      background-color: rgba(255, 255, 255, 0.15);
    }

    .navbar-primary .nav-link i {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      width: 2rem;
      height: 2rem;
      background-color: rgba(255, 255, 255, 0.1);
      border-radius: 0.35rem;
      transition: all 0.3s;
    }

    .navbar-primary .nav-link:hover i {
      background-color: rgba(255, 255, 255, 0.2);
    }

    /* Navbar brand styling */
    .navbar .navbar-brand-left {
      display: flex;
      align-items: center;
      gap: 0.75rem;
      color: #000 !important;
      text-decoration: none;
      font-weight: 800;
      font-size: 1.2rem;
      transition: all 0.3s;
      margin-right: 1.5rem;
      padding: 0.5rem 0.75rem;
      border-radius: 0.5rem;
    }

    .navbar .navbar-brand-left:hover {
      color: #000 !important;
      text-decoration: none;
      background-color: rgba(255, 255, 255, 0.15);
    }

    .school-icon {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      width: 3.5rem;
      height: 3.5rem;
      background: linear-gradient(135deg, rgba(255, 255, 255, 0.4), rgba(255, 255, 255, 0.25));
      border-radius: 0.6rem;
      border: 2px solid rgba(255, 255, 255, 0.5);
      flex-shrink: 0;
    }

    .navbar .navbar-brand-left span {
      color: #000 !important;
      letter-spacing: 0.5px;
      text-shadow: none;
    }
  </style>
  @stack('styles')
</head>

<body class="sidebar-mini">
<div class="wrapper">
  <!-- Navbar -->
  <nav class="navbar navbar-expand navbar-primary bg-primary fixed-top shadow" style="z-index: 1030; padding: 0.5rem 1.5rem;">
    <!-- Navbar Brand Left -->
    <a href="{{ route('admin.dashboard') }}" class="navbar-brand-left">
      <div class="school-icon">
        <svg width="40" height="40" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
          <!-- Main building body -->
          <rect x="8" y="18" width="24" height="18" fill="#ffffff" stroke="#ffffff" stroke-width="2"/>
          <!-- Roof triangle -->
          <polygon points="8,18 20,4 32,18" fill="#ffffff" stroke="#ffffff" stroke-width="2" stroke-linejoin="round"/>
          <!-- Door center -->
          <rect x="17" y="23" width="6" height="8" fill="#4e73df" stroke="#4e73df" stroke-width="1.5"/>
          <!-- Door knob -->
          <circle cx="22" cy="27" r="0.8" fill="#fff"/>
          <!-- Windows - Left column -->
          <rect x="11" y="20" width="4" height="4" fill="#4e73df" stroke="#4e73df" stroke-width="1"/>
          <rect x="11" y="26" width="4" height="4" fill="#4e73df" stroke="#4e73df" stroke-width="1"/>
          <!-- Windows - Right column -->
          <rect x="25" y="20" width="4" height="4" fill="#4e73df" stroke="#4e73df" stroke-width="1"/>
          <rect x="25" y="26" width="4" height="4" fill="#4e73df" stroke="#4e73df" stroke-width="1"/>
          <!-- Roof peak decoration -->
          <circle cx="20" cy="6" r="1.5" fill="#ffffff" stroke="#ffffff" stroke-width="1"/>
          <!-- Flag pole -->
          <line x1="20" y1="6" x2="20" y2="1" stroke="#ffffff" stroke-width="1.5" stroke-linecap="round"/>
          <!-- Flag -->
          <polygon points="20,1 20,4 24,2.5" fill="#ffffff" stroke="#ffffff" stroke-width="1"/>
        </svg>
      </div>
      <span>Galeri Sekolah</span>
    </a>

    <!-- Sidebar Toggle (Topbar) -->
    <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle text-white" style="padding: 0.25rem 0.5rem;">
      <i class="fa fa-bars"></i>
    </button>

    <!-- Topbar Navbar -->
    <ul class="navbar-nav ml-auto" style="gap: 0.5rem;">
      <!-- Nav Item - Notifications -->
      <li class="nav-item dropdown">
        <a class="nav-link" data-toggle="dropdown" href="#" style="color: rgba(255,255,255,.8); padding: 0.5rem 0.75rem; position: relative;">
          <i class="far fa-bell" style="color: #fff; font-size: 1.1rem;"></i>
          <span class="badge badge-warning" style="position: absolute; top: 0.1rem; right: 0.1rem; font-size: 0.65rem; padding: 0.25rem 0.35rem;">3</span>
        </a>
        <div class="dropdown-menu dropdown-menu-right" style="min-width: 250px;">
          <span class="dropdown-item dropdown-header" style="padding: 0.5rem 1rem; font-size: 0.85rem;">3 Notifikasi</span>
          <div class="dropdown-divider" style="margin: 0.25rem 0;"></div>
          <a href="#" class="dropdown-item" style="padding: 0.5rem 1rem; font-size: 0.85rem;">
            <i class="fas fa-envelope mr-2"></i> Pesan baru
            <span class="float-right text-muted" style="font-size: 0.75rem;">3 menit</span>
          </a>
        </div>
      </li>
      <!-- Nav Item - User -->
      <li class="nav-item dropdown">
        <a class="nav-link" data-toggle="dropdown" href="#" style="color: rgba(255,255,255,.8); padding: 0.5rem 0.75rem;">
          <i class="far fa-user" style="color: #fff; font-size: 1.1rem;"></i>
        </a>
        <div class="dropdown-menu dropdown-menu-right" style="min-width: 200px;">
          <span class="dropdown-item dropdown-header" style="padding: 0.5rem 1rem; font-size: 0.85rem;">{{ Auth::user()->name ?? 'Akun' }}</span>
          <div class="dropdown-divider" style="margin: 0.25rem 0;"></div>
          <a href="#" class="dropdown-item" style="padding: 0.5rem 1rem; font-size: 0.85rem;">
            <i class="fas fa-user mr-2"></i> Profil
          </a>
          <div class="dropdown-divider" style="margin: 0.25rem 0;"></div>
          <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="dropdown-item" style="padding: 0.5rem 1rem; font-size: 0.85rem; width: 100%; text-align: left;">
              <i class="fas fa-sign-out-alt mr-2"></i> Keluar
            </button>
          </form>
        </div>
      </li>
    </ul>
  </nav>
  <!-- /.navbar -->

  <!-- Sidebar -->
  <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">
    <!-- Sidebar - Brand -->
    <a class="sidebar-brand d-flex flex-column align-items-center justify-content-center" href="{{ route('admin.dashboard') }}">
      <div class="sidebar-brand-icon">
        <i class="fas fa-school"></i>
      </div>
      <div class="sidebar-brand-text mt-1">Profile</div>
    </a>

    <!-- Divider -->
    <hr class="sidebar-divider my-0">

    <!-- Nav Item - Dashboard -->
    <li class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
      <a class="nav-link" href="{{ route('admin.dashboard') }}">
        <i class="fas fa-fw fa-tachometer-alt"></i>
        <span>Dashboard</span>
      </a>
    </li>

    <!-- Divider -->
    <hr class="sidebar-divider">

    <!-- Heading -->
    <div class="sidebar-heading">
      Manajemen
    </div>

    <!-- Nav Item - Media -->
    <li class="nav-item {{ request()->routeIs('admin.media.*') ? 'active' : '' }}">
      <a class="nav-link" href="{{ route('admin.media.index') }}">
        <i class="fas fa-fw fa-images"></i>
        <span>Media</span>
      </a>
    </li>

    <!-- Nav Item - Users -->
    <li class="nav-item">
      <a class="nav-link" href="#">
        <i class="fas fa-fw fa-users"></i>
        <span>Pengguna</span>
      </a>
    </li>

    <!-- Divider -->
    <hr class="sidebar-divider">

    <!-- Heading -->
    <div class="sidebar-heading">
      Pengaturan
    </div>

    <!-- Nav Item - Settings -->
    <li class="nav-item">
      <a class="nav-link" href="#">
        <i class="fas fa-fw fa-cog"></i>
        <span>Pengaturan</span>
      </a>
    </li>

    <!-- Divider -->
    <hr class="sidebar-divider d-none d-md-block">

    <!-- Sidebar Toggler (Sidebar) -->
    <div class="text-center d-none d-md-inline">
      <button class="rounded-circle border-0" id="sidebarToggle"></button>
    </div>
    <!-- /.sidebar -->
  </ul>

  <!-- Main Content -->
  <div id="content">

      <!-- Begin Page Content -->
      <div class="container-fluid">
        <!-- Page Heading (only when provided) -->
        @hasSection('title')
        <div class="mb-4">
          <h1 class="h3 mb-0 text-gray-800">@yield('title')</h1>
        </div>
        @endif
        @if($errors->any())
          <div class="alert alert-danger alert-dismissible">
            <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
            <h5><i class="icon fas fa-ban"></i> Error!</h5>
            <ul class="mb-0">
              @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
              @endforeach
            </ul>
          </div>
        @endif

        @yield('content')
      </div><!-- /.container-fluid -->
    </section>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->

  

</div>
<!-- ./wrapper -->

<!-- REQUIRED SCRIPTS -->
<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<!-- Bootstrap 4 -->
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/js/bootstrap.min.js"></script>
<!-- AdminLTE App -->
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2.0/dist/js/adminlte.min.js"></script>
<!-- Custom scripts -->
@stack('scripts')

<!-- Logout Modal-->
<div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Ready to Leave?</h5>
        <button class="close" type="button" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">×</span>
        </button>
      </div>
      <div class="modal-body">Select "Logout" below if you are ready to end your current session.</div>
      <div class="modal-footer">
        <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>
        <form method="POST" action="{{ route('logout') }}">
          @csrf
          <button type="submit" class="btn btn-primary">Logout</button>
        </form>
      </div>
    </div>
  </div>
</div>

<script>
// Toggle the side navigation
$(document).ready(function() {
  function updateNavbarHeightVar() {
    var h = $('.navbar.fixed-top').outerHeight() || 56;
    document.documentElement.style.setProperty('--navbar-height', h + 'px');
  }
  updateNavbarHeightVar();
  $(window).on('resize', updateNavbarHeightVar);
  // Toggle the side navigation
  $('#sidebarToggle').on('click', function(e) {
    e.preventDefault();
    $('body').toggleClass('sidebar-toggled');
    $('.sidebar').toggleClass('toggled');
    if ($('.sidebar').hasClass('toggled')) {
      $('.sidebar .collapse').collapse('hide');
    }
  });

  // Close any open menu accordions when window is resized below 768px
  $(window).resize(function() {
    if ($(window).width() < 768) {
      $('.sidebar .collapse').collapse('hide');
    }
    
    // Toggle the side navigation when window is resized below 480px
    if ($(window).width() < 480 && !$('.sidebar').hasClass('toggled')) {
      $('body').addClass('sidebar-toggled');
      $('.sidebar').addClass('toggled');
      $('.sidebar .collapse').collapse('hide');
    }
  });

  // Prevent the content wrapper from scrolling when the fixed side navigation hovered over
  $('body.fixed-nav .sidebar').on('mousewheel DOMMouseScroll wheel', function(e) {
    if ($(window).width() > 768) {
      var e0 = e.originalEvent,
        delta = e0.wheelDelta || -e0.detail;
      this.scrollTop += (delta < 0 ? 1 : -1) * 30;
      e.preventDefault();
    }
  });

  // Scroll to top button appear
  $(document).on('scroll', function() {
    var scrollDistance = $(this).scrollTop();
    if (scrollDistance > 100) {
      $('.scroll-to-top').fadeIn();
    } else {
      $('.scroll-to-top').fadeOut();
    }
  });

  // Smooth scrolling using jQuery easing
  $(document).on('click', 'a.scroll-to-top', function(e) {
    var $anchor = $(this);
    $('html, body').stop().animate({
      scrollTop: ($($anchor.attr('href')).offset().top)
    }, 1000, 'easeInOutExpo');
    e.preventDefault();
  });

  // Initialize tooltips
  $('[data-toggle="tooltip"]').tooltip();
});
</script>
</body>
</html>
