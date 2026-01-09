<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Siswa | PSB SMK</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-slate-100 min-h-screen flex">

<!-- ================= SIDEBAR ================= -->
<aside class="w-64 bg-slate-900 text-white flex flex-col">
    <div class="px-6 py-5 border-b border-white/10">
        <h1 class="text-lg font-bold">🎓 PSB SMK</h1>
        <p class="text-sm text-slate-400">Panel Siswa</p>
    </div>

    <nav class="flex-1 px-4 py-6 space-y-2">
        <a href="{{ route('dashboard') }}"
           class="block px-4 py-3 rounded-lg bg-slate-700">
            Dashboard
        </a>

        <a href="{{ route('siswa.data-diri') }}"
           class="block px-4 py-3 rounded-lg hover:bg-slate-800 transition">
            Data Diri
        </a>

        <a href="{{ route('siswa.form-pendaftaran') }}"
           class="block px-4 py-3 rounded-lg hover:bg-slate-800 transition">
            Form Pendaftaran
        </a>

        <a href="{{ route('siswa.upload-berkas') }}"
           class="block px-4 py-3 rounded-lg hover:bg-slate-800 transition">
            Upload Berkas
        </a>

        <a href="{{ route('siswa.status') }}"
           class="block px-4 py-3 rounded-lg hover:bg-slate-800 transition">
            Status Pendaftaran
        </a>

        <a href="{{ route('siswa.pengumuman') }}"
           class="block px-4 py-3 rounded-lg hover:bg-slate-800 transition">
            Pengumuman
        </a>
    </nav>

    <div class="px-4 py-4">
        <form method="POST" action="/logout">
            @csrf
            <button class="w-full bg-rose-500 hover:bg-rose-600 px-4 py-2 rounded-lg">
                Logout
            </button>
        </form>
    </div>
</aside>

<!-- ================= MAIN ================= -->
<main class="flex-1">

    <!-- TOP BAR -->
    <header class="bg-white px-8 py-4 flex justify-between items-center shadow">
        <h2 class="text-xl font-semibold text-slate-800">
            Dashboard Siswa
        </h2>
        <span class="text-sm text-slate-500">
            {{ now()->translatedFormat('l, d F Y') }}
        </span>
    </header>

    <!-- CONTENT -->
    <section class="p-8">

        <!-- WELCOME CARD -->
        <div class="bg-gradient-to-r from-emerald-500 to-green-600
                    text-white rounded-2xl p-6 mb-8 shadow-lg">
            <h3 class="text-xl font-semibold mb-1">
                👋 Selamat Datang, {{ auth()->user()->name }}
            </h3>
            <p class="text-sm opacity-90">
                Silakan lengkapi seluruh tahapan pendaftaran PSB melalui menu di samping.
            </p>
        </div>

        <!-- MENU CARDS -->
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">

            <!-- DATA DIRI -->
            <a href="{{ route('siswa.data-diri') }}"
               class="bg-white rounded-xl shadow p-6 hover:shadow-lg transition">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-lg bg-emerald-100 text-emerald-600
                                flex items-center justify-center text-2xl">
                        🧾
                    </div>
                    <div>
                        <h4 class="font-semibold text-slate-800">Data Diri</h4>
                        <p class="text-sm text-slate-500">
                            Lengkapi biodata siswa
                        </p>
                    </div>
                </div>
            </a>

            <!-- FORM PENDAFTARAN -->
            <a href="{{ route('siswa.form-pendaftaran') }}"
               class="bg-white rounded-xl shadow p-6 hover:shadow-lg transition">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-lg bg-emerald-100 text-emerald-600
                                flex items-center justify-center text-2xl">
                        📋
                    </div>
                    <div>
                        <h4 class="font-semibold text-slate-800">Form Pendaftaran</h4>
                        <p class="text-sm text-slate-500">
                            Isi formulir pendaftaran
                        </p>
                    </div>
                </div>
            </a>

            <!-- UPLOAD BERKAS -->
            <a href="{{ route('siswa.upload-berkas') }}"
               class="bg-white rounded-xl shadow p-6 hover:shadow-lg transition">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-lg bg-emerald-100 text-emerald-600
                                flex items-center justify-center text-2xl">
                        📂
                    </div>
                    <div>
                        <h4 class="font-semibold text-slate-800">Upload Berkas</h4>
                        <p class="text-sm text-slate-500">
                            Upload dokumen persyaratan
                        </p>
                    </div>
                </div>
            </a>

            <!-- STATUS -->
            <a href="{{ route('siswa.status') }}"
               class="bg-white rounded-xl shadow p-6 hover:shadow-lg transition">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-lg bg-emerald-100 text-emerald-600
                                flex items-center justify-center text-2xl">
                        📊
                    </div>
                    <div>
                        <h4 class="font-semibold text-slate-800">Status Pendaftaran</h4>
                        <p class="text-sm text-slate-500">
                            Cek status verifikasi
                        </p>
                    </div>
                </div>
            </a>

            <!-- PENGUMUMAN -->
            <a href="{{ route('siswa.pengumuman') }}"
               class="bg-white rounded-xl shadow p-6 hover:shadow-lg transition">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-lg bg-emerald-100 text-emerald-600
                                flex items-center justify-center text-2xl">
                        📢
                    </div>
                    <div>
                        <h4 class="font-semibold text-slate-800">Pengumuman</h4>
                        <p class="text-sm text-slate-500">
                            Lihat hasil seleksi
                        </p>
                    </div>
                </div>
            </a>

        </div>

    </section>
</main>

</body>
</html>
