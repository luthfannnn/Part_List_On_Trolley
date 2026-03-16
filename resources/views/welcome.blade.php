<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>GWM Part List Trolley</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,600,700,800&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <style>
        /* Animasi Scroll (Fitur Section) */
        .fade-up {
            opacity: 0;
            transform: translateY(40px);
            transition: opacity 0.8s ease-out, transform 0.8s ease-out;
            will-change: opacity, transform;
        }
        .fade-up.is-visible {
            opacity: 1;
            transform: translateY(0);
        }

        /* Animasi Page Load (Hero Section) */
        @keyframes fadeInDown {
            0% { opacity: 0; transform: translateY(-30px); }
            100% { opacity: 1; transform: translateY(0); }
        }
        @keyframes fadeInUp {
            0% { opacity: 0; transform: translateY(30px); }
            100% { opacity: 1; transform: translateY(0); }
        }

        .animate-header {
            animation: fadeInDown 0.8s ease-out forwards;
            opacity: 0;
        }
        .animate-load {
            animation: fadeInUp 0.8s ease-out forwards;
            opacity: 0;
        }

        /* Delay untuk animasi beruntun */
        .delay-100 { animation-delay: 0.1s; }
        .delay-200 { animation-delay: 0.2s; }
        .delay-300 { animation-delay: 0.3s; }
        .delay-400 { animation-delay: 0.4s; }
        .delay-500 { animation-delay: 0.5s; }
    </style>
</head>

<body class="antialiased font-sans bg-slate-50 dark:bg-slate-950 text-slate-600 dark:text-slate-400 flex flex-col min-h-screen relative overflow-x-hidden">

<div class="absolute top-0 -left-4 w-72 h-72 bg-red-300 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-blob"></div>
<div class="absolute top-0 -right-4 w-72 h-72 bg-rose-300 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-blob animation-delay-2000"></div>
<div class="absolute -bottom-8 left-20 w-72 h-72 bg-red-400 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-blob animation-delay-4000"></div>

