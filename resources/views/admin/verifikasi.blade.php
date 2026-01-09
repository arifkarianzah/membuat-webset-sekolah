<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Verifikasi Berkas | Admin PSB</title>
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
            color: #818cf8;
        }

        .header-glass {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(10px);
        }

        /* Custom Select Styling */
        .custom-select {
            appearance: none;
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%236b7280' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='M6 8l4 4 4-4'/%3e%3c/svg%3e");
            background-repeat: no-repeat;
            background-position: right 0.5rem center;
            background-size: 1.5em 1.5em;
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
            <h1 class="text-lg font-bold tracking-tight text-white">PSB SMK</h1>
            <p class="text-[10px] text-slate-500 uppercase font-bold tracking-widest leading-none mt-1">Administrator</p>
        </div>
    </div>

    <nav class="flex-1 px-4 py-4 space-y-1">
        <p class="px-4 text-[11px] font-bold text-slate-500 uppercase tracking-widest mb-4 text-white/50">Navigasi Utama</p>
        
        <a href="/admin/dashboard" class="sidebar-link flex items-center gap-3 px-4 py-3 rounded-xl text-slate-400 hover:text-white transition-all">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/></svg>
            <span class="font-medium">Dashboard</span>
        </a>

        <a href="/admin/verifikasi" class="sidebar-link flex items-center gap-3 px-4 py-3 rounded-xl bg-emerald-600/10 text-emerald-400 font-semibold border border-emerald-600/20">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <span class="font-medium">Verifikasi Berkas</span>
        </a>

        <a href="/admin/data-siswa" class="sidebar-link flex items-center gap-3 px-4 py-3 rounded-xl text-slate-400 hover:text-white transition-all">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
            <span class="font-medium">Data Siswa</span>
        </a>

        <a href="/admin/laporan" class="sidebar-link flex items-center gap-3 px-4 py-3 rounded-xl text-slate-400 hover:text-white transition-all">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
            <span class="font-medium">Laporan PSB</span>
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
            <h2 class="text-xl font-bold text-slate-800">Verifikasi Berkas</h2>
            <p class="text-xs text-slate-400 font-medium italic leading-none mt-1">Validasi kelengkapan data pendaftaran siswa</p>
        </div>
        <div class="flex items-center gap-6">
            <span class="text-sm font-semibold text-emerald-600 bg-emerald-50 px-4 py-1.5 rounded-full border border-emerald-100 hidden sm:block">
                {{ now()->translatedFormat('l, d F Y') }}
            </span>
            <div class="w-10 h-10 rounded-full border-2 border-white shadow-md bg-slate-300 overflow-hidden">
                <img src="https://ui-avatars.com/api/?name=Admin+PSB&background=10b981&color=fff" alt="User Avatar">
            </div>
        </div>
    </header>

    <!-- CONTENT AREA -->
    <section class="p-10 fade-up">

        <!-- INFO BANNER -->
        <div class="relative overflow-hidden bg-gradient-to-r from-emerald-500 to-teal-600 text-white rounded-[2rem] p-8 mb-10 shadow-xl shadow-emerald-600/20">
            <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
                <div>
                    <h3 class="text-2xl font-extrabold mb-1">📂 Manajemen Verifikasi</h3>
                    <p class="text-emerald-50 text-sm max-w-xl opacity-90 leading-relaxed">
                        Silakan periksa detail berkas fisik dan digital yang diunggah oleh siswa. Pastikan NISN dan nama sesuai dengan dokumen resmi sebelum diterima.
                    </p>
                </div>
                <div class="bg-white/10 backdrop-blur-md px-6 py-4 rounded-2xl border border-white/20">
                    <p class="text-[10px] uppercase font-bold tracking-widest text-emerald-200">Total Berkas</p>
                    <p class="text-2xl font-black">{{ count($berkas) }} Siswa</p>
                </div>
            </div>
            <div class="absolute -right-10 -bottom-10 w-48 h-48 bg-white/10 rounded-full blur-3xl"></div>
        </div>

        <!-- TABLE CONTAINER -->
        <div class="bg-white rounded-3xl shadow-sm border border-slate-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full border-collapse">
                    <thead>
                        <tr class="bg-slate-50/50 border-b border-slate-200">
                            <th class="px-8 py-5 text-left text-[11px] font-bold text-slate-400 uppercase tracking-widest">Data Siswa</th>
                            <th class="px-8 py-5 text-left text-[11px] font-bold text-slate-400 uppercase tracking-widest">NISN</th>
                            <th class="px-8 py-5 text-left text-[11px] font-bold text-slate-400 uppercase tracking-widest">Status Saat Ini</th>
                            <th class="px-8 py-5 text-center text-[11px] font-bold text-slate-400 uppercase tracking-widest">Tindakan Verifikasi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100">
                        @forelse($berkas as $b)
                        <tr class="hover:bg-slate-50/80 transition-all group">
                            <td class="px-8 py-5">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 bg-slate-100 rounded-full flex items-center justify-center font-bold text-slate-400 text-xs border border-slate-200">
                                        {{ substr($b->user->name ?? 'S', 0, 1) }}
                                    </div>
                                    <div>
                                        <p class="font-bold text-slate-700 leading-none">{{ $b->user->name ?? '-' }}</p>
                                        <p class="text-[10px] text-slate-400 mt-1 font-medium italic uppercase tracking-wider">Pendaftar SMK</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-8 py-5 font-mono text-sm text-slate-500 font-semibold tracking-tighter">
                                {{ $b->nisn }}
                            </td>
                            <td class="px-8 py-5">
                                @if($b->status == 'Diterima')
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-lg bg-emerald-50 text-emerald-600 text-[11px] font-bold border border-emerald-100 uppercase">
                                        <span class="w-1.5 h-1.5 bg-emerald-500 rounded-full animate-pulse"></span>
                                        Diterima
                                    </span>
                                @elseif($b->status == 'Ditolak')
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-lg bg-rose-50 text-rose-600 text-[11px] font-bold border border-rose-100 uppercase">
                                        <span class="w-1.5 h-1.5 bg-rose-500 rounded-full"></span>
                                        Ditolak
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-lg bg-amber-50 text-amber-600 text-[11px] font-bold border border-amber-100 uppercase">
                                        <span class="w-1.5 h-1.5 bg-amber-500 rounded-full animate-bounce"></span>
                                        Menunggu
                                    </span>
                                @endif
                            </td>

                            <td class="px-8 py-5">
                                <form method="POST" action="{{ route('admin.verifikasi.update', $b->id) }}" class="flex items-center gap-2 justify-center">
                                    @csrf
                                    @method('PUT')

                                    <div class="relative">
                                        <select name="status" class="custom-select w-32 bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-xs font-semibold text-slate-600 focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 outline-none transition-all">
                                            <option value="Menunggu" {{ $b->status == 'Menunggu' ? 'selected' : '' }}>Menunggu</option>
                                            <option value="Diterima" {{ $b->status == 'Diterima' ? 'selected' : '' }}>Diterima</option>
                                            <option value="Ditolak" {{ $b->status == 'Ditolak' ? 'selected' : '' }}>Ditolak</option>
                                        </select>
                                    </div>

                                    <button class="bg-slate-800 hover:bg-emerald-600 text-white px-4 py-2 rounded-xl text-[11px] font-bold transition-all shadow-sm active:scale-95 uppercase tracking-wider">
                                        Update
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="px-8 py-20 text-center">
                                <div class="flex flex-col items-center justify-center opacity-30">
                                    <svg class="w-16 h-16 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                                    <p class="text-sm font-bold uppercase tracking-widest italic">Belum ada berkas yang perlu diverifikasi</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </section>
</main>

</body>
</html>