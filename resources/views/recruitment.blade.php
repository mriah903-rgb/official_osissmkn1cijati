<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tentang OSIS - OSKAZIE</title>
    
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <link rel="stylesheet" href="{{ asset('css/pusatinformasi.css') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js']) 
</head>
<body class="mx-3 card-body bg-light text-dark">
    <nav class="navbar navbar-expand-lg navbar-light bg-white rounded-3 shadow-sm px-3 py-3 mb-4">
    <div class="container-fluid p-0">
        
        <div class="d-flex align-items-center gap-3">
            <img src="/images/formal.png" alt="logo" width="48" height="48" class="object-fit-container">
            <div class="ms-2">
                <h2 class="fw-bold m-0" style="font-size: 1rem; letter-spacing: 0.5px; color: #0d2c4c;">OSIS SMKN 1 CIJATI</h2>
                <small class="text-muted fw-bold" style="font-size: 0.7rem;">OFFICIAL WEBSITE</small>
            </div>
        </div>

        <button class="navbar-toggler border-0 shadow-none d-block d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasNavbar" aria-controls="offcanvasNavbar" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="offcanvas offcanvas-end d-block d-lg-none" tabindex="-1" id="offcanvasNavbar" aria-labelledby="offcanvasNavbarLabel">
            <div class="offcanvas-header border-bottom">
                <h5 class="offcanvas-title fw-bold" id="offcanvasNavbarLabel" style="color: #0d2c4c;">Menu</h5>
                <button type="button" class="btn-close shadow-none" data-bs-dismiss="offcanvas" aria-label="Close"></button>
            </div>
            <div class="offcanvas-body">
                <ul class="navbar-nav gap-2">
                    <li class="nav-item">
                        <a href="beranda" class="nav-link rounded px-3 fw-semibold {{ Request::is('beranda') ? 'bg-dark text-white' : 'text-dark' }}">Home</a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('pusat_informasi.index') }}" class="nav-link rounded px-3 fw-semibold {{ Request::routeIs('pusat_informasi.*') ? 'bg-dark text-white' : 'text-dark' }}">Information</a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('recruitment') }}" class="nav-link rounded px-3 fw-semibold {{ Request::routeIs('recruitment') ? 'bg-dark text-white' : 'text-dark' }}">Lainnya</a>
                    </li>
                </ul>
                <div class="d-flex flex-column gap-2 mt-4">
                    <a href="{{ route('login') }}" class="btn btn-outline-dark rounded-pill fw-semibold btn-sm">Login</a>
                    <a href="{{ route('registrasi') }}" class="btn btn-dark rounded-pill fw-semibold btn-sm">Daftar</a>
                </div>
            </div>
        </div>
        <div class="collapse navbar-collapse d-none d-lg-flex justify-content-end" id="navbarNav">
            <ul class="navbar-nav bg-light p-1 rounded-pill border gap-1 justify-content-center my-0 me-3">
                <li class="nav-item">
                    <a href="beranda" class="nav-link-custom nav-link rounded-pill px-4 fw-semibold btn-sm {{ Request::is('beranda') ? 'bg-dark text-white' : 'text-dark' }}">Home</a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('pusat_informasi.index') }}" class="nav-link-custom nav-link rounded-pill px-4 fw-semibold btn-sm {{ Request::routeIs('pusat_informasi.*') ? 'bg-dark text-white' : 'text-dark' }}">Information</a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('recruitment') }}" class="nav-link-custom nav-link rounded-pill px-4 fw-semibold btn-sm {{ Request::routeIs('recruitment') ? 'bg-dark text-white' : 'text-dark' }}">Lainnya</a>
                </li>
            </ul>
            <div class="d-flex gap-2 align-items-center">
                <a href="{{ route('login') }}" class="btn btn-outline-dark rounded-pill px-4 fw-semibold shadow-sm btn-sm">Login</a>
                <a href="{{ route('registrasi') }}" class="btn btn-dark rounded-pill px-4 fw-semibold shadow-sm btn-sm">Daftar</a>
            </div>
        </div>
    </div>
