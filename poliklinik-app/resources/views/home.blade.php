<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Poliklinik App</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-slate-100 text-slate-800 antialiased">
        <div class="min-h-screen flex items-center justify-center p-6">
            <div class="w-full max-w-5xl overflow-hidden rounded-3xl bg-white shadow-2xl ring-1 ring-slate-200">
                <div class="grid md:grid-cols-2">
                    <div class="bg-slate-900 p-8 md:p-12 text-slate-50">
                        <p class="mb-6 inline-block rounded-full bg-teal-500/20 px-3 py-1 text-xs font-semibold uppercase tracking-[0.2em] text-teal-300">
                            Poliklinik App
                        </p>

                        <h1 class="text-4xl font-bold leading-tight md:text-5xl">
                            Selamat datang di sistem poliklinik
                        </h1>

                        <p class="mt-5 text-base leading-7 text-slate-300">
                            Kelola jadwal pemeriksaan, pasien, poli, dan obat dengan lebih cepat,
                            rapi, dan terstruktur untuk mendukung pelayanan kesehatan yang optimal.
                        </p>

                        <div class="mt-8 flex flex-wrap gap-4">
                            <a href="#" class="rounded-xl bg-teal-500 px-5 py-3 font-semibold text-white transition hover:bg-teal-400">
                                Mulai Sekarang
                            </a>
                            <a href="#" class="rounded-xl border border-slate-700 bg-slate-800 px-5 py-3 font-semibold text-slate-200 transition hover:bg-slate-700">
                                Lihat Data
                            </a>
                        </div>

                        <div class="mt-10 grid grid-cols-3 gap-4 text-center">
                            <div class="rounded-xl bg-slate-800 p-4">
                                <div class="text-2xl font-bold text-teal-400">120+</div>
                                <div class="text-xs text-slate-300">Pasien</div>
                            </div>
                            <div class="rounded-xl bg-slate-800 p-4">
                                <div class="text-2xl font-bold text-blue-400">12</div>
                                <div class="text-xs text-slate-300">Dokter</div>
                            </div>
                            <div class="rounded-xl bg-slate-800 p-4">
                                <div class="text-2xl font-bold text-amber-400">4</div>
                                <div class="text-xs text-slate-300">Poli</div>
                            </div>
                        </div>
                    </div>

                    <div class="bg-gradient-to-br from-teal-500 via-cyan-500 to-blue-600 p-8 md:p-12">
                        <div class="flex h-full items-center justify-center">
                            <div class="w-full max-w-md rounded-3xl border border-white/20 bg-white/10 p-6 backdrop-blur-sm">
                                <p class="text-sm uppercase tracking-[0.3em] text-teal-100">Hari ini</p>
                                <h2 class="mt-4 text-3xl font-bold text-white">Informasi Klinik</h2>
                                <ul class="mt-6 space-y-4 text-white/90">
                                    <li class="flex items-center gap-3">
                                        <span class="inline-block h-2.5 w-2.5 rounded-full bg-emerald-300"></span>
                                        Jadwal operasi berjalan lancar
                                    </li>
                                    <li class="flex items-center gap-3">
                                        <span class="inline-block h-2.5 w-2.5 rounded-full bg-emerald-300"></span>
                                        Antrian pasien teratur
                                    </li>
                                    <li class="flex items-center gap-3">
                                        <span class="inline-block h-2.5 w-2.5 rounded-full bg-emerald-300"></span>
                                        Data obat dan pemeriksaan siap dipakai
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </body>
</html>

