<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin | PSB SMK</title>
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

        /* Desain Sidebar */
        .sidebar-link {
            transition: all 0.2s ease;
        }
        .sidebar-link:hover {
            background: rgba(255, 255, 255, 0.05);
            color: #818cf8;
        }

        /* Glassmorphism Topbar */
        .header-glass {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(10px);
        }
    </style>
</head>

<body class="bg-[#f8fafc] text-slate-800 min-h-screen flex">

<!-- SIDEBAR -->
<aside class="w-72 bg-[#0f172a] text-slate-100 flex flex-col hidden md:flex sticky top-0 h-screen shadow-2xl">
    <div class="px-8 py-8 flex items-center gap-3">
        <div class="w-10 h-10 bg-indigo-600 rounded-xl flex items-center justify-center text-white shadow-lg shadow-indigo-500/30 font-bold text-xl">
            🎓
        </div>
        <div>
            <h1 class="text-lg font-bold tracking-tight">PSB SMK</h1>
            <p class="text-[10px] text-slate-500 uppercase font-bold tracking-widest leading-none mt-1">Administrator</p>
        </div>
    </div>

    <nav class="flex-1 px-4 py-4 space-y-1">
        <p class="px-4 text-[11px] font-bold text-slate-500 uppercase tracking-widest mb-4">Navigasi Utama</p>
        
        <a href="/admin/dashboard"
           class="sidebar-link flex items-center gap-3 px-4 py-3 rounded-xl bg-indigo-600/10 text-indigo-400 font-semibold border border-indigo-600/20">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/></svg>
            Dashboard
        </a>

        <a href="/admin/verifikasi"
           class="sidebar-link flex items-center gap-3 px-4 py-3 rounded-xl text-slate-400 hover:text-white">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            Verifikasi Berkas
        </a>

        <a href="/admin/data-siswa"
           class="sidebar-link flex items-center gap-3 px-4 py-3 rounded-xl text-slate-400 hover:text-white">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
            Data Siswa
        </a>

        <a href="/admin/laporan"
           class="sidebar-link flex items-center gap-3 px-4 py-3 rounded-xl text-slate-400 hover:text-white">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
            Laporan PSB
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

