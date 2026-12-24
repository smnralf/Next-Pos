<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Manajemen Stok Barang') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    
                    <div class="mb-6 flex flex-col md:flex-row justify-between items-center gap-4">
                        
                        <a href="{{ route('barang.create') }}" class="bg-blue-600 hover:bg-blue-800 text-white font-bold py-2.5 px-4 rounded-md transition duration-300 w-full md:w-auto text-center shadow-sm">
                            + Tambah Barang Baru
                        </a>

                        <form action="{{ route('barang.index') }}" method="GET" class="flex w-full md:w-1/2 gap-2">
                            
                            <input type="text" name="search" value="{{ request('search') }}" 
                                   placeholder="🔍 Cari nama barang atau SKU..." 
                                   class="flex-1 border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-200 transition"
                                   autofocus>
                            
                            <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold px-4 py-2.5 rounded-md transition shadow">
                                Cari
                            </button>

                            @if(request('search'))
                                <a href="{{ route('barang.index') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-700 font-semibold px-4 py-2.5 rounded-md transition shadow-sm text-center flex items-center justify-center">
                                    ✖️
                                </a>
                            @endif

                        </form>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="table-auto w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-gray-100">
                                    <th class="border-b-2 border-gray-200 px-4 py-3 font-semibold text-gray-600">No</th>
                                    <th class="border-b-2 border-gray-200 px-4 py-3 font-semibold text-gray-600">Nama Barang</th>
                                    <th class="border-b-2 border-gray-200 px-4 py-3 font-semibold text-gray-600">SKU</th>
                                    <th class="border-b-2 border-gray-200 px-4 py-3 font-semibold text-gray-600">Harga</th>
                                    <th class="border-b-2 border-gray-200 px-4 py-3 font-semibold text-gray-600">Stok</th>
                                    <th class="border-b-2 border-gray-200 px-4 py-3 font-semibold text-gray-600 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($barangs as $item)
                                <tr class="hover:bg-gray-50">
                                    <td class="border-b border-gray-200 px-4 py-3">
                                        {{ ($barangs->currentPage() - 1) * $barangs->perPage() + $loop->iteration }}
                                    </td>
                                    <td class="border-b border-gray-200 px-4 py-3 font-medium">
                                        {{ $item->nama_barang }}
                                        @if(request('search'))
                                            <span class="text-xs text-indigo-500 block">Sesuai pencarian</span>
                                        @endif
                                    </td>
                                    <td class="border-b border-gray-200 px-4 py-3 text-gray-500">{{ $item->sku }}</td>
                                    <td class="border-b border-gray-200 px-4 py-3">Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
                                    <td class="border-b border-gray-200 px-4 py-3">{{ $item->stok }}</td>
                                    <td class="border-b border-gray-200 px-4 py-3 text-center">
                                        <a href="{{ route('barang.edit', $item->id) }}" class="bg-yellow-100 text-yellow-600 hover:bg-yellow-200 px-3 py-1 rounded-md text-sm font-semibold transition inline-block mr-2">
                                            Edit
                                        </a>
                                        <form action="{{ route('barang.destroy', $item->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Yakin mau hapus barang ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="bg-red-100 text-red-600 hover:bg-red-200 px-3 py-1 rounded-md text-sm font-semibold transition">
                                                Hapus
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="border-b border-gray-200 px-4 py-8 text-center text-red-500 font-medium">
                                        @if(request('search'))
                                            Barang "{{ request('search') }}" nggak ketemu nih, bre! 😅
                                        @else
                                            Wah, data barang masih kosong nih! Yuk tambah data baru.
                                        @endif
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-6">
                        {{ $barangs->links() }}
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>