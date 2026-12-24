<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Mesin Kasir POS') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                
                <div class="mb-8 bg-blue-50 p-6 rounded-lg border-2 border-blue-200 border-dashed">
                    <label class="block text-blue-800 font-bold mb-2 text-lg">🛒 Scan Barcode Barang Di Sini:</label>
                    
                    <div class="flex flex-col md:flex-row gap-4">
                        <input type="text" id="inputBarcode" autofocus placeholder="Arahkan kursor ke sini, lalu tembak barcode..." 
                               class="flex-1 text-xl p-4 border-blue-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200 transition">
                        
                        <button id="btnKamera" type="button" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-4 px-6 rounded-lg shadow-md transition duration-300 flex items-center justify-center gap-2 md:w-auto">
                            <span class="text-2xl">📷</span>
                            <span>Buka Kamera</span>
                        </button>
                    </div>

                    <p class="text-sm text-gray-500 mt-2">*Pastikan kursor kedip-kedip di dalam kotak di atas sebelum melakukan scan manual.</p>

                    <div id="reader" class="mt-4 hidden rounded-2xl overflow-hidden border-4 border-indigo-500 shadow-lg max-w-lg mx-auto"></div>
                </div>
                

                <h3 class="font-bold text-gray-700 text-lg mb-4">Daftar Belanjaan:</h3>
                <div class="border rounded-lg overflow-hidden">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gray-800 text-white">
                                <th class="p-3">Nama Barang</th>
                                <th class="p-3">Harga</th>
                                <th class="p-3 text-center">Qty</th>
                                <th class="p-3 text-right">Subtotal</th>
                                <th class="p-3 text-center">Aksi</th> 
                            </tr>
                        </thead>
                        <tbody id="keranjangTabel">
                            <tr id="barisKosong"><td colspan="5" class="p-4 text-center text-gray-400">Belum ada barang yang di-scan</td></tr>
                        </tbody>
                        <tfoot>
                            <tr class="bg-gray-200 font-bold text-xl">
                                <td colspan="3" class="p-4 text-right">GRAND TOTAL:</td>
                                <td class="p-4 text-right text-blue-700" id="teksTotal">Rp 0</td>
                                <td></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                <div class="mt-8 bg-gray-50 p-6 rounded-2xl border border-gray-200 shadow-inner">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 items-center">
                        <div class="space-y-4">
                            <div class="flex justify-between items-center">
                                <label class="text-gray-600 font-bold text-lg">Uang Pelanggan (Rp):</label>
                                <input type="number" id="inputUang" class="w-1/2 text-right text-xl font-bold border-gray-300 rounded-lg focus:ring-green-500 focus:border-green-500" placeholder="0">
                            </div>
                            <div class="flex justify-between items-center border-t border-dashed border-gray-300 pt-3">
                                <span class="text-gray-600 font-bold text-lg">Kembalian:</span>
                                <span id="teksKembalian" class="text-2xl font-black text-red-500">Rp 0</span>
                            </div>
                        </div>

                        <div class="flex justify-end">
                            <button id="btnBayar" type="button" class="inline-flex items-center bg-green-600 hover:bg-green-700 text-white font-bold py-4 px-8 rounded-xl shadow-lg transition duration-300 gap-3 w-full justify-center md:w-auto">
                                <span class="text-2xl">🖨️</span>
                                <span class="whitespace-nowrap uppercase tracking-wider">Bayar & Cetak Struk</span>
                            </button>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://unpkg.com/html5-qrcode"></script>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        // 1. Deklarasi Variabel
        const inputBarcode = document.getElementById('inputBarcode');
        const keranjangTabel = document.getElementById('keranjangTabel');
        const teksTotal = document.getElementById('teksTotal');
        const inputUang = document.getElementById('inputUang');
        const teksKembalian = document.getElementById('teksKembalian');
        const btnKamera = document.getElementById('btnKamera');
        let btnBayar = document.getElementById('btnBayar'); 
        
        let keranjang = {}; 
        let grandTotal = 0; 

        // ==========================================
        // 1. TAMBAHAN: DEKLARASI AUDIO LOKAL DI SINI
        // Kita taro di luar biar siap dipanggil kapan aja
        // ==========================================
        const suaraBip = new Audio('/audio/beep.mp3');

        // ==========================================
        // SISTEM LOCK SCANNER (ANTI-SPAM)
        // ==========================================
        const html5QrCode = new Html5Qrcode("reader");
        let isScanning = false;
        let isProcessing = false; // INI PENJAGANYA BRE

        // Fungsi pusat buat cek barang (pake async biar bisa nunggu/await)
        async function prosesCekBarang(sku) {
            if (!sku || isProcessing) return; // Kalau lagi sibuk, jangan tembus!
            
            isProcessing = true; // KUNCI PINTU

            try {
                const response = await fetch(`/kasir/cek-barang/${sku}`);
                const result = await response.json();

                if (result.status === 'success') {
                    let barang = result.data;
                    
                    // ==========================================
                    // 2. TAMBAHAN: MAININ AUDIO YANG UDAH DIDEKLARASI DI ATAS
                    // ==========================================
                    suaraBip.currentTime = 0; // Reset ke detik 0
                    suaraBip.play().catch(e => console.log("Gagal muter suara:", e));

                    if (keranjang[sku]) {
                        keranjang[sku].qty += 1; 
                    } else {
                        keranjang[sku] = {
                            id: barang.id,
                            nama: barang.nama_barang,
                            harga: parseInt(barang.harga),
                            qty: 1
                        };
                    }
                    renderKeranjang();
                    
                    // Kasih jeda 1 detik doang biar gak kedobelan scan
                    setTimeout(() => { isProcessing = false; }, 1000);

                } else {
                    // KALO ERROR: Program bakal BERHENTI di sini nungguin lo klik OK
                    await Swal.fire({
                        title: 'Tidak Ditemukan',
                        text: result.message,
                        icon: 'warning',
                        confirmButtonText: 'Lanjut Scan'
                    });
                    
                    // Baru buka kunci setelah tombol OK ditekan
                    isProcessing = false; 
                }
            } catch (error) {
                console.error(error);
                isProcessing = false;
            } finally {
                inputBarcode.value = ''; // Kosongkan input
            }
        }

        // Event Listener buat Scanner Kamera
        btnKamera.addEventListener('click', () => {
            
            // ==========================================
            // 3. TAMBAHAN: TRIK PANCINGAN BROWSER
            // Pas tombol dipencet, play audio super cepet lalu pause
            // ==========================================
            suaraBip.play().then(() => {
                suaraBip.pause();
                suaraBip.currentTime = 0;
            }).catch(e => console.log("Izin audio tertunda"));

            if (!isScanning) {
                document.getElementById('reader').classList.remove('hidden');
                btnKamera.innerHTML = '<span class="text-2xl">⏳</span><span>Menyalakan...</span>';

                html5QrCode.start(
                    { facingMode: "environment" },
                    { fps: 10, qrbox: { width: 250, height: 250 } },
                    (decodedText) => {
                        // Panggil fungsi pusat biar di-handle sistem kunci
                        prosesCekBarang(decodedText);
                    }
                ).then(() => {
                    btnKamera.innerHTML = '<span class="text-2xl">❌</span><span>Tutup Kamera</span>';
                    btnKamera.classList.replace('bg-indigo-600', 'bg-red-600');
                    isScanning = true;
                }).catch(err => {
                    Swal.fire('Error', 'Gagal akses kamera', 'error');
                });
            } else {
                html5QrCode.stop().then(() => {
                    document.getElementById('reader').classList.add('hidden');
                    btnKamera.innerHTML = '<span class="text-2xl">📷</span><span>Buka Kamera</span>';
                    btnKamera.classList.replace('bg-red-600', 'bg-indigo-600');
                    isScanning = false;
                });
            }
        });

        // Event Listener buat Input Manual (Enter)
        inputBarcode.addEventListener('keypress', function(event) {
            if (event.key === 'Enter') {
                event.preventDefault(); 
                prosesCekBarang(this.value.trim());
            }
        });

        // 2. Fungsi Hapus Item & Render Tabel (Tetap)
        window.hapusItem = function(sku) {
            Swal.fire({
                title: 'Yakin mau dihapus?',
                text: "Barang ini batal dibeli!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Ya, Hapus!'
            }).then((result) => {
                if (result.isConfirmed) {
                    delete keranjang[sku];
                    renderKeranjang();
                }
            });
        }

        function renderKeranjang() {
            keranjangTabel.innerHTML = ''; 
            grandTotal = 0;

            if (Object.keys(keranjang).length === 0) {
                keranjangTabel.innerHTML = '<tr id="barisKosong"><td colspan="5" class="p-4 text-center text-gray-400">Belum ada barang yang di-scan</td></tr>';
                teksTotal.innerHTML = 'Rp 0';
                hitungKembalian(); 
                return;
            }

            for (let sku in keranjang) {
                let item = keranjang[sku];
                let subtotal = item.harga * item.qty;
                grandTotal += subtotal;

                let baris = `
                    <tr class="border-b hover:bg-gray-50 transition">
                        <td class="p-3 font-semibold text-gray-800">${item.nama} <br><span class="text-xs text-gray-500">${sku}</span></td>
                        <td class="p-3 text-gray-600">Rp ${item.harga.toLocaleString('id-ID')}</td>
                        <td class="p-3 text-center font-bold text-lg">${item.qty}</td>
                        <td class="p-3 text-right font-bold text-green-600">Rp ${subtotal.toLocaleString('id-ID')}</td>
                        <td class="p-3 text-center">
                            <button onclick="hapusItem('${sku}')" class="text-red-500 hover:text-red-700 font-bold">🗑️</button>
                        </td>
                    </tr>
                `;
                keranjangTabel.insertAdjacentHTML('beforeend', baris);
            }
            teksTotal.innerHTML = `Rp ${grandTotal.toLocaleString('id-ID')}`;
            hitungKembalian(); 
        }

        function hitungKembalian() {
            let uang = parseInt(inputUang.value) || 0;
            let kembalian = uang - grandTotal;
            
            if (kembalian < 0 && grandTotal > 0) {
                teksKembalian.innerHTML = "Uang Kurang!";
                teksKembalian.classList.replace('text-green-500', 'text-red-500');
            } else {
                teksKembalian.innerHTML = `Rp ${kembalian.toLocaleString('id-ID')}`;
                teksKembalian.classList.replace('text-red-500', 'text-green-500');
            }
        }

        inputUang.addEventListener('input', hitungKembalian);

        // 4. Logika Tombol Bayar (Tetap)
        btnBayar.replaceWith(btnBayar.cloneNode(true));
        const btnBayarBaru = document.getElementById('btnBayar');

        btnBayarBaru.addEventListener('click', function() {
            if (Object.keys(keranjang).length === 0) {
                return Swal.fire('Eits!', 'Keranjang masih kosong, scan barang dulu bre!', 'warning');
            }

            let uang = parseInt(inputUang.value) || 0;
            if (uang < grandTotal) {
                return Swal.fire('Waduh!', 'Uang pelanggan masih kurang nih.', 'error');
            }

            Swal.fire({
                title: 'Proses Pembayaran?',
                text: `Kembalian: Rp ${(uang - grandTotal).toLocaleString('id-ID')}`,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#16a34a', 
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Ya, Bayar & Cetak!'
            }).then((result) => {
                if (result.isConfirmed) {
                    btnBayarBaru.disabled = true;
                    btnBayarBaru.innerHTML = "⏳ Memproses...";

                    fetch('/kasir/bayar', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({ 
                            items: keranjang,
                            uang_pelanggan: uang,
                            kembalian: (uang - grandTotal)
                        })
                    })
                    .then(response => response.json())
                    .then(result => {
                        if (result.status === 'success') {
                            Swal.fire({
                                title: 'Sukses!',
                                text: 'Transaksi berhasil disimpan.',
                                icon: 'success',
                                timer: 2000,
                                showConfirmButton: false
                            });
                            window.open('/kasir/nota/' + result.invoice, '_blank');
                            keranjang = {}; 
                            inputUang.value = '';
                            renderKeranjang();
                            btnBayarBaru.innerHTML = "✅ Selesai!";
                            setTimeout(() => {
                                btnBayarBaru.disabled = false;
                                btnBayarBaru.innerHTML = '<span>🖨️ Bayar & Cetak Struk</span>';
                            }, 2000);
                        } else {
                            Swal.fire('Gagal!', result.message, 'error');
                            btnBayarBaru.disabled = false;
                        }
                    })
                    .catch(error => {
                        Swal.fire('Error Sistem!', 'Terjadi kesalahan.', 'error');
                        btnBayarBaru.disabled = false;
                    });
                }
            });
        });
    });
    </script>
</x-app-layout>