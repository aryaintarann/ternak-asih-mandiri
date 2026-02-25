<?php

use Illuminate\Support\Facades\DB;

$konf = DB::table('setting')->first();
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <title>{{$konf->instansi_setting}}</title>
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <meta content="" name="keywords">
  <meta content="" name="description">

  <!-- Favicon -->
  <link href="{{asset ('favicon/'.$konf->favicon_setting)}}" rel="icon">

  <!-- Google Web Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Heebo:wght@400;500;600;700&display=swap" rel="stylesheet">

  <!-- Icon Font Stylesheet -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

  <!-- Libraries Stylesheet -->
  <link href="{{ asset ('admin/lib/owlcarousel/assets/owl.carousel.min.css') }}" rel="stylesheet">
  <link href="{{ asset ('admin/lib/tempusdominus/css/tempusdominus-bootstrap-4.min.css') }}" rel="stylesheet" />

  <!-- Customized Bootstrap Stylesheet -->
  <link href="{{asset ('admin/css/bootstrap.min.css') }}" rel="stylesheet">

  <!-- Template Stylesheet -->
  <link href="{{asset ('admin/css/style.css') }}" rel="stylesheet">
</head>




<body>
  <div class="container-xxl position-relative bg-white d-flex p-0">


    <!-- Sidebar Start -->
    <div class="sidebar pe-4 pb-3" id="sidebar">
      <nav class="navbar bg-light navbar-light">
        <a href="#" class="navbar-brand mx-4 mb-3">
          <small class="text-dark">{{ $konf->instansi_setting }}</small>
        </a>
        <div class="d-flex align-items-center ms-4 mb-4">
          <div class="position-relative">
            <img class="rounded-circle" src="{{ asset('logo/' . $konf->logo_setting) }}" alt="" style="width: 40px; height: 40px;">
            <div class="bg-success rounded-circle border border-2 border-white position-absolute end-0 bottom-0 p-1"></div>
          </div>
          <div class="ms-3">
            <h6 class="mb-0">{{ Auth::user()->name }}</h6>
          </div>
        </div>

        <div class="navbar-nav w-100">
          <a href="{{ route('dashboard.index') }}" class="nav-item nav-link {{ Request::is('dashboard*') ? 'active' : '' }}">
            <i class="fa fa-tachometer-alt me-2"></i>Dashboard
          </a>

          {{-- Akses untuk Admin (id == 1) --}}
          @if (Auth::user()->id == 1)
          <!-- Semua menu tersedia untuk admin -->

          <!-- Menu Kategori -->
          <div class="nav-item dropdown">
            <a href="#" class="nav-link dropdown-toggle {{ Request::is('kategori_user*', 'kategori_bibit*', 'kategori_pakan*', 'kategori_vitamin*') ? 'active' : '' }}" data-bs-toggle="dropdown">
              <i class="fas fa-tasks me-2"></i>Data Kategori
            </a>
            <div class="dropdown-menu bg-transparent border-0 {{ Request::is('kategori_user*', 'kategori_bibit*', 'kategori_pakan*', 'kategori_vitamin*') ? 'show' : '' }}">
              <a href="{{ route('kategori_user.index') }}" class="nav-item nav-link {{ Request::is('kategori_user*') ? 'active' : '' }}"><i class="fas fa-check-circle"></i> User</a>
              <a href="{{ route('kategori_bibit.index') }}" class="nav-item nav-link {{ Request::is('kategori_bibit*') ? 'active' : '' }}"><i class="fas fa-check-circle"></i> Bibit</a>
              <a href="{{ route('kategori_pakan.index') }}" class="nav-item nav-link {{ Request::is('kategori_pakan*') ? 'active' : '' }}"><i class="fas fa-check-circle"></i> Pakan</a>
              <a href="{{ route('kategori_vitamin.index') }}" class="nav-item nav-link {{ Request::is('kategori_vitamin*') ? 'active' : '' }}"><i class="fas fa-check-circle"></i> Vitamin</a>
            </div>
          </div>

          

          <!-- Menu Data Pengguna -->
          <div class="nav-item dropdown">
            <a href="#" class="nav-link dropdown-toggle {{ Request::is('data_admin*', 'user*') ? 'active' : '' }}" data-bs-toggle="dropdown">
              <i class="fas fa-users me-2"></i>Data Pengguna
            </a>
            <div class="dropdown-menu bg-transparent border-0 {{ Request::is('data_admin*', 'user*') ? 'show' : '' }}">
              <a href="{{ route('data_admin.index') }}" class="nav-item nav-link {{ Request::is('data_admin*') ? 'active' : '' }}"><i class="fas fa-check-circle"></i> Data Admin</a>
              <a href="{{ route('user.index') }}" class="nav-item nav-link {{ Request::is('user*') ? 'active' : '' }}"><i class="fas fa-check-circle"></i> Data User</a>
            </div>
          </div>
          @endif

          {{-- Akses untuk Admin dan Owner (id == 1 atau id_kategori_user == 5) --}}
          @if (Auth::user()->id == 1 || Auth::user()->id_kategori_user == 5)
          <!-- Menu Manajemen Kandang -->
          <div class="nav-item dropdown">
            <a href="#" class="nav-link dropdown-toggle {{ Request::is('bibit*', 'pakan*', 'vitamin*', 'kandang*') ? 'active' : '' }}" data-bs-toggle="dropdown">
              <i class="fas fa-building me-2"></i>Manaj Kandang
            </a>
            <div class="dropdown-menu bg-transparent border-0 {{ Request::is('bibit*', 'pakan*', 'vitamin*', 'kandang*') ? 'show' : '' }}">
              <a href="{{ route('bibit.index') }}" class="nav-item nav-link {{ Request::is('bibit*') ? 'active' : '' }}"><i class="fas fa-check-circle"></i> Bibit</a>
              <a href="{{ route('pakan.index') }}" class="nav-item nav-link {{ Request::is('pakan*') ? 'active' : '' }}"><i class="fas fa-check-circle"></i> Pakan</a>
              <a href="{{ route('vitamin.index') }}" class="nav-item nav-link {{ Request::is('vitamin*') ? 'active' : '' }}"><i class="fas fa-check-circle"></i> Vitamin</a>
              <a href="{{ route('kandang.index') }}" class="nav-item nav-link {{ Request::is('kandang*') ? 'active' : '' }}"><i class="fas fa-check-circle"></i> Kandang</a>
            </div>
          </div>
          @endif

          {{-- Akses untuk Anak Kandang (id_kategori_user == 4), Owner (id_kategori_user == 5), dan Admin --}}
          @if (Auth::user()->id_kategori_user == 4 || Auth::user()->id_kategori_user == 5 || Auth::user()->id == 1)
          <!-- Menu Catatan -->
          <div class="nav-item dropdown">
            <a href="#" class="nav-link dropdown-toggle {{ Request::is('catatan*') ? 'active' : '' }}" data-bs-toggle="dropdown">
              <i class="fas fa-sticky-note me-2"></i>Catatan Harian
            </a>
            <div class="dropdown-menu bg-transparent border-0 {{ Request::is('catatan*') ? 'show' : '' }}">
              <a href="{{ route('catatan.index') }}" class="nav-item nav-link {{ Request::is('catatan', 'catatan/*') ? 'active' : '' }}"><i class="fas fa-check-circle"></i> Pakan</a>
              <a href="{{ route('catatan_vitamin.index') }}" class="nav-item nav-link {{ Request::is('catatan_vitamin*') ? 'active' : '' }}"><i class="fas fa-check-circle"></i> Vitamin</a>
              <a href="{{ route('catatan_kondisi.index') }}" class="nav-item nav-link {{ Request::is('catatan_kondisi*') ? 'active' : '' }}"><i class="fas fa-check-circle"></i> Kondisi Ayam</a>
            </div>
          </div>
          @endif

          {{-- Akses untuk Owner (id_kategori_user == 5) dan Admin --}}
          @if (Auth::user()->id_kategori_user == 5 || Auth::user()->id == 1)
          <!-- Menu Keuangan -->
          <div class="nav-item dropdown">
            <a href="#" class="nav-link dropdown-toggle {{ Request::is('pemasukan*', 'pengeluaran*', 'saldo*') ? 'active' : '' }}" data-bs-toggle="dropdown">
              <i class="fas fa-dollar-sign me-2"></i>Keuangan
            </a>
            <div class="dropdown-menu bg-transparent border-0 {{ Request::is('pemasukan*', 'pengeluaran*', 'saldo*') ? 'show' : '' }}">
              <a href="{{ route('pemasukan.index') }}" class="nav-item nav-link {{ Request::is('pemasukan*') ? 'active' : '' }}"><i class="fas fa-check-circle"></i> Pemasukan</a>
              <a href="{{ route('pengeluaran.index') }}" class="nav-item nav-link {{ Request::is('pengeluaran*') ? 'active' : '' }}"><i class="fas fa-check-circle"></i> Pengeluaran</a>
              <a href="{{ url('saldo') }}" class="nav-item nav-link {{ Request::is('saldo*') ? 'active' : '' }}"><i class="fas fa-check-circle"></i> Saldo</a>
            </div>
          </div>
          @endif

          {{-- Menu Tentang Sistem (khusus admin) --}}
          @if (Auth::user()->id == 1)
          <a href="{{ route('pengadaan.index') }}" class="nav-item nav-link {{ Request::is('pengadaan*') ? 'active' : '' }}">
            <i class="fab fa-stack-overflow me-2"></i> Pengajuan Stok
          </a>
          <a href="{{ route('setting.about') }}" class="nav-item nav-link {{ Request::is('tentang-sistem*') ? 'active' : '' }}">
            <i class="fas fa-info-circle me-2"></i>Tentang Sistem
          </a>
          
          @endif
        </div>


      </nav>
    </div>

    <!-- Sidebar End -->


    <!-- Content Start -->
    <div class="content">
      <!-- Navbar Start -->
      <nav class="navbar navbar-expand bg-light navbar-light sticky-top px-4 py-0">
        <a href="#" class="navbar-brand d-flex d-lg-none me-4">
          <h2 class="text-primary mb-0"><i class="fa fa-hashtag"></i></h2>
        </a>
        <a href="#" class="sidebar-toggler flex-shrink-0">
          <i class="fa fa-bars"></i>
        </a>
        <div class="ms-4 d-none d-md-block">
          <div class="text-dark" id="serverTime">
            {{ \Carbon\Carbon::now()->translatedFormat('l, d F Y - H:i:s') }}
          </div>
        </div>

        <div class="navbar-nav align-items-center ms-auto">

          <div class="nav-item dropdown">
            <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
              <img class="rounded-circle me-lg-2" src="{{asset ('logo/'.$konf->logo_setting)}}" alt="" style="width: 40px; height: 40px;">
              <span class="d-none d-lg-inline-flex">{{ Auth::user()->name }}</span>
            </a>
            <div class="dropdown-menu dropdown-menu-end bg-light border-0 rounded-0 rounded-bottom m-0">
              <a href="{{route ('profile.show') }}" class="dropdown-item">Profil Saya</a>
              @if (Auth::user()->id == 1)
              <a href="{{route ('setting.index') }}" class="dropdown-item">Pengaturan Website</a>
              @endif
              <form method="POST" action="{{ route('logout') }}">
                @csrf
                <a href="{{ route('logout') }}" onclick="event.preventDefault();
              this.closest('form').submit();" class="dropdown-item">Keluar</a>
              </form>
            </div>
          </div>
        </div>

      </nav>
      <!-- Navbar End -->


      @yield('content')


      <!-- Footer Start -->
      <div class="container-fluid pt-4 px-4">
        <div class="bg-light rounded-top p-4">
          <div class="row">
            <div class="col-12 col-sm-6 text-center text-sm-start">
              &copy; <a href="#">{{$konf->instansi_setting}}</a>, Hak Cipta Dilindungi.
            </div>
            <div class="col-12 col-sm-6 text-center text-sm-end">
              <!--/*** This template is free as long as you keep the footer author’s credit link/attribution link/backlink. If you'd like to use the template without the footer author’s credit link/attribution link/backlink, you can purchase the Credit Removal License from "https://htmlcodex.com/credit-removal". Thank you for your support. ***/-->
              Didesain Oleh <a href="https://www.instagram.com/wahyu__02/">{{$konf->pimpinan_setting}}</a>

            </div>
          </div>
        </div>
      </div>
      <!-- Footer End -->
    </div>
    <!-- Content End -->


    <!-- Back to Top -->
    <a href="#" class="btn btn-lg btn-primary btn-lg-square back-to-top"><i class="bi bi-arrow-up"></i></a>
  </div>

  <!-- JavaScript Libraries -->
  <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
  <script src="{{ asset ('admin/lib/chart/chart.min.js') }}"></script>
  <script src="{{ asset ('admin/lib/easing/easing.min.js') }}"></script>
  <script src="{{ asset ('admin/lib/waypoints/waypoints.min.js') }}"></script>
  <script src="{{ asset ('admin/lib/owlcarousel/owl.carousel.min.js') }}"></script>
  <script src="{{ asset ('admin/lib/tempusdominus/js/moment.min.js') }}"></script>
  <script src="{{ asset ('admin/lib/tempusdominus/js/moment-timezone.min.js') }}"></script>
  <script src="{{ asset ('admin/lib/tempusdominus/js/tempusdominus-bootstrap-4.min.js') }}"></script>

  <!-- Template Javascript -->
  <script src="{{asset ('admin/js/main.js') }}"></script>

  <script>
    function updateTime() {
      const serverTimeElement = document.getElementById('serverTime');
      if (!serverTimeElement) return;

      const now = new Date();
      const options = {
        weekday: 'long',
        year: 'numeric',
        month: 'long',
        day: 'numeric'
      };
      const date = now.toLocaleDateString('id-ID', options);
      const time = now.toLocaleTimeString('id-ID');

      serverTimeElement.textContent = `${date} - ${time}`;
    }

    setInterval(updateTime, 1000);
    updateTime();
  </script>


</body>

</html>