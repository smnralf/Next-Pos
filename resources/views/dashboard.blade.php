<x-app-layout>
    <div class="py-8 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto">

        <div class="relative overflow-hidden bg-gradient-to-r from-blue-600 via-indigo-600 to-purple-700 rounded-3xl p-8 mb-10 shadow-2xl shadow-blue-900/20 text-white border border-white/10">
            <div class="absolute top-0 right-0 w-64 h-64 bg-white opacity-5 rounded-full blur-3xl transform translate-x-1/2 -translate-y-1/2"></div>
            <div class="absolute bottom-0 right-1/4 w-32 h-32 bg-blue-300 opacity-10 rounded-full blur-2xl transform translate-y-1/2"></div>

            <div class="relative z-10 flex flex-col md:flex-row justify-between items-start md:items-center">
                <div>
                    <p class="text-blue-200 font-semibold mb-1 text-xs uppercase tracking-widest">Dashboard Overview</p>
                    <h2 class="text-3xl md:text-4xl font-extrabold mb-2 tracking-tight">Halo, {{ Auth::user()->name }}! 👋</h2>
                    <p class="text-blue-100/80 text-sm md:text-base">Pantau performa toko dan proses transaksi dengan cepat hari ini.</p>
                </div>
                <div class="mt-6 md:mt-0 md:text-right bg-black/20 p-4 rounded-2xl backdrop-blur-sm border border-white/10">
                    <p class="text-xl md:text-2xl font-bold">{{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}</p>
                    <p class="text-blue-200 text-xs uppercase tracking-wider mt-1">Sultan POS System</p>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-12">
            <div class="bg-slate-800/40 backdrop-blur-xl border border-slate-700/50 rounded-3xl p-6 shadow-xl relative overflow-hidden group hover:border-blue-500/50 transition-colors">
                <div class="absolute top-0 left-0 w-1 h-full bg-blue-500"></div>
                <div class="flex justify-between items-center">
                    <div>
                        <p class="text-slate-400 text-xs font-bold uppercase tracking-wider mb-2">Omzet Hari Ini</p>
                        <h3 class="text-2xl lg:text-3xl font-black text-white">Rp {{ number_format($omzetHariIni, 0, ',', '.') }}</h3>
                    </div>
                    <div class="p-4 bg-blue-500/10 rounded-2xl text-blue-400 group-hover:scale-110 group-hover:bg-blue-500/20 group-hover:-rotate-3 transition-all duration-300">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                </div>
            </div>

            <div class="bg-slate-800/40 backdrop-blur-xl border border-slate-700/50 rounded-3xl p-6 shadow-xl relative overflow-hidden group hover:border-emerald-500/50 transition-colors">
                <div class="absolute top-0 left-0 w-1 h-full bg-emerald-500"></div>
                <div class="flex justify-between items-center">
                    <div>
                        <p class="text-slate-400 text-xs font-bold uppercase tracking-wider mb-2">Transaksi Sukses</p>
                        <h3 class="text-2xl lg:text-3xl font-black text-white">{{ $strukHariIni }} <span class="text-sm font-medium text-slate-500 lowercase">struk</span></h3>
                    </div>
                    <div class="p-4 bg-emerald-500/10 rounded-2xl text-emerald-400 group-hover:scale-110 group-hover:bg-emerald-500/20 group-hover:rotate-3 transition-all duration-300">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    </div>
                </div>
            </div>

            <div class="bg-slate-800/40 backdrop-blur-xl border border-slate-700/50 rounded-3xl p-6 shadow-xl relative overflow-hidden group hover:border-purple-500/50 transition-colors">
                <div class="absolute top-0 left-0 w-1 h-full bg-purple-500"></div>
                <div class="flex justify-between items-center">
                    <div>
                        <p class="text-slate-400 text-xs font-bold uppercase tracking-wider mb-2">Total Item Aktif</p>
                        <h3 class="text-2xl lg:text-3xl font-black text-white">{{ $totalBarang }} <span class="text-sm font-medium text-slate-500 lowercase">jenis</span></h3>
                    </div>
                    <div class="p-4 bg-purple-500/10 rounded-2xl text-purple-400 group-hover:scale-110 group-hover:bg-purple-500/20 group-hover:-rotate-3 transition-all duration-300">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                    </div>
                </div>
            </div>
        </div>

        <div>
            <div class="flex items-center mb-6">
                <h3 class="text-xl font-bold text-white tracking-wide">🚀 Menu Operasional</h3>
                <div class="ml-4 h-px bg-slate-700 flex-grow"></div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">

                <a href="{{ route('kasir.index') }}" class="group block relative rounded-3xl overflow-hidden shadow-2xl transition-all duration-300 hover:-translate-y-2">
                    <div class="absolute inset-0 bg-gradient-to-br from-blue-600 to-blue-900 opacity-90 group-hover:opacity-100 transition-opacity"></div>
                    <div class="relative p-8 flex flex-col items-center text-center">
                        <div class="w-16 h-16 bg-white/20 backdrop-blur-md rounded-2xl flex items-center justify-center mb-4 border border-white/20 group-hover:scale-110 group-hover:rotate-6 transition-all duration-300 shadow-inner">
                            <span class="text-3xl">🛒</span>
                        </div>
                        <h4 class="text-xl font-extrabold text-white mb-1">Mesin Kasir</h4>
                        <p class="text-blue-200 text-sm font-medium">Buka Point of Sale</p>
                    </div>
                </a>

                @if(Auth::user()->role === 'admin')
                    <a href="{{ route('barang.index') }}" class="group block bg-slate-800/30 backdrop-blur-sm border border-slate-700/50 rounded-3xl p-8 text-center hover:bg-slate-800/80 hover:border-slate-500 hover:-translate-y-2 transition-all duration-300 shadow-lg">
                        <div class="w-14 h-14 bg-slate-800 rounded-2xl flex items-center justify-center mx-auto mb-5 border border-slate-600 group-hover:bg-purple-500/20 group-hover:border-purple-500/50 group-hover:scale-110 transition-all duration-300">
                            <span class="text-2xl grayscale opacity-70 group-hover:grayscale-0 group-hover:opacity-100 transition-all">📦</span>
                        </div>
                        <h4 class="text-lg font-bold text-slate-200 group-hover:text-white transition-colors mb-1">Database Barang</h4>
                        <p class="text-slate-500 text-sm group-hover:text-slate-400">Kelola stok inventory</p>
                    </a>

                    <a href="{{ route('riwayat.index') }}" class="group block bg-slate-800/30 backdrop-blur-sm border border-slate-700/50 rounded-3xl p-8 text-center hover:bg-slate-800/80 hover:border-slate-500 hover:-translate-y-2 transition-all duration-300 shadow-lg">
                        <div class="w-14 h-14 bg-slate-800 rounded-2xl flex items-center justify-center mx-auto mb-5 border border-slate-600 group-hover:bg-emerald-500/20 group-hover:border-emerald-500/50 group-hover:scale-110 transition-all duration-300">
                            <span class="text-2xl grayscale opacity-70 group-hover:grayscale-0 group-hover:opacity-100 transition-all">📜</span>
                        </div>
                        <h4 class="text-lg font-bold text-slate-200 group-hover:text-white transition-colors mb-1">Riwayat Transaksi</h4>
                        <p class="text-slate-500 text-sm group-hover:text-slate-400">Cari ulang struk kasir</p>
                    </a>

                    <a href="{{ route('laporan.index') }}" class="group block bg-slate-800/30 backdrop-blur-sm border border-slate-700/50 rounded-3xl p-8 text-center hover:bg-slate-800/80 hover:border-slate-500 hover:-translate-y-2 transition-all duration-300 shadow-lg">
                        <div class="w-14 h-14 bg-slate-800 rounded-2xl flex items-center justify-center mx-auto mb-5 border border-slate-600 group-hover:bg-rose-500/20 group-hover:border-rose-500/50 group-hover:scale-110 transition-all duration-300">
                            <span class="text-2xl grayscale opacity-70 group-hover:grayscale-0 group-hover:opacity-100 transition-all">📊</span>
                        </div>
                        <h4 class="text-lg font-bold text-slate-200 group-hover:text-white transition-colors mb-1">Analitik & Laporan</h4>
                        <p class="text-slate-500 text-sm group-hover:text-slate-400">Pantau grafik omzet</p>
                    </a>
                @endif

            </div>
        </div>

    </div>
</x-app-layout>