<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Laporan Data Anggota OSIS</title>
    <link rel="stylesheet" href="{{ public_path('css/pdf.css') }}">
    <style>
        
        body {
            font-family: sans-serif;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        .data th, .data td {
            border: 1px solid #000;
            padding: 8px;
        }
    </style>
</head>

<body>

<table class="header">
    <tr>
        <td width="15%" align="center">
            <img src="{{ public_path('images/formal.png') }}" class="logo">
        </td>

        <td class="judul">
            <h2>ORGANISASI SISWA INTRA SEKOLAH (OSIS)</h2>
            <h3>SMK NEGERI 1 CIJATI</h3>
            <p>Jl. Raya Cijati, Kabupaten Cianjur</p>
            <p>Telp. (0263) 2361091</p>
        </td>
    </tr>
</table>

<div class="judul-laporan">
    <h3>DATA ANGGOTA OSIS</h3>
</div>

<table class="data">
    <thead>
        <tr>
            <th width="5%">No</th>
            <th>Nama</th>
            <th>Kelas</th>
            <th>Jabatan</th>
            <th>No HP</th>
        </tr>
    </thead>

    <tbody>
        @foreach ($anggota as $item)
        <tr>
            <td align="center">{{ $loop->iteration }}</td>
            <td>{{ $item->nama }}</td>
            <td style="text-transform: uppercase;">{{ str_replace('kelas-', '', $item->kelas) }}</td>
            <td style="text-transform: capitalize;">{{ $item->jabatan }}</td>
            <td>{{ $item->no_hp ?? '-' }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

<br><br>

<table class="ttd">
    <tr>
        <td width="30%"></td>
        <td width="35%"></td>
        <td width="35%" align="center">
            Cianjur, {{ $tanggal }}<br>
        </td>
    </tr>
    <tr>
        <td></td>
        <td></td>
        <td align="center">
            Mengetahui,<br>
            Pembina OSIS
            <br><br><br><br>
            <span class="nama" style="text-decoration: underline; font-weight: bold;">
                Andri Muhoir, S.T.
            </span>
        </td>
    </tr>
</table>

</body>
</html>