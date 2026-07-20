<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-light">
    <div class="mb-4 text-end">
    <a href="{{ route('formulir.index') }}" class="btn text-white fw-bold px-4 py-2.5 rounded-3 w-100 w-sm-auto shadow-sm d-inline-flex align-items-center justify-content-center" style="background-color: #0d2c4c; transition: all 0.3s ease;">
        <span>Kelola Data Anggota</span>
        <i class="fa-solid fa-arrow-right ms-2 animate-arrow"></i>
    </a>
</div>

    <div class="container py-4 px-2 px-sm-3 px-md-5">
        
        <div class="card shadow-sm border-0 rounded-3 overflow-hidden mb-4">
            <div class="card-body p-4 text-white d-flex flex-column flex-sm-row align-items-center text-center text-sm-start" style="background-color:#0d2c4c;">
                <div class="bg-white text-dark rounded-3 p-3 mb-3 mb-sm-0 me-sm-4 d-flex align-items-center justify-content-center shadow-sm" style="width: 60px; height: 60px; --bs-bg-opacity: 0.15;">
                    <i class="fa-solid fa-chart-line fa-2xl text-white"></i>
                </div>
                <div>
                    <h1 class="fw-bold m-0 fs-3 fs-md-2">Dashboard</h1>
                    <p class="text-white-50 m-0 small">Ringkasan data statistik sistem saat ini</p>
                </div>
            </div>
        </div>

        <div class="mb-4 text-end">
            <a href="{{ route('formulir.index') }}" class="btn text-white fw-bold px-4 py-2 rounded-3 w-100 w-sm-auto shadow-sm" style="background-color: #0d2c4c;">
                <i class="fa-solid fa-users me-2"></i>Kelola Anggota
            </a>
        </div>
        <div class="row g-3 mb-4">
            <div class="col-12 col-sm-6">
                <div class="card border-0 shadow-sm rounded-3 bg-white p-4 h-100 d-flex flex-row align-items-center justify-content-between">
                    <div>
                        <p class="text-muted mb-1 text-uppercase fw-bold small style-track" style="letter-spacing: 0.5px;">Total Admin</p>
                        <h2 class="fw-black text-dark m-0 display-6 fw-bold">{{ $totalAdmin }}</h2>
                    </div>
                    <div class="rounded-circle p-3 d-flex align-items-center justify-content-center shadow-sm" style="width: 60px; height: 60px; background-color: rgba(13, 44, 76, 0.1); color: #0d2c4c;">
                        <i class="fa-solid fa-user-shield fa-xl"></i>
                    </div>
                </div>
            </div>

            <div class="col-12 col-sm-6">
                <div class="card border-0 shadow-sm rounded-3 bg-white p-4 h-100 d-flex flex-row align-items-center justify-content-between">
                    <div>
                        <p class="text-muted mb-1 text-uppercase fw-bold small style-track" style="letter-spacing: 0.5px;">Total Siswa</p>
                        <h2 class="fw-black text-dark m-0 display-6 fw-bold">{{ $totalSiswa }}</h2>
                    </div>
                    <div class="rounded-circle p-3 d-flex align-items-center justify-content-center shadow-sm" style="width: 60px; height: 60px; background-color: rgba(13, 44, 76, 0.1); color: #0d2c4c;">
                        <i class="fa-solid fa-users fa-xl"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-12 col-md-6">
                <div class="card border-0 shadow-sm rounded-3 bg-white h-100 overflow-hidden">
                    <div class="card-header bg-white py-3 border-light-subtle d-flex align-items-center">
                        <i class="fa-solid fa-briefcase me-2" style="color: #0d2c4c;"></i>
                        <h5 class="fw-bold text-dark m-0 fs-6">Data Jabatan</h5>
                    </div>
                    <div class="card-body p-3 p-sm-4">
                        <ul class="list-group list-group-flush">
                            @forelse($dataJabatan as $jabatan)
                                <li class="list-group-item d-flex justify-content-between align-items-center px-0 bg-transparent text-secondary text-capitalize">
                                    <span>{{ $jabatan->jabatan }}</span>
                                    <span class="badge rounded-pill px-3 py-2 fw-bold text-white shadow-sm" style="background-color: #0d2c4c;">{{ $jabatan->jumlah }}</span>
                                </li>
                            @empty
                                <li class="list-group-item text-center text-muted border-0 py-3">Tidak ada data jabatan</li>
                            @endforelse
                        </ul>
                    </div>
                </div>
            </div>

            <div class="col-12 col-md-6">
                <div class="card border-0 shadow-sm rounded-3 bg-white h-100 overflow-hidden">
                    <div class="card-header bg-white py-3 border-light-subtle d-flex align-items-center">
                        <i class="fa-solid fa-graduation-cap me-2" style="color: #0d2c4c;"></i>
                        <h5 class="fw-bold text-dark m-0 fs-6">Data Kelas</h5>
                    </div>
                    <div class="card-body p-3 p-sm-4">
                        <ul class="list-group list-group-flush">
                            @forelse($dataKelas as $kelas)
                                <li class="list-group-item d-flex justify-content-between align-items-center px-0 bg-transparent text-secondary text-uppercase">
                                    <span>{{ str_replace('kelas-', '', $kelas->kelas) }}</span>
                                    <span class="badge bg-light text-dark border rounded-pill px-3 py-2 fw-bold shadow-sm">{{ $kelas->jumlah }}</span>
                                </li>
                            @empty
                                <li class="list-group-item text-center text-muted border-0 py-3">Tidak ada data kelas</li>
                            @endforelse
                        </ul>
                    </div>
                </div>
            </div>
        </div>
  
</body>
</html>