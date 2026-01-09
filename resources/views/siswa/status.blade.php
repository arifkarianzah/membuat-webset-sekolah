<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Status Pendaftaran | PSB SMK</title>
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

        /* Timeline Connector */
        .timeline-line {
            position: absolute;
            left: 1.25rem;
            top: 2rem;
            bottom: 2rem;
            width: 2px;
            background: #e2e8f0;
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

        <a href="{{ route('siswa.upload-berkas') }}" class="sidebar-link flex items-center gap-3 px-4 py-3 rounded-xl text-slate-400 hover:text-white transition-all">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/></svg>
            Upload Berkas
        </a>

        <a href="{{ route('siswa.status') }}" class="sidebar-link flex items-center gap-3 px-4 py-3 rounded-xl bg-emerald-600/10 text-emerald-400 font-semibold border border-emerald-600/20">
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
            <button class="w-full flex items-center justify-center gap-3 py-3 bg-rose-500/10 text-rose-500 hover:bg-rose-500 hover:text-white transition-all rounded-xl font-bold text-sm text-center">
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
            <h2 class="text-xl font-bold text-slate-800">Status Pendaftaran</h2>
            <p class="text-xs text-slate-400 font-medium italic leading-none mt-1">Pantau progres seleksi secara realtime</p>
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
                    <h3 class="text-2xl font-extrabold mb-1 flex items-center gap-2">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                        Update Status PSB
                    </h3>
                    <p class="text-emerald-50 text-sm opacity-90 leading-relaxed">
                        Terima kasih telah melengkapi data pendaftaran. Panitia akan segera memproses berkas Anda. Pastikan untuk mengecek halaman ini secara berkala.
                    </p>
                </div>
                <div class="bg-white/10 backdrop-blur-md px-6 py-4 rounded-2xl border border-white/20 text-center min-w-[200px]">
                    <p class="text-[10px] uppercase font-bold tracking-widest text-emerald-200 mb-1">Status Utama</p>
                    <span class="inline-block px-4 py-1 rounded-full bg-amber-400 text-amber-900 font-bold text-xs uppercase tracking-tighter shadow-lg animate-pulse">
                        Menunggu Verifikasi
                    </span>
                </div>
            </div>
            <div class="absolute -right-10 -bottom-10 w-48 h-48 bg-white/10 rounded-full blur-3xl"></div>
        </div>

        <!-- TIMELINE CONTAINER -->
        <div class="bg-white rounded-[2.5rem] shadow-sm border border-slate-200 p-10 max-w-4xl mx-auto relative overflow-hidden">
            
            <div class="flex items-center justify-between mb-10 pb-6 border-b border-slate-100">
                <h4 class="font-bold text-slate-800 text-lg">Alur Proses Pendaftaran</h4>
                <div class="text-[10px] font-bold text-slate-400 uppercase tracking-widest bg-slate-50 px-3 py-1 rounded-lg">Realtime Tracker</div>
            </div>

            <!-- TIMELINE LIST -->
            <div class="relative space-y-12">
                <div class="timeline-line"></div>

                <!-- STEP 1: COMPLETED -->
                <div class="relative flex items-start gap-6">
                    <div class="z-10 flex items-center justify-center w-10 h-10 rounded-full bg-emerald-500 text-white shadow-lg shadow-emerald-200 ring-4 ring-white">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                    </div>
                    <div>
                        <h5 class="font-bold text-slate-800">Pendaftaran Akun</h5>
                        <p class="text-sm text-slate-500 mt-1">Akun berhasil dibuat dan diaktivasi menggunakan sistem pusat PSB.</p>
                        <span class="inline-block mt-2 text-[10px] font-bold text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded uppercase">Selesai</span>
                    </div>
                </div>

                <!-- STEP 2: COMPLETED -->
                <div class="relative flex items-start gap-6">
                    <div class="z-10 flex items-center justify-center w-10 h-10 rounded-full bg-emerald-500 text-white shadow-lg shadow-emerald-200 ring-4 ring-white">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                    </div>
                    <div>
                        <h5 class="font-bold text-slate-800">Pengisian Formulir & Berkas</h5>
                        <p class="text-sm text-slate-500 mt-1">Data diri, data akademik, dan unggahan dokumen persyaratan telah diterima sistem.</p>
                        <span class="inline-block mt-2 text-[10px] font-bold text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded uppercase">Selesai</span>
                    </div>
                </div>

                <!-- STEP 3: CURRENT/IN PROGRESS -->
                <div class="relative flex items-start gap-6">
                    <div class="z-10 flex items-center justify-center w-10 h-10 rounded-full bg-amber-400 text-white shadow-lg shadow-amber-200 ring-4 ring-white animate-bounce">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <div>
                        <h5 class="font-bold text-slate-800">Verifikasi Berkas oleh Panitia</h5>
                        <p class="text-sm text-slate-500 mt-1">Panitia sedang melakukan pemeriksaan kesesuaian antara dokumen digital dengan identitas pendaftar.</p>
                        <div class="flex items-center gap-2 mt-2">
                            <span class="inline-block text-[10px] font-bold text-amber-600 bg-amber-50 px-2 py-0.5 rounded uppercase">Dalam Proses</span>
                            <span class="text-[10px] text-slate-400 italic">Estimasi: 1-3 hari kerja</span>
                        </div>
                    </div>
                </div>

                <!-- STEP 4: UPCOMING/LOCKED -->
                <div class="relative flex items-start gap-6 opacity-40">
                    <div class="z-10 flex items-center justify-center w-10 h-10 rounded-full bg-slate-200 text-slate-400 ring-4 ring-white">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                    </div>
                    <div>
                        <h5 class="font-bold text-slate-800">Pengumuman Hasil Seleksi</h5>
                        <p class="text-sm text-slate-500 mt-1">Status kelulusan Anda akan diumumkan melalui sistem secara serentak.</p>
                        <span class="inline-block mt-2 text-[10px] font-bold text-slate-400 bg-slate-100 px-2 py-0.5 rounded uppercase tracking-tighter">Belum Tersedia</span>
                    </div>
                </div>
            </div>

            <!-- HELP SECTION -->
            <div class="mt-16 p-6 rounded-3xl bg-slate-50 border border-slate-100 flex items-center justify-between">
                <div class="flex items-center gap-4 text-slate-500">
                    <svg class="w-8 h-8 opacity-40" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                    <p class="text-xs font-medium leading-relaxed">
                        Ada masalah dengan status pendaftaran Anda? <br>
                        <span class="font-bold text-slate-700">Hubungi Helpdesk: (021) 123-4567</span>
                    </p>
                </div>
                <button class="bg-white border border-slate-200 text-slate-700 text-[10px] font-bold px-4 py-2 rounded-xl shadow-sm hover:bg-slate-100 transition-all uppercase tracking-widest">
                    Panduan PSB
                </button>
            </div>

        </div>

    </section>
</main>

</body>
</html>