<div class="flex-grow relative z-10">
    <div class="relative flex flex-col items-center pb-10">
        <div class="w-full max-w-7xl px-6">

            <header class="flex flex-col sm:flex-row justify-between items-center py-8 gap-4 animate-header">
                <div class="flex items-center">
                    <span class="text-2xl md:text-3xl lg:text-4xl font-extrabold text-[#C8102E] tracking-tight">
                        Part List Trolley
                    </span>
                </div>

                @if (Route::has('login'))
                    <div class="flex items-center gap-3">
                        @auth
                            <a href="{{ url('/dashboard') }}"
                               class="px-6 py-2.5 rounded-lg font-bold text-white bg-[#C8102E] hover:bg-[#A00D24] shadow-lg shadow-red-500/30 transition-all duration-300 hover:-translate-y-0.5">
                                Dashboard
                            </a>
                        @else
                            <a href="{{ route('login') }}"
                               class="px-6 py-2.5 rounded-lg font-bold text-white bg-[#C8102E] hover:bg-[#A00D24] shadow-lg shadow-red-500/30 transition-all duration-300 hover:-translate-y-0.5">
                                Login
                            </a>

                            @if (Route::has('register'))
                                <a href="{{ route('register') }}"
                                   class="px-6 py-2.5 rounded-lg font-bold text-white bg-[#C8102E] hover:bg-[#A00D24] shadow-lg shadow-red-500/30 transition-all duration-300 hover:-translate-y-0.5">
                                    Register
                                </a>
                            @endif
                        @endauth
                    </div>
                @endif
            </header>

            <section class="grid lg:grid-cols-12 gap-12 lg:gap-8 items-center py-12 lg:py-16">
                
                <div class="order-2 lg:order-1 lg:col-span-5">
                    
                    <h1 class="text-4xl lg:text-5xl font-extrabold text-slate-900 dark:text-white leading-[1.2] animate-load delay-100">
                        Sistem Manajemen<br>
                        <span class="text-transparent bg-clip-text bg-gradient-to-r from-[#C8102E] to-rose-600">Trolley</span>
                    </h1>

                    <p class="mt-6 text-lg text-slate-600 dark:text-slate-400 leading-relaxed animate-load delay-200">
                        Aplikasi untuk mengelola Part, Station, dan Trolley secara terstruktur, serta fitur export pdf untuk Part List on Trolley. Optimalkan distribusi material ke line produksi dengan mudah.
                    </p>

                    <div class="mt-8 flex flex-wrap gap-3 text-sm animate-load delay-300">
                        <div class="flex items-center gap-2 px-4 py-2 bg-white dark:bg-slate-900 rounded-full font-medium shadow-sm border border-slate-200 dark:border-slate-800">
                            <svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            Excel Import / Export
                        </div>
                        <div class="flex items-center gap-2 px-4 py-2 bg-white dark:bg-slate-900 rounded-full font-medium shadow-sm border border-slate-200 dark:border-slate-800">
                            <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 002-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                            Multi Brand (ORA & HAVAL)
                        </div>
                    </div>

                    <div class="mt-10 flex flex-wrap gap-4 items-center animate-load delay-400">
                        @auth
                            <a href="{{ url('/dashboard') }}" class="px-8 py-3.5 bg-[#C8102E] text-white font-bold rounded-xl shadow-lg shadow-red-500/30 hover:bg-[#A00D24] hover:-translate-y-1 transition-all duration-300">
                                Masuk ke Dashboard
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="px-8 py-3.5 bg-[#C8102E] text-white font-bold rounded-xl shadow-lg shadow-red-500/30 hover:bg-[#A00D24] hover:-translate-y-1 transition-all duration-300 flex items-center gap-2">
                                Login Sistem
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                            </a>
                            <a href="#fitur" class="px-8 py-3.5 bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-200 font-bold rounded-xl shadow-sm border border-slate-200 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-700 hover:-translate-y-1 transition-all duration-300">
                                Pelajari Fitur
                            </a>
                        @endauth
                    </div>
                    
                    <div class="mt-12 pt-8 border-t border-slate-200/60 dark:border-slate-800/60 animate-load delay-500">
                        <p class="text-xs font-bold text-slate-400 tracking-widest uppercase mb-5">
                            Didukung Oleh
                        </p>
                        <div class="flex items-center gap-8">
                            <img src="{{ asset('images/logo_inchcape.jpg') }}" class="max-h-7 md:max-h-8 w-auto object-contain mix-blend-multiply dark:mix-blend-normal" alt="Inchcape">
                            <img src="{{ asset('images/logo_indomobil.png') }}" class="max-h-7 md:max-h-8 w-auto object-contain mix-blend-multiply dark:mix-blend-normal" alt="Indomobil">
                            <img src="{{ asset('images/logo_gwm.jpg') }}" class="max-h-7 md:max-h-8 w-auto object-contain mix-blend-multiply dark:mix-blend-normal" alt="GWM">
                        </div>
                    </div>

                </div>

                <div class="order-1 lg:order-2 lg:col-span-7 relative group mt-8 lg:mt-0 perspective-1000 pl-0 lg:pl-6 animate-load delay-300">
                    <div class="absolute -inset-1 bg-gradient-to-tr from-[#C8102E] to-orange-400 rounded-2xl blur-xl opacity-30 group-hover:opacity-50 transition duration-1000 group-hover:duration-200"></div>
                    <img src="{{ asset('images/dashboard.png') }}"
                         alt="Dashboard Preview"
                         class="w-full relative rounded-xl shadow-2xl ring-1 ring-slate-200/50 dark:ring-slate-800 transition-transform duration-500 hover:scale-[1.03]">
                </div>
            </section>

            <section id="fitur" class="py-24 relative z-10">
                <div class="text-center mb-16 fade-up">
                    <h2 class="text-3xl md:text-4xl font-extrabold text-slate-900 dark:text-white">
                        Fitur Unggulan Sistem
                    </h2>
                    <p class="mt-4 text-slate-500 dark:text-slate-400 max-w-2xl mx-auto text-lg">
                        Tools terintegrasi yang dirancang khusus untuk mengelola inventory dan material produksi secara efisien.
                    </p>
                </div>

                <div class="flex flex-wrap justify-center gap-8 max-w-6xl mx-auto">

                    <div class="fade-up w-full md:w-[calc(50%-1rem)] lg:w-[calc(33.333%-1.35rem)] bg-white dark:bg-slate-900/50 backdrop-blur-sm rounded-2xl shadow-sm hover:shadow-xl p-8 border border-slate-200 dark:border-slate-800 transition-all duration-300 hover:-translate-y-2 group" data-delay="100">
                        <div class="w-14 h-14 bg-red-50 dark:bg-red-900/20 rounded-xl flex items-center justify-center mb-6 text-[#C8102E] group-hover:scale-110 transition-transform duration-300">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4m0 5c0 2.21-3.582 4-8 4s-8-1.79-8-4"></path></svg>
                        </div>
                        <h3 class="text-xl font-bold text-slate-900 dark:text-white mb-3">Manajemen Data Master</h3>
                        <p class="text-slate-600 dark:text-slate-400 leading-relaxed">
                            Mengelola data part secara terpusat meliputi tambah, ubah, hapus, filter, dan export informasi dengan mudah.
                        </p>
                    </div>

                    <div class="fade-up w-full md:w-[calc(50%-1rem)] lg:w-[calc(33.333%-1.35rem)] bg-white dark:bg-slate-900/50 backdrop-blur-sm rounded-2xl shadow-sm hover:shadow-xl p-8 border border-slate-200 dark:border-slate-800 transition-all duration-300 hover:-translate-y-2 group" data-delay="200">
                        <div class="w-14 h-14 bg-red-50 dark:bg-red-900/20 rounded-xl flex items-center justify-center mb-6 text-[#C8102E] group-hover:scale-110 transition-transform duration-300">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                        </div>
                        <h3 class="text-xl font-bold text-slate-900 dark:text-white mb-3">Manajemen Trolley</h3>
                        <p class="text-slate-600 dark:text-slate-400 leading-relaxed">
                            Mengatur mapping part ke trolley dan station secara spesifik untuk distribusi material ke line produksi.
                        </p>
                    </div>

                    <div class="fade-up w-full md:w-[calc(50%-1rem)] lg:w-[calc(33.333%-1.35rem)] bg-white dark:bg-slate-900/50 backdrop-blur-sm rounded-2xl shadow-sm hover:shadow-xl p-8 border border-slate-200 dark:border-slate-800 transition-all duration-300 hover:-translate-y-2 group" data-delay="300">
                        <div class="w-14 h-14 bg-red-50 dark:bg-red-900/20 rounded-xl flex items-center justify-center mb-6 text-[#C8102E] group-hover:scale-110 transition-transform duration-300">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 002-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                        </div>
                        <h3 class="text-xl font-bold text-slate-900 dark:text-white mb-3">Struktur Terintegrasi</h3>
                        <p class="text-slate-600 dark:text-slate-400 leading-relaxed">
                            Hierarki data yang terorganisir rapi mulai dari level Brand → Station → Trolley → hingga detail Part.
                        </p>
                    </div>

                    <div class="fade-up w-full md:w-[calc(50%-1rem)] lg:w-[calc(33.333%-1.35rem)] bg-white dark:bg-slate-900/50 backdrop-blur-sm rounded-2xl shadow-sm hover:shadow-xl p-8 border border-slate-200 dark:border-slate-800 transition-all duration-300 hover:-translate-y-2 group" data-delay="400">
                        <div class="w-14 h-14 bg-red-50 dark:bg-red-900/20 rounded-xl flex items-center justify-center mb-6 text-[#C8102E] group-hover:scale-110 transition-transform duration-300">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                        </div>
                        <h3 class="text-xl font-bold text-slate-900 dark:text-white mb-3">Dukungan Multi Brand</h3>
                        <p class="text-slate-600 dark:text-slate-400 leading-relaxed">
                            Kelola inventory untuk beberapa lini kendaraan seperti ORA dan HAVAL secara simultan dalam satu sistem.
                        </p>
                    </div>

                    <div class="fade-up w-full md:w-[calc(50%-1rem)] lg:w-[calc(33.333%-1.35rem)] bg-white dark:bg-slate-900/50 backdrop-blur-sm rounded-2xl shadow-sm hover:shadow-xl p-8 border border-slate-200 dark:border-slate-800 transition-all duration-300 hover:-translate-y-2 group" data-delay="500">
                        <div class="w-14 h-14 bg-red-50 dark:bg-red-900/20 rounded-xl flex items-center justify-center mb-6 text-[#C8102E] group-hover:scale-110 transition-transform duration-300">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                        </div>
                        <h3 class="text-xl font-bold text-slate-900 dark:text-white mb-3">Integrasi Excel</h3>
                        <p class="text-slate-600 dark:text-slate-400 leading-relaxed">
                            Fitur import data master massal dari Excel dan kemampuan export data untuk kebutuhan pelaporan.
                        </p>
                    </div>

                </div>
            </section>
        </div>
    </div>
</div>

<footer class="bg-white dark:bg-slate-900 border-t border-slate-200 dark:border-slate-800 w-full mt-auto relative z-10">
    <div class="mx-auto max-w-7xl px-6 py-8 flex flex-col md:flex-row justify-between items-center gap-4 text-sm text-slate-500">
        <div class="flex items-center gap-2">
            <span class="font-bold text-slate-700 dark:text-slate-300">Inventory Dashboard</span>
        </div>
        <div>
            © {{ date('Y') }} PT Inchcape Indomobil Energi Baru. All rights reserved.
        </div>
    </div>
</footer>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const observerOptions = {
            root: null,
            rootMargin: '0px',
            threshold: 0.15 
        };

        const observer = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const delay = entry.target.getAttribute('data-delay') || 0;
                    setTimeout(() => {
                        entry.target.classList.add('is-visible');
                    }, delay);
                    observer.unobserve(entry.target); 
                }
            });
        }, observerOptions);

        const fadeElements = document.querySelectorAll('.fade-up');
        fadeElements.forEach(el => observer.observe(el));
    });
</script>

</body>
</html>