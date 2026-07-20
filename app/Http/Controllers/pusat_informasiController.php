<?php

namespace App\Http\Controllers;

use App\Models\Pusat_informasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;





class Pusat_informasiController extends Controller
{


    public function index(): View
    {





        $pusat_informasi = Pusat_informasi::latest()->paginate(10);
        return view('pusat_informasi.index', compact('pusat_informasi'));
    }

    public function create(): View
    {

        return view('pusat_informasi.create');
    }

    public function store(Request $request): RedirectResponse
    {



        $request->validate([
            'judul' => 'required|min:5',
            'isi_informasi' => 'required',
            'tanggal' => 'required|date',
            'foto' => 'nullable|image|mimes:jpeg,jpg,png|max:2048',
            'video' => 'nullable|mimes:mp4,mov,avi|max:20480',
            'kategori' => 'required',
        ]);

        $fotoPath = null;
        $videoPath = null;

        if ($request->hasFile('foto')) {
            $foto = $request->file('foto');
            $fotoPath = $foto->storeAs('pusat_informasi/foto', $foto->hashName(), 'public');
        }

        if ($request->hasFile('video')) {
            $video = $request->file('video');
            $videoPath = $video->storeAs('pusat_informasi/video', $video->hashName(), 'public');
        }

        Pusat_informasi::create([
            'judul' => $request->judul,
            'isi_informasi' => $request->isi_informasi,
            'tanggal' => $request->tanggal,
            'kategori' => $request->kategori,
            'foto' => $fotoPath,
            'video' => $videoPath,
        ]);

        return redirect()->route('pusat_informasi.index')
            ->with('success', 'Data berhasil disimpan');
    }

    public function show($id): View
    {
        $pusat_informasi = Pusat_informasi::findOrFail($id);
        return view('pusat_informasi.show', compact('pusat_informasi'));
    }

    public function edit($id): View
    {

        $pusat_informasi = Pusat_informasi::findOrFail($id);
        return view('pusat_informasi.edit', compact('pusat_informasi'));
    }

    public function update(Request $request, $id): RedirectResponse
    {

        $request->validate([
            'judul' => 'required|min:5',
            'isi_informasi' => 'required',
            'tanggal' => 'required|date',
            'foto' => 'nullable|image|mimes:jpeg,jpg,png|max:2048',
            'video' => 'nullable|mimes:mp4,mov,avi|max:20480',
            'kategori' => 'required',
        ]);

        $data = Pusat_informasi::findOrFail($id);

        $fotoPath = $data->foto;
        $videoPath = $data->video;

        if ($request->hasFile('foto')) {
            if ($data->foto) {
                Storage::disk('public')->delete($data->foto);
            }

            $foto = $request->file('foto');
            $fotoPath = $foto->storeAs('pusat_informasi/foto', $foto->hashName(), 'public');
        }

        if ($request->hasFile('video')) {
            if ($data->video) {
                Storage::disk('public')->delete($data->video);
            }

            $video = $request->file('video');
            $videoPath = $video->storeAs('pusat_informasi/video', $video->hashName(), 'public');
        }

        $data->update([
            'judul' => $request->judul,
            'isi_informasi' => $request->isi_informasi,
            'tanggal' => $request->tanggal,
            'kategori' => $request->kategori,
            'foto' => $fotoPath,
            'video' => $videoPath,
        ]);

        return redirect()->route('pusat_informasi.index')
            ->with('success', 'Data berhasil diperbarui');
    }

    public function destroy($id): RedirectResponse
    {



        $data = Pusat_informasi::findOrFail($id);

        if ($data->foto) {
            Storage::disk('public')->delete($data->foto);
        }

        if ($data->video) {
            Storage::disk('public')->delete($data->video);
        }

        $data->delete();

        return redirect()->route('pusat_informasi.index')
            ->with('success', 'Data berhasil dihapus');
    }

}