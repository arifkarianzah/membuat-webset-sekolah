<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Upload Berkas | PSB SMK</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        
        .fade-up {
            animation: fadeUp .6s cubic-bezier(0.4, 0, 0.2, 1) forwards;
        }
        
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .sidebar-link {
            transition: all 0.2s ease;
        }
        .sidebar-link:hover {
            background: rgba(255, 255, 255, 0.05);
            color: #10b981; 
        }

        .header-glass {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(10px);
        }

        .upload-card {
            transition: all 0.3s ease;
        }
        .upload-card:hover {
            border-color: #10b981;
            background-color: rgba(16, 185, 129, 0.02);
        }

        /* Styling custom file input scrollbar/button */
        input[type=file]::file-selector-button {
            margin-right: 1rem;
            border: none;
            background: #10b981;
            padding: 0.5rem 1rem;
            border-radius: 0.75rem;
            color: #fff;
            cursor: pointer;
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            transition: background .2s ease-in-out;
        }

        input[type=file]::file-selector-button:hover {
            background: #059669;
        }
    </style>
</head>

<body class="bg-[#f8fafc] text-slate-800 min-h-screen flex">

<!-- SIDEBAR -->
<aside class="w-72 bg-[#0f172a] text-slate-100 flex flex-col hidden md:flex sticky top-0 h-screen shadow-2xl">
    <div class="px-8 py-8 flex items-center gap-3">
        <div class="w-10 h-10 bg-emerald-500 rounded-xl flex items-center justify-center text-white shadow-lg shadow-emerald-500/30 font-bold text-xl">
            🎓
        </div>
        <div>
            <h1 class="text-lg font-bold tracking-tight text-white uppercase">PSB SMK</h1>
            <p class="text-[10px] text-emerald-500 font-bold uppercase tracking-widest leading-none mt-1">Panel Siswa</p>
        </div>
    </div>

    <nav class="flex-1 px-4 py-4 space-y-1">
        <p class="px-4 text-[11px] font-bold text-slate-500 uppercase tracking-widest mb-4">Navigasi Utama</p>
        
        <a href="{{ route('dashboard') }}" class="sidebar-link flex items-center gap-3 px-4 py-3 rounded-xl text-slate-400 hover:text-white transition-all">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
            Dashboard
        </a>

        <a href="{{ route('siswa.data-diri') }}" class="sidebar-link flex items-center gap-3 px-4 py-3 rounded-xl text-slate-400 hover:text-white transition-all">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
            Data Diri
        </a>

        <a href="{{ route('siswa.form-pendaftaran') }}" class="sidebar-link flex items-center gap-3 px-4 py-3 rounded-xl text-slate-400 hover:text-white transition-all">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
            Form Pendaftaran
        </a>

        <a href="{{ route('siswa.upload-berkas') }}" class="sidebar-link flex items-center gap-3 px-4 py-3 rounded-xl bg-emerald-600/10 text-emerald-400 font-semibold border border-emerald-600/20">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/></svg>
            Upload Berkas
        </a>

        <a href="{{ route('siswa.status') }}" class="sidebar-link flex items-center gap-3 px-4 py-3 rounded-xl text-slate-400 hover:text-white transition-all">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
            Status Pendaftaran
        </a>

        <a href="{{ route('siswa.pengumuman') }}" class="sidebar-link flex items-center gap-3 px-4 py-3 rounded-xl text-slate-400 hover:text-white transition-all">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
            Pengumuman
        </a>
    </nav>

    <div class="p-6 border-t border-white/5">
        <form method="POST" action="/logout">
            @csrf
            <button class="w-full flex items-center justify-center gap-3 py-3 bg-rose-500/10 text-rose-500 hover:bg-rose-500 hover:text-white transition-all rounded-xl font-bold text-sm">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                Keluar Panel
            </button>
        </form>
    </div>
</aside>

