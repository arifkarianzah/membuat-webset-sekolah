<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\BerkasSiswa;
use Illuminate\Support\Facades\Auth;

class BerkasController extends Controller
{
    public function index()
    {
        return view('siswa.upload-berkas');
    }

    public function store(Request $request)
    {
        $request->validate([
            'ijazah' => 'nullable|file|mimes:pdf,jpg,png|max:2048',
            'rapor' => 'nullable|file|mimes:pdf,jpg,png|max:2048',
            'kk' => 'nullable|file|mimes:pdf,jpg,png|max:2048',
            'pas_foto' => 'nullable|file|mimes:jpg,png|max:2048',
        ]);

        $data = [
            'user_id' => Auth::id(),
        ];

        foreach (['ijazah', 'rapor', 'kk', 'pas_foto'] as $file) {
            if ($request->hasFile($file)) {
                $data[$file] = $request->file($file)->store('berkas', 'public');
            }
        }

        BerkasSiswa::updateOrCreate(
            ['user_id' => Auth::id()],
            $data
        );

        return redirect()->route('dashboard')
            ->with('success', 'Berkas berhasil diupload');
    }
}
