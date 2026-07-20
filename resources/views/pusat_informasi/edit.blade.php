<!DOCTYPE html>
<html>

<head>
    <title>Edit Informasi</title>
    <link rel="stylesheet" href="{{ asset('css/pusatinformasi.css') }}">
</head>

<body>

    <div class="container">
        <div class="card">
            <h1>Edit Informasi</h1>

            @if ($errors->any())
                <div style="color: red; margin-bottom: 20px; background-color: #fce8e6; padding: 10px; border-radius: 4px;">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <form action="{{ route('pusat_informasi.update', $pusat_informasi->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label>Judul</label>
                    <input type="text" name="judul" value="{{ old('judul', $pusat_informasi->judul) }}">
                </div>

                <div class="form-group">
                    <label>Isi Informasi</label>
                    <textarea name="isi_informasi">{{ old('isi_informasi', $pusat_informasi->isi_informasi) }}</textarea>
                </div>

                <div class="form-group">
                    <label>Tanggal</label>
                    <input type="date" name="tanggal" value="{{ old('tanggal', $pusat_informasi->tanggal) }}">
                </div>

                <div class="form-group">
                    <label>Kategori</label>
                    <input type="text" name="kategori" value="{{ old('kategori', $pusat_informasi->kategori) }}">
                </div>

                @if(auth()->check() && auth()->user()->role === 'admin')
                    <div class="form-group">
                        @if($pusat_informasi->foto)
                            <p>Foto Saat Ini:</p>
                            <img src="{{ asset('storage/' . $pusat_informasi->foto) }}" width="200" style="display:block; margin-bottom:10px;">
                        @else
                            <p style="color: gray; font-style: italic;">(Tidak ada foto saat ini)</p>
                        @endif
                        <label>Ganti Foto</label>
                        <input type="file" name="foto">
                    </div>

                    <div class="form-group">
                        @if($pusat_informasi->video)
                            <p>Video Saat Ini:</p>
                            <video width="300" controls style="display:block; margin-bottom:10px;">
                                <source src="{{ asset('storage/' . $pusat_informasi->video) }}">
                                
                            </video>
                        @else
                            <p style="color: gray; font-style: italic;">(Tidak ada video saat ini)</p>
                        @endif
                        
                        <label>Ganti Video</label>
                        <input type="file" name="video">
                    </div>

                @endif

                <button type="submit">Update</button>
                <a href="{{ route('pusat_informasi.index') }}" class="btn-kembali">Kembali</a>

            </form>

        </div>
    </div>

</body>

</html>