<!-- MAIN CONTENT -->
<main class="flex-1 flex flex-col h-screen overflow-y-auto">

    <!-- TOP BAR -->
    <header class="header-glass sticky top-0 z-40 px-10 py-5 border-b border-slate-200 shadow-sm flex justify-between items-center">
        <div>
            <h2 class="text-xl font-bold text-slate-800">Dokumen Persyaratan</h2>
            <p class="text-xs text-slate-400 font-medium italic leading-none mt-1">Unggah berkas digital untuk verifikasi data</p>
        </div>
        <div class="flex items-center gap-6">
            <span class="text-sm font-semibold text-emerald-600 bg-emerald-50 px-4 py-1.5 rounded-full border border-emerald-100 hidden sm:block">
                {{ now()->translatedFormat('l, d F Y') }}
            </span>
            <div class="w-10 h-10 rounded-full border-2 border-white shadow-md bg-slate-300 overflow-hidden">
                <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}&background=10b981&color=fff" alt="User Avatar">
            </div>
        </div>
    </header>

    <!-- CONTENT AREA -->
    <section class="p-10 fade-up">

        <!-- INFO CARD -->
        <div class="relative overflow-hidden bg-gradient-to-r from-emerald-500 to-teal-700 text-white rounded-[2rem] p-8 mb-10 shadow-xl shadow-emerald-700/20">
            <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
                <div class="max-w-xl">
                    <h3 class="text-2xl font-extrabold mb-1">📂 Upload Berkas Pendaftaran</h3>
                    <p class="text-emerald-50 text-sm opacity-90 leading-relaxed">
                        Mohon pastikan dokumen yang diunggah terbaca dengan jelas (tidak buram). Format file yang diizinkan adalah **PDF** atau **JPG/PNG** dengan ukuran maksimal 2MB per file.
                    </p>
                </div>
                <div class="hidden lg:block opacity-20">
                    <svg class="w-32 h-32 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M14 2H6c-1.1 0-1.99.9-1.99 2L4 20c0 1.1.89 2 1.99 2H18c1.1 0 2-.9 2-2V8l-6-6zm2 16H8v-2h8v2zm0-4H8v-2h8v2zm-3-5V3.5L18.5 9H13z"/></svg>
                </div>
            </div>
            <div class="absolute -right-10 -bottom-10 w-48 h-48 bg-white/10 rounded-full blur-3xl"></div>
        </div>

        <!-- FORM CONTAINER -->
        <div class="max-w-5xl mx-auto">
            <form method="POST" action="#" enctype="multipart/form-data">
                @csrf

                <div class="grid md:grid-cols-2 gap-8">

                    <!-- IJAZAH -->
                    <div class="upload-card bg-white p-8 rounded-[2rem] border border-slate-200 shadow-sm group">
                        <div class="flex items-center gap-4 mb-6">
                            <div class="w-12 h-12 bg-indigo-50 text-indigo-600 rounded-2xl flex items-center justify-center shadow-inner">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/></svg>
                            </div>
                            <label class="text-sm font-bold text-slate-700 uppercase tracking-wide">Ijazah / SKL Asli</label>
                        </div>
                        <input type="file" name="ijazah" class="w-full text-xs text-slate-500 file:font-bold">
                        <p class="mt-3 text-[10px] text-slate-400 font-medium">* Unggah hasil scan ijazah atau surat keterangan lulus.</p>
                    </div>

                    <!-- RAPOR -->
                    <div class="upload-card bg-white p-8 rounded-[2rem] border border-slate-200 shadow-sm group">
                        <div class="flex items-center gap-4 mb-6">
                            <div class="w-12 h-12 bg-emerald-50 text-emerald-600 rounded-2xl flex items-center justify-center shadow-inner">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                            </div>
                            <label class="text-sm font-bold text-slate-700 uppercase tracking-wide">Rapor Semester 1-5</label>
                        </div>
                        <input type="file" name="rapor" class="w-full text-xs text-slate-500 file:font-bold">
                        <p class="mt-3 text-[10px] text-slate-400 font-medium">* Gabungkan seluruh halaman rapor menjadi satu file PDF.</p>
                    </div>

                    <!-- KK -->
                    <div class="upload-card bg-white p-8 rounded-[2rem] border border-slate-200 shadow-sm group">
                        <div class="flex items-center gap-4 mb-6">
                            <div class="w-12 h-12 bg-amber-50 text-amber-600 rounded-2xl flex items-center justify-center shadow-inner">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                            </div>
                            <label class="text-sm font-bold text-slate-700 uppercase tracking-wide">Kartu Keluarga (KK)</label>
                        </div>
                        <input type="file" name="kk" class="w-full text-xs text-slate-500 file:font-bold">
                        <p class="mt-3 text-[10px] text-slate-400 font-medium">* Scan KK terbaru yang mencantumkan nama pendaftar.</p>
                    </div>

                    <!-- PAS FOTO -->
                    <div class="upload-card bg-white p-8 rounded-[2rem] border border-slate-200 shadow-sm group">
                        <div class="flex items-center gap-4 mb-6">
                            <div class="w-12 h-12 bg-rose-50 text-rose-600 rounded-2xl flex items-center justify-center shadow-inner">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            </div>
                            <label class="text-sm font-bold text-slate-700 uppercase tracking-wide">Pas Foto 3x4</label>
                        </div>
                        <input type="file" name="foto" class="w-full text-xs text-slate-500 file:font-bold">
                        <p class="mt-3 text-[10px] text-slate-400 font-medium">* Foto formal background merah/biru, format JPG/PNG.</p>
                    </div>

                </div>

                <!-- ACTION BUTTONS -->
                <div class="flex flex-col sm:flex-row justify-end gap-4 mt-12 pt-8 border-t border-slate-100">
                    <a href="{{ route('dashboard') }}"
                       class="px-8 py-4 rounded-2xl bg-slate-100 text-slate-600 font-bold text-sm hover:bg-slate-200 transition-all text-center">
                        Kembali ke Dashboard
                    </a>

                    <button type="submit"
                        class="px-10 py-4 rounded-2xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-sm shadow-xl shadow-emerald-600/20 transition-all active:scale-95 text-center leading-none">
                        Simpan & Upload Berkas
                    </button>
                </div>

            </form>
        </div>

    </section>
</main>

</body>
</html>