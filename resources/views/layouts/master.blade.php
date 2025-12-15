<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <title>@yield('title', 'Master Data')</title>

  <!-- Bootstrap 5 + Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    body { min-height: 100vh; }
    .sidebar { min-height: calc(100vh - 56px); }
    .nav-link.active {
        background: #e9f2ff;
        font-weight: 600;
        border-radius: 6px;
    }
    .quick-icon { font-size: 18px; vertical-align: -2px; }
  </style>
</head>

<body>

  <!-- NAVBAR -->
  <nav class="navbar navbar-expand-lg bg-white border-bottom">
    <div class="container-fluid">
      <a class="navbar-brand fw-bold" href="{{ route('landing') }}">
        <i class="bi-app-indicator me-1"></i> Sistem PBD
      </a>

      <div class="d-flex ms-auto align-items-center">
        <span class="me-3 text-muted small">Halo, {{ auth()->user()->username ?? 'Guest' }}</span>

        <form method="POST" action="{{ route('logout') }}" class="d-inline">
          @csrf
          <button class="btn btn-sm btn-outline-danger">Logout</button>
        </form>
      </div>
    </div>
  </nav>

  <div class="container-fluid">
    <div class="row">

      <!-- SIDEBAR -->
      <aside class="col-lg-3 col-xl-2 border-end bg-light p-3 sidebar">

        <h6 class="text-uppercase small text-muted mb-2">Master Data</h6>

        <nav class="nav flex-column">
          <a class="nav-link {{ request()->is('admin/user*') ? 'active' : '' }}" href="{{ url('/admin/user') }}">
            <i class="bi-people-fill quick-icon me-2"></i> User
          </a>

          <a class="nav-link {{ request()->is('admin/role*') ? 'active' : '' }}" href="{{ url('/admin/role') }}">
            <i class="bi-shield-lock-fill quick-icon me-2"></i> Role
          </a>

          <a class="nav-link {{ request()->is('admin/satuan*') ? 'active' : '' }}" href="{{ url('/admin/satuan') }}">
            <i class="bi-tags-fill quick-icon me-2"></i> Satuan
          </a>

          <a class="nav-link {{ request()->is('admin/vendor*') ? 'active' : '' }}" href="{{ url('/admin/vendor') }}">
            <i class="bi-building quick-icon me-2"></i> Vendor
          </a>

          <a class="nav-link {{ request()->is('admin/barang*') ? 'active' : '' }}" href="{{ url('/admin/barang') }}">
            <i class="bi-box-seam quick-icon me-2"></i> Barang
          </a>

          <a class="nav-link {{ request()->is('admin/margin*') ? 'active' : '' }}" href="{{ url('/admin/margin') }}">
            <i class="bi-percent quick-icon me-2"></i> Margin Penjualan
          </a>
        </nav>

        <hr>

        <a href="{{ url('/admin') }}" class="btn btn-sm btn-secondary w-100 mb-2">← Kembali Dashboard</a>
        <a href="{{ route('landing') }}" class="btn btn-sm btn-outline-primary w-100">Halaman Awal</a>

      </aside>

      <!-- CONTENT -->
      <main class="col-lg-9 col-xl-10 p-4">

        @if (session('success'))
          <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if (session('error'))
          <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        @yield('content')

      </main>

    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
