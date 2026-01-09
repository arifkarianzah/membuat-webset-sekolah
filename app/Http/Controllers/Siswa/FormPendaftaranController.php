<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Pendaftaran;
use Illuminate\Support\Facades\Auth;

class FormPendaftaranController extends Controller
{
    // TAMPILKAN FORM
    public function create()
    {
        return view('siswa.form-pendaftaran');
    }

    // SIMPAN FORM
    public function store(Request $request)
    {
        $request->validate([
            'asal_sekolah' => 'required',
            'tahun_lulus'  => 'required|digits:4',
            'jurusan_1'    => 'required',
            'nilai_rapor'  => 'required|numeric',
        ]);

        Pendaftaran::create([
            'user_id'      => Auth::id(),
            'asal_sekolah' => $request->asal_sekolah,
            'tahun_lulus'  => $request->tahun_lulus,
            'jurusan_1'    => $request->jurusan_1,
            'jurusan_2'    => $request->jurusan_2,
            'nilai_rapor'  => $request->nilai_rapor,
            'catatan'      => $request->catatan,
        ]);

        return redirect()
            ->route('dashboard')
            ->with('success', 'Form pendaftaran berhasil disimpan');
    }
}
