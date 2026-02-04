<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>e-SPPD KPU Provinsi Bengkulu</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <script src="https://cdn.jsdelivr.net/particles.js/2.0.0/particles.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/vanilla-tilt/1.7.0/vanilla-tilt.min.js"></script>

    <style>
        body { font-family: 'Poppins', sans-serif; }
        
        /* Cursor Blinking untuk Typewriter */
        .cursor::after {
            content: '|';
            animation: blink 1s infinite;
        }
        @keyframes blink { 0%, 100% { opacity: 1; } 50% { opacity: 0; } }

        /* Animasi Floating Background */
        @keyframes float {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
            100% { transform: translateY(0px); }
        }
        .animate-float { animation: float 6s ease-in-out infinite; }
        .animate-float-delayed { animation: float 8s ease-in-out infinite 2s; }

        /* Pattern untuk Footer */
        .bg-grid-slate {
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='40' height='40' viewBox='0 0 40 40'%3E%3Cg fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.05'%3E%3Cpath d='M0 38.59l2.83-2.83 1.41 1.41L1.41 40H0v-1.41zM0 1.4l2.83 2.83 1.41-1.41L1.41 0H0v1.41zM38.59 40l-2.83-2.83 1.41-1.41L40 38.59V40h-1.41zM40 1.41l-2.83 2.83-1.41-1.41L38.59 0H40v1.41zM20 18.6l2.83-2.83 1.41 1.41L21.41 20l2.83 2.83-1.41 1.41L20 21.41l-2.83 2.83-1.41-1.41L18.59 20l-2.83-2.83 1.41-1.41L20 18.59z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        }
    </style>
