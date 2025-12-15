<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>@yield('title', 'Transaksi')</title>

  <!-- Bootstrap + Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    body { min-height: 100vh; }
    .sidebar { min-height: calc(100vh - 56px); }
    .nav-link.active { background: #e9f2ff; font-weight:600; border-radius:6px; }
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

      <!-- SIDEBAR TRANSaksi (SINGLE PURPOSE) -->
      <aside class="col-lg-3 col-xl-2 border-end bg-light p-3 sidebar">
        <h6 class="text-uppercase small text-muted mb-2">Transaksi</h6>

        <nav class="nav flex-column">
          <a class="nav-link {{ request()->is('admin/pengadaan*') ? 'active' : '' }}" href="{{ route('pengadaan.index') }}">
            <i class="bi-cart-plus-fill quick-icon me-2"></i> Pengadaan
          </a>

          <a class="nav-link {{ request()->is('admin/penerimaan*') ? 'active' : '' }}" href="{{ route('penerimaan.index') }}">
            <i class="bi-receipt quick-icon me-2"></i> Penerimaan
          </a>

          <a class="nav-link {{ request()->is('admin/penjualan*') ? 'active' : '' }}" href="{{ route('penjualan.index') }}">
            <i class="bi-bag-check-fill quick-icon me-2"></i> Penjualan
          </a>

          <a class="nav-link {{ request()->is('admin/laporan-barang*') ? 'active' : '' }}" 
            href="{{ route('laporan.barang') }}">
              <i class="bi-box-seam quick-icon me-2"></i> Laporan Stok
          </a>

          <a class="nav-link disabled text-muted" href="#" title="Fitur retur belum aktif">
            <i class="bi-arrow-counterclockwise quick-icon me-2"></i> Retur (coming soon)
          </a>
        </nav>

        <hr>

        <a href="{{ route('admin.dashboard') }}" class="btn btn-sm btn-secondary w-100 mb-2">← Kembali Dashboard</a>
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
