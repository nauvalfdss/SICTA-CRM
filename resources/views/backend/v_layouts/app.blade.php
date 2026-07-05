<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>CRM - Admin</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="" name="keywords">
    <meta content="" name="description">

    <!-- Favicon -->
    <link href="img/favicon.ico" rel="icon">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600&family=Roboto:wght@500;700&display=swap" rel="stylesheet"> 
    
   <!-- Icon Font Stylesheet (CDN tetap) -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">

<!-- Libraries Stylesheet -->
<link href="{{ asset('backend/lib/owlcarousel/assets/owl.carousel.min.css') }}" rel="stylesheet">
<link href="{{ asset('backend/lib/tempusdominus/css/tempusdominus-bootstrap-4.min.css') }}" rel="stylesheet">

 <!-- Load SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!-- Customized Bootstrap Stylesheet -->
<link href="{{ asset('backend/css/bootstrap.min.css') }}" rel="stylesheet">

<!-- Template Stylesheet -->
<link href="{{ asset('backend/css/style.css') }}" rel="stylesheet">
</head>

<body>
    <div class="container-fluid position-relative d-flex p-0">
        <!-- Spinner Start -->
        <div id="spinner" class="show bg-dark position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
            <div class="spinner-border text-primary" style="width: 3rem; height: 3rem;" role="status">
                <span class="sr-only">Loading...</span>
            </div>
        </div>
        <!-- Spinner End -->


        <!-- Sidebar Start -->
        <div class="sidebar pe-4 pb-3">
            <nav class="navbar bg-secondary navbar-dark">
                <a href="index.html" class="navbar-brand mx-4 mb-3">
                    <h5 class=""><i class="fa fa-user-edit me-2"></i>CRM-Admin</h5>
                </a>
                <div class="d-flex align-items-center ms-4 mb-4">
                    <div class="position-relative">
                         @if (Auth::user()->foto) 
                            <img class="rounded-circle me-lg-2" src="{{ asset('storage/img-user/' . Auth::user()->foto) }}" alt="" style="width: 40px; height: 40px;">
                             @else 
                            <img class="rounded-circle me-lg-2" src="{{  asset('storage/img-user/img-default.jpg') }}" alt="" style="width: 40px; height: 40px;">
                             @endif 
                        <div class="bg-success rounded-circle border border-2 border-white position-absolute end-0 bottom-0 p-1"></div>
                    </div>
                    <div class="ms-3">
                        <h6 class="mb-0">{{ Auth::user()->nama}}</h6>
                        <span>{{ Auth::user()->role == 1 ? 'Staff' : 'Magang' }}</span>
                    </div>
                </div>
                <div class="navbar-nav w-100">
                    <a href="{{ route('backend.beranda') }}" class="nav-item nav-link {{ request()->routeIs('backend.beranda') ? 'active' : '' }}"><i class="fa fa-tachometer-alt me-2"></i>Dashboard</a>
                    <a href="{{ route('backend.user.index') }}" class="nav-item nav-link {{ request()->routeIs('backend.user.*') ? 'active' : '' }}"><i class="fa fa-th me-2"></i>Data User</a>
                    <a href="{{ route('backend.sales.index') }}" class="nav-item nav-link {{ request()->routeIs('backend.sales.*') ? 'active' : '' }}"><i class="fa fa-keyboard me-2"></i>Target Sales</a>
                    <a href="{{ route('backend.leads.index') }}" class="nav-item nav-link {{ request()->routeIs('backend.leads.*') ? 'active' : '' }}"><i class="fa fa-table me-2"></i>Daftar Leads</a>
                    <a href="{{ route('backend.siswa.index') }}" class="nav-item nav-link {{ request()->routeIs('backend.siswa.*') ? 'active' : '' }}"><i class="fa fa-table me-2"></i>Data Siswa</a>
                    <a href="{{ route('backend.alumni.index') }}" class="nav-item nav-link {{ request()->routeIs('backend.alumni.*') ? 'active' : '' }}"><i class="fa fa-table me-2"></i>Data Alumni</a>
                    <a href="{{ route('backend.detail.index') }}" class="nav-item nav-link {{ request()->routeIs('backend.detail.*') ? 'active' : '' }}"><i class="fa fa-chart-bar me-2"></i>Detail Hasil Blasting</a>
                    <a href="{{ route('backend.blasting.index') }}" class="nav-item nav-link {{ request()->routeIs('backend.blasting.*') ? 'active' : '' }}"><i class="fa fa-chart-bar me-2"></i>Laporan Blasting</a>
                    <a href="{{ route('backend.baak.index') }}" class="nav-item nav-link {{ request()->routeIs('backend.baak.*') ? 'active' : '' }}"><i class="fa fa-chart-bar me-2"></i>Data Diterima dari BAAK</a>
                    {{-- <div class="nav-item dropdown">
                        <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown"><i class="far fa-file-alt me-2"></i>Laporan</a>
                        <div class="dropdown-menu bg-transparent border-0">
                            <a href="signin.html" class="dropdown-item">Laporan</a>
                            <a href="signup.html" class="dropdown-item">Laporan</a>
                            <a href="404.html" class="dropdown-item">Laporan</a>
                            <a href="blank.html" class="dropdown-item">Laporan</a>
                        </div>
                    </div> --}}
                </div>
            </nav>
        </div>
        <!-- Sidebar End -->


        <!-- Content Start -->
        <div class="content">
            <!-- Navbar Start -->
            <nav class="navbar navbar-expand sticky-top px-4 py-0"> 
                <a href="index.html" class="navbar-brand d-flex d-lg-none me-4">
                    <h2 class="text-primary mb-0"><i class="fa fa-user-edit"></i></h2>
                </a>
                <a href="#" class="sidebar-toggler flex-shrink-0">
                    <i class="fa fa-bars"></i>
                </a>
                <input class="form-control bg-white border-0" type="search" placeholder="Search">
                {{-- <form class="d-none d-md-flex ms-4">
                    
                </form> --}}
                <div class="navbar-nav align-items-center ms-auto">
                    
                    <div class="nav-item dropdown">
                        <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
                             @if (Auth::user()->foto) 
                            <img class="rounded-circle me-lg-2" src="{{ asset('storage/img-user/' . Auth::user()->foto) }}" alt="" style="width: 40px; height: 40px;">
                             @else 
                            <img class="rounded-circle me-lg-2" src="{{  asset('storage/img-user/img-default.jpg') }}" alt="" style="width: 40px; height: 40px;">
                             @endif 
                            <span class="d-none d-lg-inline-flex">{{ Auth::user()->nama}}</span>
                        </a>
                        <div class="dropdown-menu dropdown-menu-end bg-secondary border-0 rounded-0 rounded-bottom m-0">
                            <a href="{{ route('backend.user.edit', Auth::user()->id) }}" class="dropdown-item">My Profile</a>
                            <a class="dropdown-item" href="" onclick="event.preventDefault(); document.getElementById('keluar-app').submit();">Log Out</a>
                        </div>
                    </div>
                </div>
            </nav>
            <!-- Navbar End -->

             <!-- @yieldAwal --> 
                @yield('content') 
               
        </div>
        <!-- Content End -->


        <!-- Back to Top -->
        <a href="#" class="btn btn-lg btn-green btn-lg-square back-to-top"><i class="bi bi-arrow-up"></i></a>
    </div>

    <!-- JavaScript Libraries (CDN tetap) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>

