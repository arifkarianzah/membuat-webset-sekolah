<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>PSB SMK High-End</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;800&display=swap" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>

    <style>
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            background: #020617;
            overflow-x: hidden;
        }

        .orb {
            position: absolute;
            width: 400px;
            height: 400px;
            border-radius: 50%;
            filter: blur(80px);
            z-index: -1;
            opacity: 0.4;
            animation: move 20s infinite alternate;
        }

        @keyframes move {
            from { transform: translate(-10%, -10%); }
            to { transform: translate(20%, 20%); }
        }

        .premium-card {
            background: rgba(255, 255, 255, 0.03);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
        }

        /* Memastikan karakter tidak terlihat sebelum animasi jalan */
        .char { 
            display: inline-block; 
            opacity: 0; 
            transform: translateY(100%); 
        }
    </style>
</head>

<body class="text-white min-h-screen">

    <div class="orb bg-teal-600 top-0 left-0"></div>
    <div class="orb bg-blue-600 bottom-0 right-0" style="animation-delay: -5s;"></div>

    <header class="w-full px-8 py-6 flex justify-between items-center relative z-50">
        <div class="flex items-center gap-3">
            <div class="p-2 bg-gradient-to-br from-teal-400 to-blue-500 rounded-xl shadow-lg shadow-teal-500/20">
                <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z" />
                </svg>
            </div>
            <span class="text-2xl font-extrabold tracking-tighter uppercase">SMK <span class="text-teal-400">UNGGULAN</span></span>
        </div>

        <div class="flex gap-6 items-center">
            <a href="#" class="hidden md:block text-sm font-medium hover:text-teal-400 transition">Info Panel</a>
<a href="/login"
   class="px-5 py-2 rounded-xl border border-white/30 hover:bg-white hover:text-black transition">
   Masuk Akun
</a>

<a href="/register"
   class="px-5 py-2 rounded-xl bg-teal-500 hover:bg-teal-600 transition font-semibold">
   Daftar Sekarang
</a>
        </div>
    </header>

    <main class="relative z-10 max-w-7xl mx-auto px-8 pt-20 pb-10 grid lg:grid-cols-2 gap-12 items-center">
        
        <div class="space-y-8">
            <div id="badge" class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/5 border border-white/10 text-xs font-semibold text-teal-300 opacity-0">
                <span class="relative flex h-2 w-2">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-teal-400 opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-2 w-2 bg-teal-500"></span>
                </span>
                PORTAL RESMI PENERIMAAN 2026/2027
            </div>

            <h1 id="main-title" class="text-6xl lg:text-8xl font-extrabold tracking-tighter leading-[0.9]">
                </h1>

            <p id="main-p" class="text-slate-400 text-lg max-w-md leading-relaxed opacity-0">
                Wujudkan ambisi besarmu melalui sistem pendidikan berbasis industri. Cerdas, inovatif, dan siap menaklukkan masa depan digital.
            </p>

            <div class="flex gap-4 pt-4 opacity-0" id="cta-buttons">
                <button class="px-8 py-4 bg-white text-black font-bold rounded-2xl hover:scale-105 transition">Gabung Sekarang</button>
                <button class="px-8 py-4 bg-white/5 border border-white/10 font-bold rounded-2xl hover:bg-white/10 transition">E-Brosur SMK</button>
            </div>
        </div>

        <div class="relative">
            <div id="card-right" class="premium-card rounded-[2.5rem] p-10 relative overflow-hidden opacity-0">
                <h2 class="text-2xl font-bold mb-10 text-teal-400 uppercase tracking-tight">Prosedur Pendaftaran</h2>
                
                <div class="space-y-8" id="step-container">
                    <div class="step-item flex gap-6">
                        <div class="h-12 w-12 rounded-2xl bg-teal-500/20 flex items-center justify-center text-teal-400 font-bold border border-teal-500/30">01</div>
                        <div>
                            <h4 class="font-bold text-lg">Aktivasi Profil</h4>
                            <p class="text-slate-400 text-sm italic">Daftarkan diri secara online dalam hitungan menit.</p>
                        </div>
                    </div>
                    <div class="step-item flex gap-6">
                        <div class="h-12 w-12 rounded-2xl bg-blue-500/20 flex items-center justify-center text-blue-400 font-bold border border-blue-500/30">02</div>
                        <div>
                            <h4 class="font-bold text-lg">Validasi Dokumen</h4>
                            <p class="text-slate-400 text-sm italic">Verifikasi berkas aman dengan sistem otomatis.</p>
                        </div>
                    </div>
                    <div class="step-item flex gap-6">
                        <div class="h-12 w-12 rounded-2xl bg-purple-500/20 flex items-center justify-center text-purple-400 font-bold border border-purple-500/30">03</div>
                        <div>
                            <h4 class="font-bold text-lg">Konfirmasi Kelulusan</h4>
                            <p class="text-slate-400 text-sm italic">Hasil seleksi transparan di dashboard utama.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script>
        window.addEventListener('load', () => {
            const tl = gsap.timeline();

            // FIX: Kita pecah teksnya secara manual di sini agar tag HTML tidak ikut terketik
            const titleContainer = document.getElementById('main-title');
            const line1 = "BANGUN";
            const line2 = "PRESTASI.";

            const htmlContent = `
                <div style="overflow:hidden">
                    ${line1.split('').map(c => `<span class="char">${c}</span>`).join('')}
                </div>
                <div style="overflow:hidden" class="text-teal-400">
                    ${line2.split('').map(c => `<span class="char">${c}</span>`).join('')}
                </div>
            `;
            titleContainer.innerHTML = htmlContent;

            // Jalankan Animasi
            tl.to('.char', {
                y: 0,
                opacity: 1,
                stagger: 0.05,
                duration: 0.8,
                ease: "expo.out"
            })
            .to('#badge', { opacity: 1, duration: 0.5 }, "-=0.5")
            .to('#main-p', { opacity: 1, duration: 0.8 }, "-=0.3")
            .to('#cta-buttons', { opacity: 1, duration: 0.8 }, "-=0.5")
            .to('#card-right', { opacity: 1, x: 0, duration: 1 }, "-=1");

            gsap.from('.step-item', {
                x: 50,
                opacity: 0,
                stagger: 0.2,
                duration: 0.8,
                ease: "back.out(1.7)",
                delay: 1.5
            });

            // Efek melayang
            gsap.to('#card-right', {
                y: -15,
                duration: 3,
                repeat: -1,
                yoyo: true,
                ease: "sine.inOut"
            });
        });
    </script>
</body>
</html>