<!-- CONTENT -->
<div class="flex-1 flex flex-col h-screen overflow-y-auto">

    <!-- TOPBAR -->
    <header class="header-glass sticky top-0 z-40 px-8 py-5 flex justify-between items-center border-b border-slate-200 shadow-sm">
        <h2 class="text-xl font-bold text-slate-800">Ringkasan Sistem</h2>
        <div class="flex items-center gap-6">
            <span class="text-sm font-semibold text-indigo-600 bg-indigo-50 px-4 py-1.5 rounded-full border border-indigo-100 hidden sm:block">
                {{ now()->format('l, d M Y') }}
            </span>
            <div class="w-10 h-10 rounded-full border-2 border-white shadow-md bg-slate-300 overflow-hidden">
                <img src="https://ui-avatars.com/api/?name=Admin+PSB&background=6366f1&color=fff" alt="User Avatar">
            </div>
        </div>
    </header>

    <!-- MAIN -->
    <main class="flex-1 px-8 py-8 fade-up">

        <!-- WELCOME BANNER -->
        <div class="relative overflow-hidden bg-gradient-to-br from-teal-600 to-emerald-700 text-white rounded-[2rem] p-8 mb-10 shadow-xl shadow-emerald-700/20">
            <div class="relative z-10">
                <span class="inline-block px-3 py-1 bg-white/20 rounded-full text-[10px] font-bold uppercase tracking-widest mb-4 border border-white/10">Sistem PSB v2.0</span>
                <h3 class="text-3xl font-extrabold mb-2 leading-tight">Selamat Datang Kembali 👋</h3>
                <p class="text-teal-50 text-sm max-w-xl opacity-90 leading-relaxed">
                    Anda masuk sebagai <b>Admin PSB</b>. Gunakan dashboard ini untuk memantau data pendaftar terbaru dan mempercepat proses verifikasi siswa.
                </p>
            </div>
            <!-- Dekoratif Bulat -->
            <div class="absolute -right-20 -top-20 w-80 h-80 bg-white/10 rounded-full blur-3xl"></div>
            <div class="absolute -left-10 -bottom-10 w-40 h-40 bg-teal-400/20 rounded-full blur-2xl"></div>
        </div>

        <!-- STAT CARDS -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-12">

            <!-- Card 1 -->
            <div class="bg-white rounded-3xl p-6 border border-slate-100 shadow-sm hover:shadow-xl transition-all group">
                <div class="flex items-center justify-between mb-4">
                    <div class="p-3 bg-blue-50 text-blue-600 rounded-2xl group-hover:bg-blue-600 group-hover:text-white transition-all">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                    </div>
                    <span class="text-[10px] font-bold text-green-500 bg-green-50 px-2 py-1 rounded-lg">Realtime</span>
                </div>
                <p class="text-xs font-bold text-slate-400 uppercase tracking-widest">Total Pendaftar</p>
                <h4 class="text-3xl font-black text-slate-800 mt-2">{{ $totalPendaftar ?? '-' }}</h4>
            </div>

            <!-- Card 2 -->
            <div class="bg-white rounded-3xl p-6 border border-slate-100 shadow-sm hover:shadow-xl transition-all group">
                <div class="flex items-center justify-between mb-4">
                    <div class="p-3 bg-amber-50 text-amber-600 rounded-2xl group-hover:bg-amber-600 group-hover:text-white transition-all">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    </div>
                </div>
                <p class="text-xs font-bold text-slate-400 uppercase tracking-widest">Berkas Masuk</p>
                <h4 class="text-3xl font-black text-slate-800 mt-2">-</h4>
            </div>

            <!-- Card 3 -->
            <div class="bg-white rounded-3xl p-6 border border-slate-100 shadow-sm hover:shadow-xl transition-all group">
                <div class="flex items-center justify-between mb-4">
                    <div class="p-3 bg-rose-50 text-rose-600 rounded-2xl group-hover:bg-rose-600 group-hover:text-white transition-all">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <span class="text-[10px] font-bold text-rose-500 bg-rose-50 px-2 py-1 rounded-lg">Penting</span>
                </div>
                <p class="text-xs font-bold text-slate-400 uppercase tracking-widest">Verifikasi</p>
                <h4 class="text-3xl font-black text-slate-800 mt-2">-</h4>
            </div>

            <!-- Card 4 -->
            <div class="bg-white rounded-3xl p-6 border border-slate-100 shadow-sm hover:shadow-xl transition-all group">
                <div class="flex items-center justify-between mb-4">
                    <div class="p-3 bg-emerald-50 text-emerald-600 rounded-2xl group-hover:bg-emerald-600 group-hover:text-white transition-all">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    </div>
                </div>
                <p class="text-xs font-bold text-slate-400 uppercase tracking-widest">Diterima</p>
                <h4 class="text-3xl font-black text-slate-800 mt-2">-</h4>
            </div>

        </div>

        <!-- QUICK MENU / ADDITIONAL CONTENT -->
        <div class="grid lg:grid-cols-3 gap-8">
            <div class="lg:col-span-2 bg-white rounded-3xl p-8 border border-slate-100 shadow-sm min-h-[300px]">
                <div class="flex justify-between items-center mb-6">
                    <h5 class="font-bold text-slate-800 flex items-center gap-2">
                        <span class="w-2 h-6 bg-indigo-600 rounded-full"></span>
                        Aktivitas Pendaftar Terbaru
                    </h5>
                    <button class="text-xs font-bold text-indigo-600 hover:underline">Lihat Semua Siswa</button>
                </div>
                <div class="flex flex-col items-center justify-center h-48 border-2 border-dashed border-slate-100 rounded-3xl">
                    <p class="text-slate-400 text-sm font-medium">Data pendaftar akan tampil secara berkala di sini...</p>
                </div>
            </div>

            <div class="bg-indigo-900 rounded-[2.5rem] p-8 text-white shadow-xl shadow-indigo-900/30 realative overflow-hidden flex flex-col justify-center">
                <h5 class="font-bold text-xl mb-3 relative z-10">Butuh Bantuan?</h5>
                <p class="text-indigo-200 text-xs mb-6 leading-relaxed relative z-10">
                    Jika terdapat kendala pada database atau verifikasi sistem, hubungi tim IT sekolah melalui tombol di bawah.
                </p>
                <button class="w-full py-4 bg-white/10 hover:bg-white/20 transition-all border border-white/20 rounded-2xl text-xs font-bold relative z-10">
                    Buka Tiket Support
                </button>
                <!-- SVG Dekorasi -->
                <svg class="absolute -right-10 -bottom-10 w-48 h-48 opacity-10" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 17h-2v-2h2v2zm2.07-7.75l-.9.92C13.45 12.9 13 13.5 13 15h-2v-.5c0-1.1.45-2.1 1.17-2.83l1.24-1.26c.37-.36.59-.86.59-1.41 0-1.1-.9-2-2-2s-2 .9-2 2H8c0-2.21 1.79-4 4-4s4 1.79 4 4c0 .88-.36 1.68-.93 2.25z"/></svg>
            </div>
        </div>

    </main>
</div>

</body>
</html>