<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script>
    $(document).ready(function() {
        $('#myTable').DataTable();
    });
</script>

<script src="{{ asset('backend/lib/chart/chart.min.js') }}"></script>
<script src="{{ asset('backend/lib/easing/easing.min.js') }}"></script>
<script src="{{ asset('backend/lib/waypoints/waypoints.min.js') }}"></script>
<script src="{{ asset('backend/lib/owlcarousel/owl.carousel.min.js') }}"></script>
<script src="{{ asset('backend/lib/tempusdominus/js/moment.min.js') }}"></script>
<script src="{{ asset('backend/lib/tempusdominus/js/moment-timezone.min.js') }}"></script>
<script src="{{ asset('backend/lib/tempusdominus/js/tempusdominus-bootstrap-4.min.js') }}"></script>

<!-- Template Javascript -->
<script src="{{ asset('backend/js/main.js') }}"></script>

 <!-- sweetalert --> 
    <script src="{{ asset('sweetalert/sweetalert2.all.min.js') }}"></script> 
    <!-- sweetalert End --> 
    <!-- konfirmasi success--> 
    @if (session('success')) 
    <script> 
        Swal.fire({ 
            icon: 'success', 
            title: 'Berhasil!', 
            text: "{{ session('success') }}" 
        }); 
    </script> 
    @endif 
    <!-- konfirmasi success End-->

    {{-- logout --}}
     <!-- form keluar app --> 
    <form id="keluar-app" action="{{ route('backend.logout') }}" method="POST" class="d-none"> 
        @csrf 
    </form> 
    <!-- form keluar app end -->

    <script>
$(document).ready(function () {

    $(document).on('click', '.show_confirm', function(event) {
        event.preventDefault();

        var form = $(this).closest("form");
        var konfdelete = $(this).data("konf-delete");

        Swal.fire({
            title: 'Konfirmasi Hapus Data?',
            html: "Data yang dihapus <strong>" + konfdelete + "</strong> tidak dapat dikembalikan!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Ya, dihapus',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                form.submit();
            }
        });

    });

});
</script>

<script>
document.addEventListener('input', function(e) {
    if (e.target.name === 'hp') {
        let val = e.target.value.replace(/[^0-9]/g, '');

        if (val.startsWith('62')) {
            val = '0' + val.slice(2);
        }

        e.target.value = val;
    }
});
</script>
@stack('scripts')
</body>

</html>