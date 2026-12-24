<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                🔍 Detail Transaksi
            </h2>
            <a href="/riwayat" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg font-bold transition text-sm">
                ⬅️ Kembali
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-lg sm:rounded-2xl p-8 border border-gray-100">
                
                <div class="border-b-2 border-dashed border-gray-200 pb-6 mb-6 flex justify-between items-start">
                    <div>
                        <h3 class="text-gray-400 font-bold text-sm uppercase tracking-wider mb-1">Nomor Invoice</h3>
                        <p class="text-2xl font-mono font-black text-indigo-600">{{ $transaction->invoice_number }}</p>
                    </div>
                    <div class="text-right">
                        <h3 class="text-gray-400 font-bold text-sm uppercase tracking-wider mb-1">Tanggal & Waktu</h3>
                        <p class="text-lg font-semibold text-gray-700">{{ $transaction->created_at->format('d M Y, H:i') }}</p>
                    </div>
                </div>

                <div class="overflow-hidden rounded-xl border border-gray-200">
                    <table class="w-full text-left border-collapse">
                        <thead class="bg-gray-800 text-white">
                            <tr>
                                <th class="p-4 font-semibold text-sm">Nama Barang</th>
                                <th class="p-4 font-semibold text-sm">Harga Satuan</th>
                                <th class="p-4 font-semibold text-sm text-center">Qty</th>
                                <th class="p-4 font-semibold text-sm text-right">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @foreach($details as $item)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="p-4 text-gray-800 font-medium">
                                    {{ $item->barang->nama_barang ?? 'Barang (ID: '.$item->barang_id.')' }}
                                </td>
                                <td class="p-4 text-gray-600">Rp {{ number_format($item->harga_satuan, 0, ',', '.') }}</td>
                                <td class="p-4 text-center font-bold text-lg text-gray-700">{{ $item->qty }}</td>
                                <td class="p-4 text-right font-bold text-indigo-600">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot class="bg-gray-100">
                            <tr>
                                <td colspan="3" class="p-4 text-right font-black text-gray-600">TOTAL BELANJA :</td>
                                <td class="p-4 text-right font-black text-2xl text-green-600">Rp {{ number_format($transaction->total_price, 0, ',', '.') }}</td>
                            </tr>
                            <tr>
                                <td colspan="3" class="p-4 text-right font-bold text-gray-500">UANG PELANGGAN :</td>
                                <td class="p-4 text-right font-bold text-gray-700">Rp {{ number_format($transaction->uang_pelanggan, 0, ',', '.') }}</td>
                            </tr>
                            <tr>
                                <td colspan="3" class="p-4 text-right font-bold text-gray-500">KEMBALIAN :</td>
                                <td class="p-4 text-right font-bold text-red-500">Rp {{ number_format($transaction->kembalian, 0, ',', '.') }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                <div class="mt-8 flex justify-end">
                    <a href="/kasir/nota/{{ $transaction->invoice_number }}" target="_blank" class="bg-green-500 hover:bg-green-600 text-black font-bold py-3 px-6 rounded-xl shadow-lg transition flex items-center gap-2">
                        🖨️ Cetak Ulang Struk
                    </a>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>