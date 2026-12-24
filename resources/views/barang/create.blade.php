<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Tambah Data Barang') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                
                <h3 class="text-lg font-bold mb-6 text-gray-700 border-b pb-2">Form Input Barang Baru</h3>

                <form action="/barang" method="POST" class="space-y-6">
                    @csrf
                    
                    <div class="bg-blue-50 p-4 rounded-lg border border-blue-100">
                        <label class="block text-blue-800 font-bold mb-2 text-lg">Kode Barang (SKU / Barcode) *</label>
                        <div class="flex flex-col md:flex-row gap-3">
                            <input type="text" name="sku" id="inputSKU" required placeholder="Ketik manual atau scan..." 
                                   class="flex-1 rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-200 text-xl p-3 font-mono">
                            
                            <button type="button" id="btnKamera" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 px-6 rounded-md shadow-md flex items-center justify-center gap-2 transition duration-300 whitespace-nowrap">
                                <span class="text-xl">📷</span> Buka Kamera
                            </button>
                        </div>
                        <p class="text-xs text-gray-500 mt-2">*Arahkan kamera ke barcode kemasan barang untuk otomatis mengisi kolom ini.</p>
                        
                        <div id="reader" class="mt-4 hidden rounded-xl overflow-hidden border-4 border-indigo-400 shadow-sm"></div>
                    </div>

                    <div>
                        <label class="block text-gray-700 font-bold mb-2">Nama Barang *</label>
                        <input type="text" name="nama_barang" required placeholder="Contoh: Chitato Rasa Sapi Panggang 68gr" 
                               class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-200 text-lg p-3">
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-gray-700 font-bold mb-2">Harga Jual (Rp) *</label>
                            <input type="number" name="harga" required placeholder="Contoh: 12500" 
                                   class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-200 text-lg p-3 text-right">
                        </div>
                        <div>
                            <label class="block text-gray-700 font-bold mb-2">Stok Awal *</label>
                            <input type="number" name="stok" required placeholder="Contoh: 24" 
                                   class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-200 text-lg p-3 text-center">
                        </div>
                    </div>

                    <div class="pt-6 mt-6 border-t border-gray-200">
                        <button type="submit" class="w-full bg-green-600 hover:bg-green-700 text-white font-bold py-4 px-4 rounded-xl shadow-lg text-lg flex justify-center items-center gap-2 transition duration-300 uppercase tracking-wide">
                            <span>💾</span> Simpan Data Barang
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://unpkg.com/html5-qrcode"></script>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const btnKamera = document.getElementById('btnKamera');
        const inputSKU = document.getElementById('inputSKU');
        
        const html5QrCode = new Html5Qrcode("reader");
        let isScanning = false;

        btnKamera.addEventListener('click', () => {
            if (!isScanning) {
                // Tampilkan div layar kamera
                document.getElementById('reader').classList.remove('hidden');
                btnKamera.innerHTML = '<span class="text-xl">⏳</span> Menyalakan...';

                html5QrCode.start(
                    { facingMode: "environment" },
                    { fps: 10, qrbox: { width: 250, height: 150 } }, // Kotak scan dibikin pipih horizontal
                    (decodedText) => {
                        // KETIKA BARCODE TERBACA:

                        // 1. Masukin hasil scan ke kotak input SKU
                        inputSKU.value = decodedText; 
                        
                        // 2. Bunyiin Bip
                        const audio = new Audio('https://assets.mixkit.co/sfx/preview/mixkit-software-interface-start-2574.mp3');
                        audio.play().catch(e => console.log(e));

                        // 3. Notif Sukses Kecil
                        Swal.fire({
                            toast: true,
                            position: 'top-end',
                            icon: 'success',
                            title: 'Barcode berhasil disalin!',
                            showConfirmButton: false,
                            timer: 1500
                        });

                        // 4. MATIKAN KAMERA OTOMATIS BIAR GAK SPAM
                        html5QrCode.stop().then(() => {
                            document.getElementById('reader').classList.add('hidden');
                            btnKamera.innerHTML = '<span class="text-xl">📷</span> Scan Ulang';
                            btnKamera.classList.replace('bg-red-600', 'bg-indigo-600');
                            btnKamera.classList.replace('hover:bg-red-700', 'hover:bg-indigo-700');
                            isScanning = false;
                        });
                    }
                ).then(() => {
                    // Merubah tombol jadi "Tutup Kamera" saat kamera aktif
                    btnKamera.innerHTML = '<span class="text-xl">❌</span> Tutup Kamera';
                    btnKamera.classList.replace('bg-indigo-600', 'bg-red-600');
                    btnKamera.classList.replace('hover:bg-indigo-700', 'hover:bg-red-700');
                    isScanning = true;
                }).catch(err => {
                    Swal.fire('Error', 'Gagal mengakses kamera.', 'error');
                    document.getElementById('reader').classList.add('hidden');
                    btnKamera.innerHTML = '<span class="text-xl">📷</span> Buka Kamera';
                });
            } else {
                // Matiin Kamera kalau ditekan "Tutup Kamera"
                html5QrCode.stop().then(() => {
                    document.getElementById('reader').classList.add('hidden');
                    btnKamera.innerHTML = '<span class="text-xl">📷</span> Buka Kamera';
                    btnKamera.classList.replace('bg-red-600', 'bg-indigo-600');
                    btnKamera.classList.replace('hover:bg-red-700', 'hover:bg-indigo-700');
                    isScanning = false;
                });
            }
        });
    });
    </script>
</x-app-layout>