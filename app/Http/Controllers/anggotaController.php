<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use App\Models\anggota;
use App\Exports\AnggotaExport;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

class anggotaController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->search;
        $query = Anggota::query();

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                    ->orWhere('kelas', 'like', "%{$search}%")
                    ->orWhere('jabatan', 'like', "%{$search}%")
                    ->orWhere('no_hp', 'like', "%{$search}%");
            });
        }

        $anggota = $query->get();
        $anggotayangdiedit = null;

        return view('formulir', compact('anggota', 'anggotayangdiedit'));
    }



    public function exportPdf()
    {
        Carbon::setLocale('id');

        $anggota = Anggota::all();
        $ketua = Anggota::where('jabatan', 'Ketua')->first();
        $wakil = Anggota::where('jabatan', 'Wakil')->first();
        $sekretaris = Anggota::where('jabatan', 'Sekretaris')->first();
        $tanggal = Carbon::now()->translatedFormat('d F Y');
        $waktu = Carbon::now()->translatedFormat('H:i') . ' WIB';
        $pdf = Pdf::loadView('pdf', compact(
            'anggota',
            'ketua',
            'wakil',
            'sekretaris',
            'tanggal',
            'waktu'
        ));


        return $pdf->stream('Laporan_Data_Anggota_OSIS.pdf');
    }

    public function store(Request $request): RedirectResponse
    {
        if (Anggota::where('user_id', auth()->id())->exists()) {
            return redirect()->back()->with('error', 'Anda sudah mengisi formulir');
        }

        $request->validate([
            'nama' => 'required',
            'kelas' => 'required',
            'jabatan' => 'required',
            'no_hp' => 'required',
        ]);

        Anggota::create([
            'nama' => $request->nama,
            'kelas' => $request->kelas,
            'jabatan' => $request->jabatan,
            'no_hp' => $request->no_hp,
            'user_id' => auth()->id(),
        ]);

        return redirect()->route('formulir.index')->with('success', 'Data anggota berhasil disimpan');
    }

    public function edit($id): View
    {
        if (auth()->user()->role != 'admin') {
            abort(403);
        }

        $anggota = Anggota::all();
        $anggotayangdiedit = Anggota::findOrFail($id);

        return view('formulir', compact('anggota', 'anggotayangdiedit'));
    }

    public function update(Request $request, $id): RedirectResponse
    {
        if (auth()->user()->role != 'admin') {
            abort(403);
        }

        $request->validate([
            'nama' => 'required',
            'kelas' => 'required',
            'jabatan' => 'required',
            'no_hp' => 'required',
        ]);

        $anggota = Anggota::findOrFail($id);
        $anggota->update([
            'nama' => $request->nama,
            'kelas' => $request->kelas,
            'jabatan' => $request->jabatan,
            'no_hp' => $request->no_hp,
        ]);

        return redirect()->route('formulir.index')->with('success', 'Data berhasil diubah');
    }

    public function destroy($id): RedirectResponse
    {
        if (auth()->user()->role != 'admin') {
            abort(403);
        }

        $anggota = Anggota::findOrFail($id);
        $anggota->delete();

        return redirect()->route('formulir.index')->with('success', 'Data berhasil dihapus');
    }
}