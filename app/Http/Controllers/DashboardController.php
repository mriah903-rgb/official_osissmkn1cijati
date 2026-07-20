<?php

namespace App\Http\Controllers;

use App\Models\anggota;
use App\Models\pengguna;

class DashboardController extends Controller
{
    public function index()
    {

        $totalAdmin = pengguna::where('role', 'admin')->count();
        $totalSiswa = pengguna::where('role', 'siswa')->count();


        $dataJabatan = anggota::selectRaw('jabatan, COUNT(*) as jumlah')
            ->groupBy('jabatan')
            ->get();

        $dataKelas = anggota::selectRaw('kelas, COUNT(*) as jumlah')
            ->groupBy('kelas')
            ->get();

        $datano_hp = anggota::selectRaw('no_hp, COUNT(*) as jumlah')
            ->groupBy('no_hp')
            ->get();


        return view('dashboard', compact(
            'totalAdmin',
            'totalSiswa',
            'dataJabatan',
            'dataKelas',
            'datano_hp'
        ));
    }
}