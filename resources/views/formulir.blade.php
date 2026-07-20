<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/pusatinformasi.css') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <title>CRUD Anggota</title>
</head>

<body class=" container bg-light" style="background-color: white !important;"> 
    
    <div class="container py-4 px-2 px-sm-3 px-md-5">
        
        <div class="card shadow-sm border-0 rounded-3 overflow-hidden mb-4">
            <div class="card-body text-center p-4" style="background-color: #0d2c4c;">
                <div class="mb-2">
                    <img src="{{ asset('images/image.png') }}" alt="Logo" class="img-fluid" style="max-height: 75px; width: auto;">
                </div>
                <h2 class="text-white mb-0 fw-bold fs-4 fs-md-2">Formulir Anggota</h2>
            </div>
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-3" id="success-alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-3">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="card shadow-sm border-0 rounded-3 mb-4">
            <div class="card-body p-3 p-sm-4">
                @if(isset($anggotayangdiedit))
                    @if(auth()->check() && auth()->user()->role == 'admin')
                        <h3 class="mb-3 fs-5 fw-bold text-dark">Edit Data Anggota: <span style="color: #0d2c4c;">{{ $anggotayangdiedit->nama }}</span></h3>
                        <form action="{{ route('formulir.update', $anggotayangdiedit->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            
                            <div class="mb-3">
                                <label class="form-label fw-semibold text-secondary">Nama:</label>
                                <input type="text" name="nama" class="form-control rounded-3" value="{{ $anggotayangdiedit->nama }}" placeholder="Masukkan nama" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold text-secondary">Kelas:</label>
                                <select name="kelas" class="form-select rounded-3">
                                    <option value="kelas-x rpl 1" {{ $anggotayangdiedit->kelas == 'kelas-x rpl 1' ? 'selected' : '' }}>Kelas X RPL 1</option>
                                    <option value="kelas-x rpl 2" {{ $anggotayangdiedit->kelas == 'kelas-x rpl 2' ? 'selected' : '' }}>Kelas X RPL 2</option>
                                    <option value="kelas-xi rpl 1" {{ $anggotayangdiedit->kelas == 'kelas-xi rpl 1' ? 'selected' : '' }}>Kelas XI RPL 1</option>
                                    <option value="kelas-xi rpl 2" {{ $anggotayangdiedit->kelas == 'kelas-xi rpl 2' ? 'selected' : '' }}>Kelas XI RPL 2</option>
                                    <option value="kelas-x bd 1" {{ $anggotayangdiedit->kelas == 'kelas-x bd 1' ? 'selected' : '' }}>Kelas X BD 1</option>
                                    <option value="kelas-x bd 2" {{ $anggotayangdiedit->kelas == 'kelas-x bd 2' ? 'selected' : '' }}>Kelas X BD 2</option>
                                    <option value="kelas-xi bd 1" {{ $anggotayangdiedit->kelas == 'kelas-xi bd 1' ? 'selected' : '' }}>Kelas XI BD 1</option>
                                    <option value="kelas-xi bd 2" {{ $anggotayangdiedit->kelas == 'kelas-xi bd 2' ? 'selected' : '' }}>Kelas XI BD 2</option>
                                    <option value="kelas-x aphp 1" {{ $anggotayangdiedit->kelas == 'kelas-x aphp 1' ? 'selected' : '' }}>Kelas X APHP 1</option>
                                    <option value="kelas-x aphp 2" {{ $anggotayangdiedit->kelas == 'kelas-x aphp 2' ? 'selected' : '' }}>Kelas X APHP 2</option>
                                    <option value="kelas-xi aphp 1" {{ $anggotayangdiedit->kelas == 'kelas-xi aphp 1' ? 'selected' : '' }}>Kelas XI APHP 1</option>
                                    <option value="kelas-xi aphp 2" {{ $anggotayangdiedit->kelas == 'kelas-xi aphp 2' ? 'selected' : '' }}>Kelas XI APHP 2</option>
                                    <option value="kelas-x to 1" {{ $anggotayangdiedit->kelas == 'kelas-x to 1' ? 'selected' : '' }}>Kelas X TO 1</option>
                                    <option value="kelas-x to 2" {{ $anggotayangdiedit->kelas == 'kelas-x to 2' ? 'selected' : '' }}>Kelas X TO 2</option>
                                    <option value="kelas-xi to 1" {{ $anggotayangdiedit->kelas == 'kelas-xi to 1' ? 'selected' : '' }}>Kelas XI TO 1</option>
                                    <option value="kelas-xi to 2" {{ $anggotayangdiedit->kelas == 'kelas-xi to 2' ? 'selected' : '' }}>Kelas XI TO 2</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold text-secondary">Jabatan:</label>
                                <select name="jabatan" class="form-select rounded-3">
                                    <option value="ketua" {{ $anggotayangdiedit->jabatan == 'ketua' ? 'selected' : '' }}>Ketua</option>
                                    <option value="wakil" {{ $anggotayangdiedit->jabatan == 'wakil' ? 'selected' : '' }}>Wakil</option>
                                    <option value="sekretaris" {{ $anggotayangdiedit->jabatan == 'sekretaris' ? 'selected' : '' }}>Sekretaris</option>
                                    <option value="bendahara" {{ $anggotayangdiedit->jabatan == 'bendahara' ? 'selected' : '' }}>Bendahara</option>
                                    <option value="koordinator departemen" {{ $anggotayangdiedit->jabatan == 'koordinator departemen' ? 'selected' : '' }}>Koordinator Departemen</option>
                                    <option value="sekbid keamanan" {{ $anggotayangdiedit->jabatan == 'sekbid keamanan' ? 'selected' : '' }}>Sekbid Keamanan</option>
                                    <option value="sekbid keagamaan" {{ $anggotayangdiedit->jabatan == 'sekbid keagamaan' ? 'selected' : '' }}>Sekbid Keagamaan</option>
                                    <option value="sekbid kesehatan" {{ $anggotayangdiedit->jabatan == 'sekbid kesehatan' ? 'selected' : '' }}>Sekbid Kesehatan</option>
                                    <option value="sekbid pendidikan" {{ $anggotayangdiedit->jabatan == 'sekbid pendidikan' ? 'selected' : '' }}>Sekbid Pendidikan</option>
                                    <option value="sekbid kewirausahaan" {{ $anggotayangdiedit->jabatan == 'sekbid kewirausahaan' ? 'selected' : '' }}>Sekbid Kewirausahaan</option>
                                    <option value="sekbid multimedia" {{ $anggotayangdiedit->jabatan == 'sekbid multimedia' ? 'selected' : '' }}>Sekbid Multimedia</option>
                                </select>
                            </div>

                            <div class="mb-4">
                                <label class="form-label fw-semibold text-secondary">No HP:</label>
                                <input type="text" name="no_hp" class="form-control rounded-3" value="{{ $anggotayangdiedit->no_hp }}">
                            </div>

                            <div class="d-flex flex-column flex-sm-row gap-2">
                                <button type="submit" class="btn text-white fw-bold px-4 py-2 rounded-3 w-100 w-sm-auto" style="background-color: #0d2c4c;">Update</button>
                                <a href="{{ route('formulir.index') }}" class="btn btn-outline-secondary fw-semibold px-4 py-2 rounded-3 w-100 w-sm-auto text-center">Kembali</a>
                            </div>
                        </form>
                    @else
                        <p class="text-danger fw-bold mb-0">Anda tidak memiliki akses untuk mengedit data ini.</p>
                    @endif
                @else
                    <form action="{{ route('formulir.index') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label fw-semibold text-secondary">Nama:</label>
                            <input type="text" name="nama" class="form-control rounded-3" placeholder="Masukkan nama..." required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold text-secondary">Kelas:</label>
                            <select name="kelas" class="form-select rounded-3">
                                <option value="kelas-x rpl 1">X RPL 1</option>
                                <option value="kelas-x rpl 2">X RPL 2</option>
                                <option value="kelas-xi rpl 1">XI RPL 1</option>
                                <option value="kelas-xi rpl 2">XI RPL 2</option>
                                <option value="kelas-x bd 1">X BD 1</option>
                                <option value="kelas-x bd 2">X BD 2</option>
                                <option value="kelas-xi bd 1">XI BD 1</option>
                                <option value="kelas-xi bd 2">XI BD 2</option>
                                <option value="kelas-x aphp 1">X APHP 1</option>
                                <option value="kelas-x aphp 2">X APHP 2</option>
                                <option value="kelas-xi aphp 1">XI APHP 1</option>
                                <option value="kelas-xi aphp 2">XI APHP 2</option>
                                <option value="kelas-x to 1">X TO 1</option>
                                <option value="kelas-x to 2">X TO 2</option>
                                <option value="kelas-xi to 1">XI TO 1</option>
                                <option value="kelas-xi to 2">XI TO 2</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold text-secondary">Jabatan:</label>
                            <select name="jabatan" class="form-select rounded-3">
                                <option value="ketua">Ketua</option>
                                <option value="wakil">Wakil</option>
                                <option value="sekretaris">Sekretaris</option>
                                <option value="bendahara">Bendahara</option>
                                <option value="koordinator departemen">Koordinator Departemen</option>
                                <option value="sekbid keamanan">Sekbid Keamanan</option>
                                <option value="sekbid keagamaan">Sekbid Keagamaan</option>
                                <option value="sekbid kesehatan">Sekbid Kesehatan</option>
                                <option value="sekbid pendidikan">Sekbid Pendidikan</option>
                                <option value="sekbid kewirausahaan">Sekbid Kewirausahaan</option>
                                <option value="sekbid multimedia">Sekbid Multimedia</option>
                            </select>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold text-secondary">No HP:</label>
                            <input type="text" name="no_hp" class="form-control rounded-3" placeholder="Masukkan nomor HP...">
                        </div>

                        <button type="submit" class="btn text-white fw-bold px-4 py-2 rounded-3 w-100 w-sm-auto" style="background-color: #0d2c4c;">Simpan</button>
                    </form>
                @endif
            </div>
        </div>

        <hr class="my-4 border-white opacity-25">

        @if(auth()->check() && auth()->user()->role == 'admin')
            <div class="row mb-4 g-3 align-items-end">
                <div class="col-12 col-md-5">
                    <h3 class="mb-2 fs-5 fw-bold text-white">Pencarian Data</h3>
                    <form action="{{ route('formulir.index') }}" method="GET" class="input-group">
                        <input type="text" name="search" class="form-control rounded-start-3" placeholder="Cari anggota..." value="{{ request('search') }}">
                        <button type="submit" class="btn text-white px-4 rounded-end-3" style="background-color: #0d2c4c;">Cari</button>
                    </form>
                </div>
                
                <div class="col-12 col-md-7">
                    <div class="d-flex flex-wrap justify-content-md-end gap-2">
                        <a href="{{ route('dashboard') }}" class="btn text-white rounded-3 px-3 shadow-sm" style="background-color: #0d2c4c;">
                            Dashboard
                        </a>
                        <a href="{{ url('pusat_informasi/create') }}" class="btn text-white rounded-3 px-3 shadow-sm" style="background-color: #0d2c4c;">
                            Create Info
                        </a>
                        <a href="{{ route('formulir.pdf') }}" target="_blank" class="btn btn-danger shadow-sm rounded-3 px-3">
                            Export PDF
                        </a>
                        <form action="{{ route('logout') }}" method="POST" class="d-inline m-0">
                            @csrf
                            <button type="submit" class="btn btn-outline-danger bg-white rounded-3 px-3 shadow-sm">
                                Logout
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="card shadow-sm border-0 rounded-3 overflow-hidden mb-5">
                <div class="p-3 border-bottom bg-white">
                    <h3 class="card-title mb-0 fs-5 fw-bold" style="color: #0d2c4c;">Data Anggota</h3>
                </div>
                <div class="table-responsive">
                    <table class="table table-striped align-middle mb-0">
                        <thead class="text-white" style="background-color: #0d2c4c;">
                            <tr>
                                <th width="5%" class="p-3">No</th>
                                <th class="p-3">Nama</th>
                                <th class="p-3">Kelas</th>
                                <th class="p-3">Jabatan</th>
                                <th class="p-3">No Hp</th>
                                <th width="15%" class="p-3 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($anggota as $item)
                                <tr>
                                    <td class="p-3 fw-bold text-muted">{{ $loop->iteration }}</td>
                                    <td class="p-3 fw-semibold text-dark">{{ $item->nama }}</td>
                                    <td class="p-3 text-uppercase">
                                        <span class="badge bg-light text-dark border px-2 py-1.5">
                                            {{ str_replace('kelas-', '', $item->kelas) }}
                                        </span>
                                    </td>
                                    <td class="p-3 text-capitalize">{{ $item->jabatan }}</td>
                                    <td class="p-3">{{ $item->no_hp ?? '-' }}</td>
                                    <td class="p-3">
                                        <div class="d-flex justify-content-center gap-2">
                                            <a href="{{ route('formulir.edit', $item->id) }}" class="btn btn-sm text-white fw-bold px-3 rounded-2" style="background-color: #0d2c4c;">Edit</a>
                                            <form action="{{ route('formulir.destroy', $item->id) }}" method="POST" class="d-inline m-0">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger fw-bold px-3 rounded-2" onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-4">Data tidak ditemukan</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>
        @endif
    </div>

    <script>
        setTimeout(function () {
            let alert = document.getElementById('success-alert');
            if (alert) {
                alert.style.transition = "opacity 0.5s ease";
                alert.style.opacity = "0";
                setTimeout(() => alert.remove(), 500);
            }
        }, 3000);
    </script>
</body>
</html>