<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Diri Siswa | PSB SMK</title>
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

        .form-input {
            transition: all 0.3s ease;
            border: 1px solid #e2e8f0;
        }
        .form-input:focus {
            border-color: #10b981;
            box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.1);
            outline: none;
        }
        
        .custom-select {
            appearance: none;
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%236b7280' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='M6 8l4 4 4-4'/%3e%3c/svg%3e");
            background-repeat: no-repeat;
            background-position: right 0.75rem center;
            background-size: 1.2em 1.2em;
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

        <a href="{{ route('siswa.data-diri') }}" class="sidebar-link flex items-center gap-3 px-4 py-3 rounded-xl bg-emerald-600/10 text-emerald-400 font-semibold border border-emerald-600/20">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
            Data Diri
        </a>

        <a href="{{ route('siswa.form-pendaftaran') }}" class="sidebar-link flex items-center gap-3 px-4 py-3 rounded-xl text-slate-400 hover:text-white transition-all">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
            Form Pendaftaran
        </a>

        <a href="{{ route('siswa.upload-berkas') }}" class="sidebar-link flex items-center gap-3 px-4 py-3 rounded-xl text-slate-400 hover:text-white transition-all">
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
                Sign Out
            </button>
        </form>
    </div>
</aside>

<!-- MAIN CONTENT -->
<main class="flex-1 flex flex-col h-screen overflow-y-auto">

    <!-- TOP BAR -->
    <header class="header-glass sticky top-0 z-40 px-10 py-5 border-b border-slate-200 shadow-sm flex justify-between items-center">
        <div>
            <h2 class="text-xl font-bold text-slate-800">Identitas Diri</h2>
            <p class="text-xs text-slate-400 font-medium italic leading-none mt-1">Lengkapi data profil pendaftaran Anda</p>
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
                    <h3 class="text-2xl font-extrabold mb-1">🧾 Form Data Diri</h3>
                    <p class="text-emerald-50 text-sm opacity-90 leading-relaxed">
                        Pastikan data yang Anda masukkan sesuai dengan dokumen resmi seperti Ijazah SMP dan Kartu Keluarga (KK) untuk mempermudah proses verifikasi.
                    </p>
                </div>
                <div class="hidden lg:block opacity-20">
                    <svg class="w-32 h-32 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/></svg>
                </div>
            </div>
            <div class="absolute -right-10 -bottom-10 w-48 h-48 bg-white/10 rounded-full blur-3xl"></div>
        </div>

        <!-- FORM CONTAINER -->
        <div class="bg-white rounded-[2.5rem] shadow-sm border border-slate-200 p-10 max-w-5xl mx-auto">
            <form method="POST" action="#">
                @csrf

                <div class="grid md:grid-cols-2 gap-x-8 gap-y-6">

                    <!-- NAMA -->
                    <div class="space-y-2">
                        <label class="text-xs font-bold text-slate-500 uppercase tracking-widest flex items-center gap-2">
                            <svg class="w-4 h-4 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                            Nama Lengkap
                        </label>
                        <input type="text" name="nama"
                               class="form-input w-full rounded-2xl bg-slate-50 px-5 py-4 text-sm font-semibold text-slate-700 placeholder:text-slate-300 placeholder:font-normal"
                               placeholder="Masukkan nama sesuai ijazah">
                    </div>

                    <!-- NISN -->
                    <div class="space-y-2">
                        <label class="text-xs font-bold text-slate-500 uppercase tracking-widest flex items-center gap-2">
                            <svg class="w-4 h-4 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                            NISN (Nomor Induk Siswa Nasional)
                        </label>
                        <input type="text" name="nisn"
                               class="form-input w-full rounded-2xl bg-slate-50 px-5 py-4 text-sm font-semibold text-slate-700 placeholder:text-slate-300 placeholder:font-normal"
                               placeholder="Contoh: 0051234567">
                    </div>

                    <!-- JENIS KELAMIN -->
                    <div class="space-y-2">
                        <label class="text-xs font-bold text-slate-500 uppercase tracking-widest flex items-center gap-2">
                            <svg class="w-4 h-4 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.206"/></svg>
                            Jenis Kelamin
                        </label>
                        <select name="jk"
                                class="form-input custom-select w-full rounded-2xl bg-slate-50 px-5 py-4 text-sm font-semibold text-slate-600">
                            <option value="">-- Pilih Jenis Kelamin --</option>
                            <option>Laki-laki</option>
                            <option>Perempuan</option>
                        </select>
                    </div>

                    <!-- NO HP -->
                    <div class="space-y-2">
                        <label class="text-xs font-bold text-slate-500 uppercase tracking-widest flex items-center gap-2">
                            <svg class="w-4 h-4 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                            Nomor WhatsApp Aktif
                        </label>
                        <input type="text" name="no_hp"
                               class="form-input w-full rounded-2xl bg-slate-50 px-5 py-4 text-sm font-semibold text-slate-700 placeholder:text-slate-300 placeholder:font-normal"
                               placeholder="Contoh: 081234567890">
                    </div>

                    <!-- TEMPAT LAHIR -->
                    <div class="space-y-2">
                        <label class="text-xs font-bold text-slate-500 uppercase tracking-widest flex items-center gap-2">
                            <svg class="w-4 h-4 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            Tempat Lahir
                        </label>
                        <input type="text" name="tempat_lahir"
                               class="form-input w-full rounded-2xl bg-slate-50 px-5 py-4 text-sm font-semibold text-slate-700"
                               placeholder="Kota kelahiran">
                    </div>

                    <!-- TANGGAL LAHIR -->
                    <div class="space-y-2">
                        <label class="text-xs font-bold text-slate-500 uppercase tracking-widest flex items-center gap-2">
                            <svg class="w-4 h-4 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            Tanggal Lahir
                        </label>
                        <input type="date" name="tanggal_lahir"
                               class="form-input w-full rounded-2xl bg-slate-50 px-5 py-4 text-sm font-semibold text-slate-600">
                    </div>

                </div>

                <!-- ALAMAT -->
                <div class="mt-8 space-y-2">
                    <label class="text-xs font-bold text-slate-500 uppercase tracking-widest flex items-center gap-2">
                        <svg class="w-4 h-4 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                        Alamat Tinggal Sesuai KK
                    </label>
                    <textarea name="alamat" rows="4"
                              class="form-input w-full rounded-[1.5rem] bg-slate-50 px-5 py-4 text-sm font-semibold text-slate-700 placeholder:text-slate-300 placeholder:font-normal"
                              placeholder="Jl. Nama Jalan, No. Rumah, RT/RW, Kelurahan, Kecamatan, Kota/Kabupaten"></textarea>
                </div>

                <!-- ACTION BUTTONS -->
                <div class="flex flex-col sm:flex-row justify-end gap-4 mt-12 pt-8 border-t border-slate-100">
                    <a href="{{ route('dashboard') }}"
                       class="px-8 py-4 rounded-2xl bg-slate-100 text-slate-600 font-bold text-sm hover:bg-slate-200 transition-all text-center">
                        Batal
                    </a>

                    <button type="submit"
                        class="px-10 py-4 rounded-2xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-sm shadow-xl shadow-emerald-600/20 transition-all active:scale-95 text-center">
                        Simpan Identitas
                    </button>
                </div>

            </form>
        </div>

    </section>
</main>

</body>
</html>