</head>
<body class="bg-gray-50 text-gray-800 overflow-x-hidden">

    <nav class="fixed w-full z-50 bg-white/70 backdrop-blur-lg border-b border-white/20 shadow-sm transition-all duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                <div class="flex items-center gap-3">
                    <img src="{{ asset('logo.png') }}" alt="Logo KPU" class="h-12 w-auto object-contain drop-shadow-md">
                    <div class="flex flex-col">
                        <span class="font-bold text-xl text-red-700 leading-none">e-SPPD</span>
                        <span class="text-[10px] font-bold text-gray-500 tracking-widest">PROVINSI BENGKULU</span>
                    </div>
                </div>

                <div class="flex gap-3">
                    <a href="/admin/login" class="px-5 py-2.5 text-red-700 font-semibold hover:bg-red-50 rounded-lg transition-all">
                        Masuk
                    </a>
                    <a href="/admin/register" class="px-5 py-2.5 bg-gradient-to-r from-red-700 to-orange-600 hover:from-red-800 hover:to-orange-700 text-white font-medium rounded-lg shadow-lg shadow-red-700/30 transition-all transform hover:scale-105">
                        Daftar Akun
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <section class="pt-32 pb-32 relative overflow-hidden bg-white">
        
        <div id="particles-js" class="absolute inset-0 z-0 opacity-40"></div>

        <div class="absolute top-0 right-0 w-[500px] h-[500px] bg-red-100 rounded-full blur-3xl opacity-50 -mr-20 -mt-20 animate-float z-0"></div>
        <div class="absolute bottom-0 left-0 w-[400px] h-[400px] bg-orange-100 rounded-full blur-3xl opacity-50 -ml-20 -mb-20 animate-float-delayed z-0"></div>
        
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center">
            
            <div data-aos="fade-down" class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-red-50 border border-red-100 text-red-600 text-xs font-bold mb-8 tracking-wide uppercase shadow-sm">
                <span class="w-2 h-2 rounded-full bg-red-600 animate-pulse"></span>
                Sistem Informasi Digital v1.0
            </div>
            
            <h1 class="text-4xl md:text-6xl font-extrabold text-gray-900 tracking-tight mb-6 leading-tight min-h-[100px]" data-aos="fade-up">
                Kelola Perjalanan Dinas <br>
                Yang <span id="type-text" class="text-transparent bg-clip-text bg-gradient-to-r from-red-600 to-orange-500 cursor"></span>
            </h1>
            
            <p class="mt-2 max-w-2xl mx-auto text-lg text-gray-500 mb-10" data-aos="fade-up" data-aos-delay="100">
                Platform digitalisasi pengajuan Surat Perintah Perjalanan Dinas (SPPD) KPU Provinsi Bengkulu. Satu pintu untuk pengajuan, pelaporan, dan monitoring.
            </p>

            <div class="flex justify-center gap-4 mb-20" data-aos="fade-up" data-aos-delay="200">
                <a href="/admin" class="group relative px-8 py-4 bg-gray-900 text-white font-bold rounded-xl shadow-2xl hover:shadow-red-500/20 transition-all hover:-translate-y-1 overflow-hidden">
                    <span class="absolute inset-0 w-full h-full bg-gradient-to-r from-red-600 to-orange-600 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></span>
                    <span class="relative flex items-center gap-2">
                        Akses Dashboard
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                        </svg>
                    </span>
                </a>
            </div>
            
            <div class="relative max-w-5xl mx-auto perspective-1000" data-aos="zoom-in" data-aos-delay="300">
                <div class="tilt-card rounded-2xl bg-gray-900 p-3 shadow-2xl shadow-red-900/20 ring-1 ring-gray-900/10 transform transition-transform duration-100" data-tilt data-tilt-max="5" data-tilt-speed="400" data-tilt-glare data-tilt-max-glare="0.2">
                    <img src="{{ asset('Dashboard.png') }}" alt="Tampilan Dashboard" class="rounded-xl w-full h-auto border border-gray-700/50 shadow-inner">
                    <div class="absolute -right-8 top-10 bg-white p-4 rounded-xl shadow-xl animate-float-delayed hidden md:block border border-gray-100">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center text-green-600">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            </div>
                            <div>
                                <p class="text-xs text-gray-400">Status</p>
                                <p class="text-sm font-bold text-gray-800">Anggaran Aman</p>
                            </div>
                        </div>
                    </div>
                    <div class="absolute -left-8 bottom-10 bg-white p-4 rounded-xl shadow-xl animate-float hidden md:block border border-gray-100">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center text-blue-600">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                            </div>
                            <div>
                                <p class="text-xs text-gray-400">Total Pegawai</p>
                                <p class="text-sm font-bold text-gray-800">Data Aktif</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
        
        <div class="absolute bottom-0 w-full leading-none z-10">
             <svg class="block w-full h-12 md:h-24" viewBox="0 0 1200 120" preserveAspectRatio="none">
                 <path d="M985.66,92.83C906.67,72,823.78,31,743.84,14.19c-82.26-17.34-168.06-16.33-250.45.39-57.84,11.73-114,31.07-172,41.86A600.21,600.21,0,0,1,0,27.35V120H1200V95.8C1132.19,118.92,1055.71,111.31,985.66,92.83Z" fill="#F8FAFC"></path>
             </svg>
        </div>
    </section>

    <section class="py-20 bg-slate-50 relative overflow-hidden">
        <div class="absolute inset-0 bg-[url('https://grainy-gradients.vercel.app/noise.svg')] opacity-20"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="text-center mb-16">
                <span class="text-red-600 font-bold tracking-wider uppercase text-sm">Fitur Unggulan</span>
                <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mt-2" data-aos="fade-up">Kenapa Harus e-SPPD?</h2>
                <div class="w-24 h-1.5 bg-gradient-to-r from-red-600 to-orange-500 mx-auto mt-4 rounded-full" data-aos="fade-up" data-aos-delay="100"></div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="group relative bg-white rounded-3xl p-8 shadow-xl shadow-gray-200/50 hover:shadow-2xl hover:shadow-red-500/10 transition-all duration-300 transform hover:-translate-y-2 border border-gray-100" data-aos="fade-up" data-aos-delay="100">
                    <div class="absolute top-0 right-0 w-24 h-24 bg-red-50 rounded-bl-full rounded-tr-3xl -mr-px -mt-px z-0 transition-colors group-hover:bg-red-100"></div>
                    <div class="relative z-10">
                        <div class="w-14 h-14 bg-red-100 rounded-2xl flex items-center justify-center mb-6 text-red-600 group-hover:scale-110 group-hover:rotate-3 transition-transform duration-300 shadow-sm">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-3 group-hover:text-red-700 transition-colors">Sat-Set (Cepat)</h3>
                        <p class="text-gray-500 leading-relaxed">Pangkas birokrasi manual. Buat Surat Perintah dalam hitungan detik dengan template otomatis yang terstandarisasi.</p>
                    </div>
                </div>

                <div class="group relative bg-white rounded-3xl p-8 shadow-xl shadow-gray-200/50 hover:shadow-2xl hover:shadow-orange-500/10 transition-all duration-300 transform hover:-translate-y-2 border border-gray-100" data-aos="fade-up" data-aos-delay="200">
                    <div class="absolute top-0 right-0 w-24 h-24 bg-orange-50 rounded-bl-full rounded-tr-3xl -mr-px -mt-px z-0 transition-colors group-hover:bg-orange-100"></div>
                    <div class="relative z-10">
                        <div class="w-14 h-14 bg-orange-100 rounded-2xl flex items-center justify-center mb-6 text-orange-600 group-hover:scale-110 group-hover:rotate-3 transition-transform duration-300 shadow-sm">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-3 group-hover:text-orange-700 transition-colors">Paperless</h3>
                        <p class="text-gray-500 leading-relaxed">Hemat anggaran kertas. Arsip tersimpan digital di cloud, aman, dan mudah dicari kembali kapan saja.</p>
                    </div>
                </div>

                <div class="group relative bg-white rounded-3xl p-8 shadow-xl shadow-gray-200/50 hover:shadow-2xl hover:shadow-blue-500/10 transition-all duration-300 transform hover:-translate-y-2 border border-gray-100" data-aos="fade-up" data-aos-delay="300">
                    <div class="absolute top-0 right-0 w-24 h-24 bg-blue-50 rounded-bl-full rounded-tr-3xl -mr-px -mt-px z-0 transition-colors group-hover:bg-blue-100"></div>
                    <div class="relative z-10">
                        <div class="w-14 h-14 bg-blue-100 rounded-2xl flex items-center justify-center mb-6 text-blue-600 group-hover:scale-110 group-hover:rotate-3 transition-transform duration-300 shadow-sm">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-3 group-hover:text-blue-700 transition-colors">Real-time Data</h3>
                        <p class="text-gray-500 leading-relaxed">Pimpinan dapat memantau sisa pagu anggaran dan posisi pegawai yang sedang dinas langsung dari dashboard.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-10 bg-slate-50 px-4 sm:px-6 lg:px-8">
        <div class="max-w-7xl mx-auto" data-aos="zoom-in">
            <div class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-gray-900 to-gray-800 px-6 py-16 shadow-2xl sm:px-16 sm:py-20 lg:flex lg:items-center lg:justify-between">
                <div class="absolute -top-24 -left-24 w-64 h-64 bg-red-600 rounded-full blur-3xl opacity-20"></div>
                <div class="absolute -bottom-24 -right-24 w-64 h-64 bg-orange-600 rounded-full blur-3xl opacity-20"></div>
                
                <div class="relative z-10">
                    <h2 class="text-3xl font-bold tracking-tight text-white sm:text-4xl">
                        Siap untuk Digitalisasi?
                        <br />
                        <span class="text-red-400">Akses sistem sekarang juga.</span>
                    </h2>
                    <p class="mt-4 max-w-xl text-lg text-gray-300">
                        Pastikan Anda sudah memiliki akun pegawai yang terdaftar di Sub Bagian SDM untuk mengakses sistem.
                    </p>
                </div>
                <div class="mt-10 flex items-center gap-x-6 lg:mt-0 lg:shrink-0 relative z-10">
                    <a href="/admin/login" class="rounded-xl bg-white px-8 py-3.5 text-base font-bold text-gray-900 shadow-sm hover:bg-gray-100 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white transition-transform hover:scale-105">
                        Login Pegawai
                    </a>
                </div>
            </div>
        </div>
    </section>

    <footer class="bg-gray-900 text-white pt-20 pb-10 border-t border-gray-800 relative bg-grid-slate">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12 mb-16">
                
                <div class="col-span-1 md:col-span-2">
                    <div class="flex items-center gap-3 mb-6">
                        <img src="{{ asset('logo.png') }}" alt="Logo KPU" class="h-12 w-auto bg-white rounded-full p-1">
                        <div>
                            <h3 class="text-xl font-bold">KPU Provinsi Bengkulu</h3>
                            <p class="text-gray-400 text-sm">Komisi Pemilihan Umum</p>
                        </div>
                    </div>
                    <p class="text-gray-400 leading-relaxed max-w-md mb-6">
                        Mewujudkan birokrasi modern yang melayani dengan integritas, profesionalitas, dan transparansi melalui pemanfaatan teknologi informasi.
                    </p>
                    <div class="flex gap-4">
                        <a href="#" class="w-10 h-10 rounded-full bg-gray-800 flex items-center justify-center hover:bg-red-600 transition-colors"><svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M24 4.557c-.883.392-1.832.656-2.828.775 1.017-.609 1.798-1.574 2.165-2.724-.951.564-2.005.974-3.127 1.195-.897-.957-2.178-1.555-3.594-1.555-3.179 0-5.515 2.966-4.797 6.045-4.091-.205-7.719-2.165-10.148-5.144-1.29 2.213-.669 5.108 1.523 6.574-.806-.026-1.566-.247-2.229-.616-.054 2.281 1.581 4.415 3.949 4.89-.693.188-1.452.232-2.224.084.626 1.956 2.444 3.379 4.6 3.419-2.07 1.623-4.678 2.348-7.29 2.04 2.179 1.397 4.768 2.212 7.548 2.212 9.142 0 14.307-7.721 13.995-14.646.962-.695 1.797-1.562 2.457-2.549z"/></svg></a>
                        <a href="#" class="w-10 h-10 rounded-full bg-gray-800 flex items-center justify-center hover:bg-blue-600 transition-colors"><svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M9 8h-3v4h3v12h5v-12h3.642l.358-4h-4v-1.667c0-.955.192-1.333 1.115-1.333h2.885v-5h-3.808c-3.596 0-5.192 1.583-5.192 4.615v3.385z"/></svg></a>
                        <a href="#" class="w-10 h-10 rounded-full bg-gray-800 flex items-center justify-center hover:bg-pink-600 transition-colors"><svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg></a>
                    </div>
                </div>

                <div>
                    <h4 class="text-lg font-bold mb-6 text-white">Hubungi Kami</h4>
                    <ul class="space-y-4 text-gray-400">
                        <li class="flex items-start gap-3">
                            <svg class="w-6 h-6 text-red-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            <span class="text-sm">Jl. Kapuas Raya No.82, Lk. Gading, Kec. Singaran Pati, Kota Bengkulu</span>
                        </li>
                        <li class="flex items-center gap-3">
                            <svg class="w-6 h-6 text-red-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                            <span class="text-sm">(0736) 345678</span>
                        </li>
                        <li class="flex items-center gap-3">
                            <svg class="w-6 h-6 text-red-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                            <span class="text-sm">teknis@kpu-bengkulu.go.id</span>
                        </li>
                    </ul>
                </div>

                <div>
                    <h4 class="text-lg font-bold mb-6 text-white">Menu Cepat</h4>
                    <ul class="space-y-3 text-gray-400 text-sm">
                        <li><a href="/admin/login" class="hover:text-red-500 transition-colors">Login Admin</a></li>
                        <li><a href="#" class="hover:text-red-500 transition-colors">Panduan Penggunaan</a></li>
                        <li><a href="#" class="hover:text-red-500 transition-colors">Peraturan Perjalanan Dinas</a></li>
                        <li><a href="#" class="hover:text-red-500 transition-colors">Website Pusat KPU</a></li>
                    </ul>
                </div>
            </div>

            <div class="border-t border-gray-800 pt-8 flex flex-col md:flex-row justify-between items-center gap-4 text-sm text-gray-500">
                <p>&copy; 2026 Tim IT Magang KPU Bengkulu.</p>
                <div class="flex items-center gap-2">
                    <span>Powered by</span>
                    <span class="font-bold text-gray-400">Laravel Filament</span>
                    <svg class="w-4 h-4 text-red-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M3.172 5.172a4 4 0 015.656 0L10 6.343l1.172-1.171a4 4 0 115.656 5.656L10 17.657l-6.828-6.829a4 4 0 010-5.656z" clip-rule="evenodd"/></svg>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({ once: true, duration: 800 });

        VanillaTilt.init(document.querySelector(".tilt-card"), {
            max: 5, speed: 400, glare: true, "max-glare": 0.2,
        });

        const words = ["Lebih Cepat.", "Transparan.", "Akuntabel.", "Efisien."];
        let i = 0, timer;
        function typeWriter() {
            const element = document.getElementById("type-text");
            const word = words[i];
            let currentText = element.innerText;
            if (currentText.length < word.length) {
                element.innerText = word.substring(0, currentText.length + 1);
                timer = setTimeout(typeWriter, 100);
            } else { setTimeout(eraseText, 2000); }
        }
        function eraseText() {
            const element = document.getElementById("type-text");
            let currentText = element.innerText;
            if (currentText.length > 0) {
                element.innerText = currentText.substring(0, currentText.length - 1);
                timer = setTimeout(eraseText, 50);
            } else {
                i = (i + 1) % words.length;
                setTimeout(typeWriter, 500);
            }
        }
        typeWriter();

        particlesJS("particles-js", {
            "particles": {
                "number": { "value": 60, "density": { "enable": true, "value_area": 800 } },
                "color": { "value": "#d63031" },
                "shape": { "type": "circle" },
                "opacity": { "value": 0.3, "random": false },
                "size": { "value": 3, "random": true },
                "line_linked": { "enable": true, "distance": 150, "color": "#ff7675", "opacity": 0.2, "width": 1 },
                "move": { "enable": true, "speed": 2, "direction": "none", "random": false, "straight": false, "out_mode": "out", "bounce": false }
            },
            "interactivity": {
                "detect_on": "canvas",
                "events": { "onhover": { "enable": true, "mode": "grab" }, "onclick": { "enable": true, "mode": "push" }, "resize": true },
                "modes": { "grab": { "distance": 140, "line_linked": { "opacity": 0.5 } } }
            },
            "retina_detect": true
        });
    </script>
</body>
</html>