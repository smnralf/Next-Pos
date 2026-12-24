<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            📊 Dashboard Laporan
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <div class="bg-gradient-to-br from-blue-500 to-blue-700 p-6 rounded-3xl shadow-lg text-white transform hover:-translate-y-1 transition duration-300">
                    <p class="text-blue-100 font-semibold text-sm uppercase tracking-wider mb-2">Omset Hari Ini</p>
                    <h3 class="text-3xl font-bold">Rp {{ number_format($hariIni, 0, ',', '.') }}</h3>
                </div>
                <div class="bg-gradient-to-br from-purple-500 to-pink-600 p-6 rounded-3xl shadow-lg text-white transform hover:-translate-y-1 transition duration-300">
                    <p class="text-purple-100 font-semibold text-sm uppercase tracking-wider mb-2">Omset Bulan Ini</p>
                    <h3 class="text-3xl font-bold">Rp {{ number_format($bulanIni, 0, ',', '.') }}</h3>
                </div>
                <div class="bg-gradient-to-br from-green-400 to-teal-600 p-6 rounded-3xl shadow-lg text-white transform hover:-translate-y-1 transition duration-300">
                    <p class="text-green-100 font-semibold text-sm uppercase tracking-wider mb-2">Total Transaksi</p>
                    <h3 class="text-3xl font-bold">{{ $totalTransaksi }} Struk</h3>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                
                <div class="lg:col-span-2 bg-white p-6 rounded-3xl shadow-sm border border-gray-100">
                    <h3 class="text-lg font-bold text-gray-700 mb-4">📈 Trend Penjualan (7 Hari Terakhir)</h3>
                    <div class="relative h-72 w-full">
                        <canvas id="chartPenjualan"></canvas>
                    </div>
                </div>

                <div class="bg-white p-6 rounded-3xl shadow-sm border border-gray-100">
                    <h3 class="text-lg font-bold text-gray-700 mb-4">🛒 Transaksi Terakhir</h3>
                    <div class="space-y-4">
                        @forelse($transaksiTerbaru as $trx)
                        <div class="flex justify-between items-center p-3 hover:bg-gray-50 rounded-xl transition border border-gray-50">
                            <div>
                                <p class="font-bold text-sm text-gray-800">{{ $trx->invoice_number }}</p>
                                <p class="text-xs text-gray-400">{{ $trx->created_at->diffForHumans() }}</p>
                            </div>
                            <span class="font-bold text-green-600 text-sm">Rp {{ number_format($trx->total_price, 0, ',', '.') }}</span>
                        </div>
                        @empty
                        <p class="text-center text-sm text-gray-400 py-4">Belum ada transaksi</p>
                        @endforelse
                    </div>
                    <a href="{{ route('riwayat.index') }}" class="block text-center mt-4 text-sm text-blue-600 font-bold hover:underline">
                        Lihat Semua Riwayat &rarr;
                    </a>
                </div>

            </div>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const ctx = document.getElementById('chartPenjualan').getContext('2d');
        const chartPenjualan = new Chart(ctx, {
            type: 'line', // Bisa ganti 'bar' kalau mau bentuk batang
            data: {
                labels: {!! json_encode($tanggalChart) !!}, // Ambil tanggal dari PHP
                datasets: [{
                    label: 'Omset Harian (Rp)',
                    data: {!! json_encode($totalChart) !!}, // Ambil total dari PHP
                    borderColor: '#3b82f6', // Warna biru Tailwind
                    backgroundColor: 'rgba(59, 130, 246, 0.1)',
                    borderWidth: 3,
                    tension: 0.4, // Bikin garisnya melengkung halus
                    fill: true
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false } // Sembunyiin legend biar rapi
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return 'Rp ' + value.toLocaleString('id-ID'); // Format mata uang di sumbu Y
                            }
                        }
                    }
                }
            }
        });
    </script>
</x-app-layout>