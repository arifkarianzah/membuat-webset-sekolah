<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BerkasSiswa;
use Illuminate\Http\Request;

class VerifikasiController extends Controller
{
    public function index()
    {
        $berkas = BerkasSiswa::with('user')->get();
        return view('admin.verifikasi', compact('berkas'));
    }

    public function update(Request $request, $id)
    {
        $berkas = BerkasSiswa::findOrFail($id);
        $berkas->status = $request->status;
        $berkas->save();

        return back()->with('success', 'Status berhasil diperbarui');
    }
}
