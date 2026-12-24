<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            📜 Riwayat Penjualan
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-100 border-b">
                            <th class="p-4 text-gray-600">No. Invoice</th>
                            <th class="p-4 text-gray-600">Waktu</th>
                            <th class="p-4 text-gray-600">Total Belanja</th>
                            <th class="p-4 text-gray-600 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($transactions as $trx)
                        <tr class="border-b hover:bg-gray-50 transition">
                            <td class="p-4 font-mono font-bold text-blue-600">{{ $trx->invoice_number }}</td>
                            <td class="p-4 text-gray-500">{{ $trx->created_at->format('d M Y, H:i') }}</td>
                            <td class="p-4 font-bold text-green-600">Rp {{ number_format($trx->total_price, 0, ',', '.') }}</td>
                            
                            <td class="p-4 text-center flex justify-center gap-2">
                                
                                <a href="/riwayat/detail/{{ $trx->invoice_number }}" 
                                   class="bg-blue-100 text-blue-700 hover:bg-blue-200 px-3 py-2 rounded-lg text-sm font-bold transition flex items-center gap-1">
                                    👁️ Detail
                                </a>

                                <a href="/kasir/nota/{{ $trx->invoice_number }}" target="_blank"
                                   class="bg-green-100 text-green-700 hover:bg-green-200 px-3 py-2 rounded-lg text-sm font-bold transition flex items-center gap-1">
                                    🖨️ Cetak
                                </a>

                                @if(auth()->check() && auth()->user()->role == 'admin')
                                    <button onclick="hapusRiwayat('{{ $trx->invoice_number }}')" 
                                            class="bg-red-100 text-red-700 hover:bg-red-200 px-3 py-2 rounded-lg text-sm font-bold transition flex items-center gap-1 shadow-sm">
                                        🗑️ Void
                                    </button>
                                @endif

                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="p-6 text-center text-gray-400 font-semibold italic">
                                Belum ada transaksi penjualan nih, bre.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>

            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        function hapusRiwayat(invoice) {
            Swal.fire({
                title: 'Yakin mau hapus/void?',
                text: "Transaksi " + invoice + " ini bakal dihapus permanen dan stok akan dikembalikan!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Ya, Void Transaksi!'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Nanti kita isi kodingan fetch API ke backend di sini
                    Swal.fire('Fitur Segera Datang', 'Nanti kita bikin route backend-nya bre!', 'info');
                }
            });
        }
    </script>
</x-app-layout>