<?php

namespace App\Http\Controllers;

use App\Models\pengguna;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class registrasiController extends Controller
{
  public function index(): View
  {
    return view('registrasi');
  }

  public function store(Request $request): RedirectResponse
  {
    $request->validate([
      'username' => 'required',
      'password' => 'required|min:6',
      'email' => 'required|email',
      'role' => 'required',
      'status_aktif' => 'required',
    ]);


    $user = Pengguna::create([
      'username' => $request->username,
      'password' => bcrypt($request->password),
      'email' => $request->email,
      'role' => $request->role,
      'status_aktif' => $request->status_aktif,
    ]);



    return redirect()->route('login')
      ->with('success', 'Registrasi berhasil, silakan login');
  }
}