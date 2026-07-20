<!DOCTYPE html>
<html>

<head>
    <title>Detail Informasi - {{ $pusat_informasi->judul }}</title>
    <link rel="stylesheet" href="{{ asset('css/pusatinformasi.css') }}">
</head>

<body>

    <nav>
        <button onclick="location='{{ route('pusat_informasi.index') }}'">Kembali</button>
    </nav>

    <div style="max-width: 800px; margin: 20px auto; padding: 20px; border: 1px solid #ccc;">

    
        <h1>{{ $pusat_informasi->judul }}</h1>

        
        <p><b>Kategori:</b> {{ $pusat_informasi->kategori }}</p>
        <p><b>Tanggal Rilis:</b> {{ $pusat_informasi->tanggal }}</p>
        <hr>

    
        @if($pusat_informasi->foto)
            <div style="margin-bottom: 20px;">
                <h3>Foto Terkait:</h3>
                <img src="{{ asset('storage/' . $pusat_informasi->foto) }}" width="100%" max-width="600"
                    alt="{{ $pusat_informasi->judul }}">
            </div>
        @endif

        @if($pusat_informasi->video)
            <div style="margin-bottom: 20px;">
                <h3>Video Terkait:</h3>
                <video width="100%" max-width="600" controls>
                    <source src="{{ asset('storage/' . $pusat_informasi->video) }}" type="video/mp4">
                    Browser Anda tidak mendukung tag video.
                </video>
            </div>
        @endif

      
        <h3>Isi Informasi:</h3>
        <p style="line-height: 1.6; white-space: pre-line;">
            {{ $pusat_informasi->isi_informasi }}
        </p>

    </div>

</body>

</html>