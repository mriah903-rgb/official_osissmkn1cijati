<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
       <title>osissmkn1cijati-official</title>
</head>
    <body class="container bg-right">
    <div class="container-fluid px-3 px-md-4 px-lg-7 pt-3">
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
        <div class="text-center mb-5 mt-4 text-dark overflow-hidden position-relative bg-white py-3 rounded-3 shadow-sm border">
            <div id="js-marquee-container" style="width: 100%; overflow: hidden; white-space: nowrap;">
                <h1 id="js-marquee-text" class="fw-bold d-inline-block m-0" style="color: #0d2c4c; font-size: 2.3rem; padding-left: 100%; letter-spacing: 1px;">
                   Welcome OSIS SMKN 1 Cijati 
                </h1>
            </div>
            <p class="text-muted mt-2 fw-medium mb-0 small">Wadah Kreativitas, Inspirasi, dan Kolaborasi Siswa</p>
        </div>
        <div class="container px-0">
            <div class="card shadow-sm border-0 rounded-3 p-4 p-md-5 mb-4 bg-white">
                <h2 class="fw-bold h4 mb-3" style="color: #0d2c4c;"><i class="fa-solid fa-bookmark me-2"></i>Latar Belakang OSIS</h2>
                <p class="text-secondary lh-lg mb-3" style="text-align: justify;">
                    Organisasi Siswa Intra Sekolah atau yang disingkat OSIS adalah sebuah Organisasi Resmi Tunggal di sekolah dalam Pendidikan di Indonesia yang diakui oleh Departemen Pendidikan dan Kebudayaan sejak 21 Maret 1970. Organisasi ini memiliki peran sebagai penggerak siswa untuk aktif berkontribusi di sekolah. Wadah Pembinaan Kesiswaan di Sekolah untuk pengembangan Minat, Bakat serta Potensi siswa. Ia berfungsi sebagai wadah untuk membicarakan beberapa hal tentang sekolah lebih lanjut, seperti Acara, Lomba, dan lain sebagainya.
                </p>
                <p class="text-secondary lh-lg mb-0" style="text-align: justify;">
                    OSIS terdapat di Sekolah Menengah Pertama (SMP) dan Sekolah Menengah Atas (SMA). Beberapa tugas OSIS adalah menyiapkan acara sekolah dengan mengajukan proposal kepada pihak sekolah melalui berbagai pertimbangan dan kesepakatan bersama, mengumpulkan iuran dari setiap warga sekolah untuk pendanaan kegiatan maupun donasi kepada warga sekolah yang tertimpa kemalangan, seperti korban banjir Sumatera 2025.
                </p>
            </div>
            <div class="row g-4 mb-4">
                <div class="col-md-6">
                    <div class="card shadow-sm border-0 rounded-3 p-4 h-100 bg-white">
                        <h2 class="fw-bold h4 mb-3" style="color: #0d2c4c;"><i class="fa-solid fa-sitemap me-2"></i>Struktur Kepengurusan</h2>
                        <p class="text-muted small">OSIS mempunyai sebuah kepengurusan, berikut struktur atau susunan pembina yang ada di dalamnya:</p>
                        <ol class="lh-lg ps-3 text-secondary">
                            <li>Kepala Sekolah.</li>
                            <li>Wakil Kepala Sekolah Bidang Kesiswaan (sebagai Wakil Pembina).</li>
                            <li>Guru sebagai Anggota Pembina yang berfungsi sebagai pendamping dalam pelaksanaan kegiatan pembinaan kesiswaan di sekolah. Tugasnya sesuai dengan bidang yang ada pada struktur Kepengurusan.</li>
                        </ol>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card shadow-sm border-0 rounded-3 p-4 h-100 bg-white">
                        <h2 class="fw-bold h4 mb-3" style="color: #0d2c4c;"><i class="fa-solid fa-bullseye me-2"></i>Tujuan OSIS</h2>
                        <p class="text-muted small">Beberapa tujuan utama yang ingin dicapai oleh kepengurusan OSIS antara lain:</p>
                        <ol class="lh-lg ps-3 text-secondary">
                            <li>Meningkatkan generasi penerus yang beriman dan bertakwa.</li>
                            <li>Membangun landasan kepribadian yang kuat dan menghargai HAM dan kebebasan berbicara.</li>
                            <li>Membangun wawasan kebangsaan dan rasa cinta tanah air.</li>
                            <li>Memperdalam sikap sportif, jujur, disiplin, dan bertanggung jawab.</li>
                        </ol>
                    </div>
                </div>
            </div>
            <div class="card shadow-sm border-0 rounded-3 p-4 p-md-5 mb-5 bg-white">
                <h2 class="fw-bold h4 mb-3" style="color: #0d2c4c;"><i class="fa-solid fa-history me-2"></i>Latar Belakang Berdirinya OSIS</h2>
                <p class="lh-lg text-secondary mb-0" style="text-align: justify;">
                    Latar belakang terbentuknya OSIS dipengaruhi oleh munculnya berbagai organisasi siswa yang bersifat politis di luar sekolah pada periode 1970-an, yang menyebabkan loyalitas ganda pada siswa. Pemerintah kemudian menetapkan OSIS sebagai salah satu dari "Empat Jalur Pembinaan Kesiswaan" guna menghindari perpecahan antar siswa. Hal ini sejalan dengan tujuan pendidikan nasional dalam Undang-Undang Dasar 1945 dan UU No. 20 Tahun 2003 tentang Sistem Pendidikan Nasional.
                </p>
            </div>
        </div>
    </div>
    <footer class="bg-dark text-white pt-5 pb-4 border-top w-100">
        <div class="container-fluid px-4 px-lg-5"> 
            <div class="row align-items-center gy-4">
                <div class="col-md-9 d-flex flex-column flex-sm-row align-items-sm-center gap-3">
                    <img src="/images/image.png" alt="Logo SMK" style="width: 65px; height: auto;" class="object-fit-contain">
                    <div>
                        <h2 class="fw-bold m-0 fs-5 text-white">OSIS SMK Negeri 1 Cijati</h2>
                        <p class="m-0 mt-1 small text-white-50">
                            Arjunesha Pradiptaluya Generation 2026/2027
                        </p>
                    </div>
                </div>
                <div class="col-md-3 d-flex justify-content-md-end justify-content-center gap-2">
                    <a href="#" class="btn btn-outline-light btn-sm rounded-circle d-flex align-items-center justify-content-center" style="width: 36px; height: 36px;"><i class="fa-brands fa-facebook-f"></i></a>
                    <a href="https://www.instagram.com/osissmkn1cijati?igsh=bXdzNnVxZWp6N3E2" target="_blank" class="btn btn-outline-light btn-sm rounded-circle d-flex align-items-center justify-content-center" style="width: 36px; height: 36px;"><i class="fa-brands fa-instagram"></i></a>
                    <a href="#" class="btn btn-outline-light btn-sm rounded-circle d-flex align-items-center justify-content-center" style="width: 36px; height: 36px;"><i class="fa-brands fa-tiktok"></i></a>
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
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const text = document.getElementById("js-marquee-text");
            const container = document.getElementById("js-marquee-container");
            
            if (!text || !container) return;

            let position = container.offsetWidth; 
            const speed = 2.5; 

            function animateMarquee() {
                position -= speed;
                
                if (position < -text.offsetWidth) {
                    position = container.offsetWidth;
                }
                
                text.style.transform = `translateX(${position}px)`;
                text.style.paddingLeft = "0px"; 
                
                requestAnimationFrame(animateMarquee);
            }
            animateMarquee();
            window.addEventListener('resize', () => {
                position = container.offsetWidth;
            });
        });
    </script>
</body>

</html>