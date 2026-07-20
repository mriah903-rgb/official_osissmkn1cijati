<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi - OSIS SMKN 1 Cijati</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="d-flex flex-column align-items-center justify-content-center min-vh-100 p-3" style="background-color: #f4f6f9;">
    
     <div class="d-flex align-items-center  justify-content-center mb-4" style=" max-width: 420px; width: 100%;  margin: 0 auto;">
        <img src="/images/image.png" alt="logo" width="50" class="img-fluid me-3">
        <div>
            <h5 class="fw-bold m-0 text-dark" style="font-size: 1.1rem; letter-spacing: 0.3px;">OSKAZIE</h5>
            <p class="text-secondary m-0 small" style="font-size: 0.85rem;">OSIS SMK NEGERI 1 CIJATI</p>
        </div>
    </div>

    <div class="w-100" style="max-width: 440px;">
        <div class="card border border-light-subtle shadow-sm p-4 p-md-5 text-dark rounded-4 bg-white">
            
            <div class="text-center mb-4">
                <h4 class="fw-bold mb-1 text-dark" style="font-size: 1.5rem;">Buat Akun Baru</h4>
                <p class="text-secondary small mb-0" style="font-size: 0.9rem;">Silakan register sekarang untuk data pengguna</p>
            </div>
            
            <form action="{{ route('registrasi.store') }}" method="POST">
                @csrf
                 
                <div class="form-group mb-3">
                    <label class="form-label text-dark mb-1" style="font-size: 0.9rem;">Username</label>
                    <input type="text" name="username" class="form-control form-control-md rounded-2 border-light-subtle py-2 px-3 text-secondary" placeholder="Masukkan username" value="{{ old('username') }}" required>
                    @error('username')
                        <p class="text-danger small mt-1 mb-0" style="font-size: 12px;">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group mb-3">
                    <label class="form-label text-dark mb-1" style="font-size: 0.9rem;">Email</label>
                    <input type="email" name="email" class="form-control form-control-md rounded-2 border-light-subtle py-2 px-3 text-secondary" placeholder="contoh@example.com" value="{{ old('email') }}" required>
                    @error('email')
                        <p class="text-danger small mt-1 mb-0" style="font-size: 12px;">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group mb-3 text-start">
                    <label class="form-label text-dark mb-1" style="font-size: 0.9rem;">Password</label>
                    <div class="input-group">
                        <input type="password" id="password" name="password" class="form-control form-control-md rounded-start-2 border-light-subtle py-2 ps-3 text-secondary border-end-0" placeholder="Buat password aman" required>
                        <button class="btn border-light-subtle text-secondary px-3 d-flex align-items-center shadow-none border-start-0 bg-transparent"  type="button" id="togglePassword" style="background: none; border-top-right-radius: 0.375rem; border-bottom-right-radius: 0.375rem;">
                            <i class="fa-solid fa-eye" id="eyeIcon"></i>
                        </button>
                    </div>

                    @error('password')
                        <p class="text-danger small mt-1 mb-0" style="font-size: 12px;">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group mb-3">
                    <label class="form-label text-dark mb-1" style="font-size: 0.9rem;">Role</label>
                    <input type="text" name="role" class="form-control form-control-md rounded-2 border-light-subtle py-2 px-3 text-secondary" placeholder="Contoh: siswa" value="{{ old('role') }}" required>
                    @error('role')
                        <p class="text-danger small mt-1 mb-0" style="font-size: 12px;">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group mb-4">
                    <label class="form-label text-dark mb-1" style="font-size: 0.9rem;">Status Aktif</label>
                    <input type="text" name="status_aktif" class="form-control form-control-md rounded-2 border-light-subtle py-2 px-3 text-secondary" placeholder="Contoh: Aktif" value="{{ old('status_aktif') }}" required>
                    @error('status_aktif')
                        <p class="text-danger small mt-1 mb-0" style="font-size: 12px;">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit" class="btn text-white w-100 py-2 fw-semibold rounded-2 border-0 mb-4 transition" style="background-color: #5f8dde; font-size: 0.95rem;"> Simpan Akun
                </button>

                <div class="text-center">
                    <p class="small text-dark mb-0" style="font-size: 0.9rem;">
                        Sudah memiliki akun? <a href="{{ route('login') }}" class="text-dark fw-semibold text-decoration-underline">Login</a>
                    </p>
                </div>
            </form>
            
        </div> 
    </div> 

    
</body>

</html>