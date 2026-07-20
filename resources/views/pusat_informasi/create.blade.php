<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Informasi</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="container bg-light p-3 bg-dark">
    <nav class=" container navbar navbar-expand-lg navbar-light bg-white rounded shadow-sm px-4 py-3 mb-4">
        <div class="container-fluid p-0">
            <div class="d-flex align-items-center">
                <img src="/images/formal.png" alt="logo" width="48">
                <div class="ms-2">
                    <h2 class="fw-bold m-0" style="font-size: 1rem; letter-spacing: 0.5px;">OSIS SMKN 1 CIJATI</h2>
                    <small class="text-muted" style="font-size: 0.7rem;">OFFICIAL WEBSITE</small>
                </div>
            </div>
        </div>
    </nav>
    <div class="container-fluid max-w-xl bg-white p-4 rounded shadow-sm">
        <h1 class="h3 fw-bold text-dark mb-4 text-center card-body">Tambah Informasi Baru</h1>
        <form action="{{ route('pusat_informasi.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="mb-3">
                <label for="judul" class="form-label fw-semibold">Judul</label>
                <input type="text" class="form-control" id="judul" name="judul" value="{{ old('judul') }}" placeholder="Masukkan judul informasi..." required>
            </div>
            <div class="mb-3">
                <label for="isi_informasi" class="form-label fw-semibold card-body">Isi Informasi</label>
                <textarea class="form-control" id="isi_informasi" name="isi_informasi" rows="5" placeholder="Tuliskan detail informasi di sini..." required>{{ old('isi_informasi') }}</textarea>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="tanggal" class="form-label fw-semibold">Tanggal</label>
                    <input type="date" class="form-control" id="tanggal" name="tanggal" value="{{ old('tanggal') }}" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="kategori" class="form-label fw-semibold">Kategori</label>
                    <input type="text" class="form-control" id="kategori" name="kategori" value="{{ old('kategori') }}" placeholder="Contoh: Kegiatan, Pengumuman" required>
                </div>
            </div>
            <div class="mb-3">
                <label for="foto" class="form-label fw-semibold">Tambah Foto <span class="text-muted" style="font-size: 0.8rem;">(Hanya JPG/JPEG)</span></label>
                <input type="file" class="form-control" id="foto" name="foto" accept=".jpg,.jpeg">
            </div>
            <div class="mb-3">
                <label for="video" class="form-label fw-semibold">Tambah Video</label>
                <input type="file" class="form-control @error('video') is-invalid @enderror" id="video" name="video" accept="video/mp4,video/mov/video/avi">
                <small class="text-muted">
                    Format: Mp4, MOV, AVI. ukuran maksimal 20 MB.</small>

                     @error('video')
              <div class="invalid-feedback">
                {{ $message }}
            </div>
            @enderror
        </div>
            </div>
            <hr class="my-4 text-muted">
            <div class="d-flex gap-2 justify-content-end">
                <a href="{{ route('pusat_informasi.index') }}" class="btn btn-secondary px-4">
                    Kembali
                </a>
                <button type="submit" class="btn btn-primary px-4">
                    Simpan Data
                </button>
            </div>
        </form>
    </div>
    </div>

<script>
document.getElementById('video').addEventListener('change', function () {
    const file = this.files[0];
    if (file) {
        const maxSize = 20 * 1024 * 1024; 

        if (file.size > maxSize) {
            alert('Ukuran video maksimal 20 MB.');
            this.value = '';
        }
    }
});
</script>


</body>

</html>