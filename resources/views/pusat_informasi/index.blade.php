<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pusat Informasi - OSKAZIE</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/pusatinformasi.css') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class=" container mx-3 card-body bg-light">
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
    @if(session('success'))
        <div class="alert alert-success mt-3 shadow-sm">
            {{ session('success') }}
        </div>
    @endif

    <div class="container-fluid px-0 min-vh-100">
        <div class="text-center mb-5 mt-4 text-dark">
            <h3 class="h6 text-secondary fw-semibold">Daftar Berita & Ragam Kegiatan Terkini</h3>
        </div>

        @if($pusat_informasi->isEmpty())
            <div class="alert alert-warning text-center shadow-sm max-w-md mx-auto" role="alert">
                Belum ada informasi yang diterbitkan saat ini.
            </div>
        @else
            <div class="row justify-content-center g-4">
                @foreach($pusat_informasi as $info)
                    <div class="col-12 col-md-6 col-lg-4">
                        <div class="card shadow-sm border-0 rounded-3 overflow-hidden bg-white h-100 d-flex flex-column"> 
                            @if($info->foto)
                                <div class="bg-light d-flex align-items-center justify-content-center" style="max-height: 320px; overflow: hidden;">
                                    <img src="{{ asset('storage/' . $info->foto) }}" class="card-img-top w-100 img-fluid" style="height: auto; max-height: 320px; object-fit: contain; background-color: #f8f9fa;" alt="{{ $info->judul }}">
                                </div>
                            @endif
                            <div class="card-body p-3 d-flex flex-column flex-grow-1">
                                <h4 class="card-title fw-bold text-dark mb-2" style="font-size: 1.2rem; line-height: 1.4;">
                                    {{ $info->judul }}
                                </h4>
                                <div class="d-flex flex-wrap gap-2 mb-3 text-muted small border-bottom pb-2" style="font-size: 0.75rem;">
                                    <span><i class="fa-solid fa-tag me-1"></i><b>Kategori:</b> {{ $info->kategori }}</span>
                                    <span class="text-secondary">|</span>
                                    <span><i class="fa-solid fa-calendar me-1"></i><b>Tanggal:</b> {{ $info->tanggal }}</span>
                                </div>
                                <p class="card-text text-dark text-wrap flex-grow-1" style="text-align: justify; line-height: 1.5; font-size: 0.88rem; opacity: 0.9;">
                                    {{ Str::limit($info->isi_informasi, 180, '...') }}
                                </p>

                                @if($info->video)
                                    <div class="mt-2">
                                        <small class="fw-bold d-block mb-1 text-muted small"><i class="fa-solid fa-video me-1"></i> Video Lampiran:</small>
                                        <div class="ratio ratio-16x9">
                                            <video controls class="rounded">
                                                <source src="{{ asset('storage/' . $info->video) }}" type="video/mp4">
                                            </video>
                                        </div>
                                    </div>
                                @endif
                            </div>
                            <div class="card-footer bg-white border-top-0 p-3 d-flex justify-content-between align-items-center mt-auto"> 
                                  @if(auth()->check() && auth()->user()->role == 'admin')
                                <a href="{{ route('pusat_informasi.show', $info->id) }}" class="btn btn-primary btn-sm px-3 fw-semibold rounded-pill">
                                    Detail
                                </a>
                              
                                    <div class="d-flex gap-1">
                                        <a href="{{ route('pusat_informasi.edit', $info->id) }}" class="btn btn-warning btn-sm text-white px-2 fw-semibold rounded-pill">
                                            Update
                                        </a>  
                                        <form action="{{ route('pusat_informasi.destroy', $info->id) }}" method="POST" class="d-inline m-0">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm px-2 fw-semibold rounded-pill" onclick="return confirm('Yakin ingin menghapus data ini?')">
                                                Delete
                                            </button>
                                        </form>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="d-flex justify-content-center mt-5">
                {{ $pusat_informasi->links() }}
            </div>
        @endif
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