</nav>
         <div class="d-flex gap-2 justify-content-center">
                    @if(auth()->check())
                        <form action="{{ route('logout') }}" method="POST" class="d-inline m-0">
                            @csrf
                            <button type="submit" class="btn btn-outline-danger rounded-pill px-3 fw-semibold shadow-sm btn-sm">Logout</button>
                        </form>
                    @else   
                    @endif
                </div>
            </div>
        </div>
    </nav>

    <div class="container px-0" style="max-width: 950px; min-vh-100;">

        <div class="row g-3 mb-4 align-items-stretch">
            
            <div class="col-12 col-md-7">
                <div class="card shadow-sm border-0 h-100 rounded-3">
                    <div class="card-body p-4 d-flex flex-column justify-content-center">
                        <h5 class="card-title text-primary fw-bold mb-2 fs-5">
                        OSIS adalah singkatan dari Organisasi Siswa Intra Sekolah
                        </h5>
                        <hr class="my-3 opacity-25">
                        <p class="card-text text-dark lh-lg" style="text-align: justify; font-size: 0.95rem;">
                            OSIS merupakan satu-satunya organisasi resmi yang diakui di tingkat <b class="text-primary">SMP, SMA, dan SMK</b> di Indonesia untuk mewadahi berbagai macam kegiatan, kreativitas, serta penyalur aspirasi seluruh siswa.
                        </p>
                        <p class="card-text text-secondary lh-lg mb-0" style="text-align: justify; font-size: 0.9rem;">
                            Kata <span class="fw-semibold text-dark">"Intra Sekolah"</span> menegaskan bahwa organisasi ini berada sepenuhnya di dalam lingkungan internal sekolah dan tidak terikat dengan organisasi luar manapun.
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-12 col-md-5  p-1 p-5 ">
                <div class="card shadow-sm border-0 h-100 text-center p-4 d-flex align-items-center justify-content-center bg-white rounded-3"style="bacground-color:blue;">
                    <img src="/images/pendidikan.png" class="img-fluid rounded" alt="Logo OSIS" style="max-height: 300x; object-fit: contain;" width="500">
                </div>
            </div>
        </div>
        <div class="card shadow-sm border-0 rounded-3 mb-5">
            <div class="card-body p-4">
                <h2 class="h5 fw-bold text-dark mb-3 border-bottom pb-2">
                    <i class="fa-solid fa-star text-warning me-2"></i>Fungsi Utama OSIS:
                </h2>
                
                <ul class="list-group list-group-flush">
                    <li class="list-group-item px-0 py-3 d-flex align-items-start gap-2 border-0">
                        <span class="badge bg-primary mt-1">1</span>
                        <div>
                            <strong class="text-primary d-block mb-1">Sebagai Wadah:</strong> 
                            <span class="text-secondary" style="font-size: 0.9rem;">Menampung aspirasi, bakat, minat, kreativitas, dan ragam kegiatan positif seluruh siswa di sekolah.</span>
                        </div>
                    </li>
                    <li class="list-group-item px-0 py-3 d-flex align-items-start gap-2 border-0">
                        <span class="badge bg-success mt-1">2</span>
                        <div>
                            <strong class="text-success d-block mb-1">Sebagai Motivator:</strong> 
                            <span class="text-secondary" style="font-size: 0.9rem;">Mengajak, memicu, dan menginspirasi siswa lain agar aktif berorganisasi, mengasah soft skill, dan terus mengukir prestasi.</span>
                        </div>
                    </li>
                    <li class="list-group-item px-0 py-3 d-flex align-items-start gap-2 border-0">
                        <span class="badge bg-warning text-dark mt-1">3</span>
                        <div>
                            <strong class="text-warning text-dark d-block mb-1">Sebagai Preventif:</strong> 
                            <span class="text-secondary" style="font-size: 0.9rem;">Membentengi sekaligus mengarahkan siswa agar terhindar dari pengaruh negatif lingkungan dengan mengadakan kegiatan internal yang bermanfaat.</span>
                        </div>
                    </li>
                </ul>
            </div>
        </div>

    </div>
<footer class="bg-dark text-white pt-5 pb-4 mt-5 mx-n3 mb-n4 border-top">
        <div class="container-fluid px-4"> 
            <div class="row align-items-center gy-4">
                <div class="col-md-9 d-flex flex-column flex-sm-row align-items-sm-center gap-3">
                    <img src="/images/image.png" alt="Logo SMK" style="width: 70px; height: auto;">
                    <div>
                        <h2 class="fw-bold m-0 fs-5 text-white">OSIS SMK Negeri 1 Cijati</h2>
                        <p class="m-0 mt-1 small text-white-50">
                            Arjunesha Pradiptaluya Generation 2026/2027
                        </p>
                    </div>
                </div>
        
                <div class="col-md-3 d-flex justify-content-md-end justify-content-center gap-2">
                    <a href="#" class="btn btn-outline-light btn-sm rounded-circle"><i class="fa-brands fa-facebook-f"></i></a>
                    <a href="https://www.instagram.com/osissmkn1cijati?igsh=bXdzNnVxZWp6N3E2" target="_blank" class="btn btn-outline-light btn-sm rounded-circle"><i class="fa-brands fa-instagram"></i></a>
                    <a href="#" class="btn btn-outline-light btn-sm rounded-circle"><i class="fa-brands fa-tiktok"></i></a>
                </div>
            </div>

            <hr class="my-4" style="border-color: rgba(255,255,255,0.15); opacity: 1;">

            <div class="row">
                <div class="col text-center">
                    <p class="m-0 small text-white-50">
                        &copy; Copyright OSIS SMK Negeri 1 Cijati 2026 | <span class="fw-semibold text-white">The Letter</span>
                    </p>
                </div>
            </div>
        </div>
    </footer>


</body>

</html>