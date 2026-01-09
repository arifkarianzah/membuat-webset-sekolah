<?php


namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;

class DataSiswaController extends Controller
{
    public function index()
    {
        // Ambil user selain admin (calon siswa)
        $siswa = User::where('role', 'siswa')->get();

        return view('admin.data-siswa', compact('siswa'));
    }
}


// use App\Http\Controllers\Controller;
// use Illuminate\Http\Request;

// class DataSiswaController extends Controller
// {
//     // 🔹 TAMPILKAN DATA SISWA
//     public function index()
// {
//     $siswa = collect(); // WAJIB ADA

//     return view('admin.data-siswa', [
//         'siswa' => $siswa
//     ]);
// }





//     // 🔹 FORM TAMBAH SISWA
//     public function create()
//     {
//         return view('admin.data-siswa.create');
//     }

//     // 🔹 SIMPAN DATA SISWA
//     public function store(Request $request)
//     {
//         $request->validate([
//             'nama' => 'required',
//             'nisn' => 'required',
//             'asal_sekolah' => 'required',
//             'jurusan' => 'required',
//         ]);

//         // nanti disimpan ke database
//         return redirect()->route('admin.data-siswa.index')
//             ->with('success', 'Data siswa berhasil disimpan');
//     }

//     // 🔹 FORM EDIT SISWA
//     public function edit($id)
//     {
//         return view('admin.data-siswa.index');

//     }

//     // 🔹 UPDATE DATA SISWA
//     public function update(Request $request, $id)
//     {
//         $request->validate([
//             'nama' => 'required',
//             'nisn' => 'required',
//             'asal_sekolah' => 'required',
//             'jurusan' => 'required',
//         ]);

//         return redirect()->route('admin.data-siswa.index')
//             ->with('success', 'Data siswa berhasil diupdate');
//     }

//     // 🔹 HAPUS DATA SISWA
//     public function destroy($id)
//     {
//         return redirect()->route('admin.data-siswa.index')
//             ->with('success', 'Data siswa berhasil dihapus');
//     }
// }
