<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\DataDiri;

class DataDiriController extends Controller
{
    public function index()
    {
        return view('siswa.data-diri');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'nisn' => 'required|unique:data_diris,nisn',
            'jk' => 'required',
            'tempat_lahir' => 'required',
            'tanggal_lahir' => 'required|date',
            'asal_sekolah' => 'required',
            'no_hp' => 'required',
            'alamat' => 'required',
        ]);

        DataDiri::create([
            'user_id' => auth()->id(),
            'nama' => $request->nama,
            'nisn' => $request->nisn,
            'jk' => $request->jk,
            'tempat_lahir' => $request->tempat_lahir,
            'tanggal_lahir' => $request->tanggal_lahir,
            'asal_sekolah' => $request->asal_sekolah,
            'no_hp' => $request->no_hp,
            'alamat' => $request->alamat,
        ]);

        return redirect()->route('dashboard')
            ->with('success', 'Data diri berhasil disimpan');
    }
}
