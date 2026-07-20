<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login OSIS SMKN 1 Cijati</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="d-flex flex-column align-items-center justify-content-center min-vh-100 p-3" 
      style="background: linear-gradient(rgba(0, 0, 0, 0.4), rgba(0, 0, 0, 0.4)), url('images/galeri.jpeg') no-repeat center center fixed; background-size: cover;"></body>
    <div class="d-flex align-items-center  justify-content-center mb-4" style=" max-width: 420px; width: 100%;  margin: 0 auto;">
        <img src="/images/image.png" alt="logo" width="50" class="img-fluid me-3">
        <div>
            <h5 class="fw-bold m-0 text-light" style="font-size: 1.1rem; letter-spacing: 0.3px;">OSKAZIE</h5>
            <p class="text-light m-0 small" style="font-size: 0.88rem;">OSIS SMK NEGERI 1 CIJATI</p>
        </div>
    </div>
    <div class="w-100" style="max-width: 420px;">
        <div class="card border border-light-subtle shadow-sm p-4 p-md-5 text-dark rounded-4 bg-white">
            
            <div class="text-center mb-4">
                <h4 class="fw-bold mb-1 text-dark" style="font-size: 1.5rem;">Selamat Datang</h4>
                <p class="text-secondary small mb-0" style="font-size: 0.9rem;">Silakan login menggunakan akun Anda</p>
            </div>
            
            <form action="{{ route('login.proses') }}" method="POST">
                @csrf
                 
                <div class="form-group mb-3 text-start">
                    <label class="form-label text-dark mb-1" style="font-size: 0.9rem;">Username</label>
                    <input type="text" name="username" class="form-control form-control-md rounded-2 border-light-subtle py-2 px-3 text-secondary" placeholder="Masukkan username Anda" value="{{ old('username') }}" required>
                    @error('username')
                        <p class="text-danger small mt-1 mb-0" style="font-size: 12px;">{{ $message }}</p>
                    @enderror
                </div>
                <div class="form-group mb-3">
                    <label class="form-label text-dark mb-1" style="font-size: 0.9rem;">Password</label>
                    <div class="position-relative">
                        <input type="password" id="password" name="password" class="form-control form-control-md rounded-2 border-light-subtle py-2 ps-3 pe-5 text-secondary" placeholder="Buat password aman" required>
                        <button class="btn border-0 text-secondary position-absolute end-0  top-0 h-100 px-3   d-flex align-item-center shadow-none" type="button" id="togglePassword" style="z-index: 10; background: none; display: flex; align-items: center;">
                            <i class="fa-solid fa-eye " id="eyeIcon "></i>
                        </button>
                    </div>
                    @error('password')
                        <p class="text-danger small mt-1 mb-0" style="font-size: 12px;">{{ $message }}</p>
                    @enderror
                </div>
                
                <div class="form-check text-start mb-4">
                    <input class="form-check-input border-light-subtle" type="checkbox" id="rememberMe">
                    <label class="form-check-label text-dark small" for="rememberMe" style="user-select: none;">
                        Ingat saya
                    </label>
                </div>

                <button type="submit" class="btn text-dark w-100 py-2 fw-semibold rounded-2 border-0 mb-4 transition" style="background-color: #95b6f1; font-size: 0.95rem;">
                    Login
                </button>

                <div class="text-center">
                    <p class="small text-dark mb-0" style="font-size: 0.9rem;">
                        Kamu belum punya akun? <a href="{{ route('registrasi') }}" class="text-dark fw-semibold text-decoration-underline">Daftar</a>
                    </p>
                </div>
            </form>
           
        </div> 
    </div> 

    

   
</body>

</html>