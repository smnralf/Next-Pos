<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Barang;
class BarangController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $keyword = $request->search;
        $barangs = Barang::select('id', 'sku', 'nama_barang', 'harga', 'stok')
        ->when($keyword, function ($query) use ($keyword) {
            $query->where('nama_barang', 'like', "%{$keyword}%")->orWhere('sku', 'like', "%{$keyword}%");
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        // Kirim data yang udah dipotong-potong ke view
        return view('barang.index', compact('barangs'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('barang.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_barang'=>'required|string|max:255',
            'sku'=>'required|string|unique:barangs,sku',
            'harga'=>'required||min:0',
            'stok'=>'required|integer|min:0',
            ]);
            \App\Models\Barang::create($request->all());

            return redirect()->route('barang.index')->with('success', 'Barang berhasil di tambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $barang = \App\Models\Barang::findOrFail($id);
        return view('barang.edit', compact('barang'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'nama_barang' => 'required|string|max:255',
            'sku'=>'required|string|unique:barangs,sku,'.$id,
            'harga'=>'required|numeric|min:0',
            'stok'=>'required|integer|min:0',

        ]);
        $barang = \App\Models\Barang::findOrFail($id);
        $barang->update($request->all());
        return redirect()->route('barang.index')->with('success','Data barang berhasil diubah!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $barang = \App\Models\Barang::findOrFail($id);
        $barang->delete();
        return redirect()->route('barang.index')->with('success', 'Barang berhasil dipindah ke tempat sampah!');
    }
    public function kasir()
    {
        return view('kasir.index');
    }
    public function cekBarang($sku)
    {

        $barang = Barang::where('sku', $sku)->first();
        
        if ($barang) {
            // Kalau ketemu, balikin datanya dalam format JSON 
            return response()->json([
                'status' => 'success',
                'data' => $barang
            ]);
        } else {
            // Kalau nggak ketemu, kirim sinyal error
            return response()->json([
                'status' => 'error',
                'message' => 'Barang dengan barcode ' . $sku . ' tidak ditemukan di database!'
            ]);
        }
    }
    public function bayar(Request $request)
    {
        // LAPIS 1: Validasi Format Data 
        $request->validate([
            'items' => 'required|array',
            'uang_pelanggan' => 'required|numeric|min:0',
        ]);

        $items = $request->items;
        $totalPrice = 0;

        // LAPIS 2: Cek Ketersediaan Stok DULU SEBELUM DIBUAT TRANSAKSINYA
        foreach($items as $sku => $item) {
            $barang = \App\Models\Barang::find($item['id']);
            
            // Cek 2A: Barangnya beneran ada gak di database?
            if (!$barang) {
                return response()->json([
                    'status' => 'error', 
                    'message' => "Barang dengan SKU $sku tidak ditemukan!"
                ]);
            }

            // Cek 2B: Stoknya cukup gak? (Mencegah stok jadi minus)
            if ($barang->stok < $item['qty']) {
                return response()->json([
                    'status' => 'error', 
                    'message' => "Gagal! Stok {$barang->nama_barang} cuma sisa {$barang->stok}, tapi kasir masukin {$item['qty']}."
                ]);
            }

            // Kalau aman, itung total sementara pake HARGA DATABASE (Bukan harga dari front-end)
            $totalPrice += ($barang->harga * $item['qty']); 
        }

        // LAPIS 3: Cek Uang Pelanggan (Dari backend)
        if ($request->uang_pelanggan < $totalPrice) {
            return response()->json([
                'status' => 'error', 
                'message' => "Transaksi dibatalkan. Uang pelanggan kurang!"
            ]);
        }

        //Last test
        \DB::beginTransaction();
        try {
            // Simpan Header Transaksi
            $transaction = \App\Models\Transaction::create([
                'invoice_number' => 'INV-' . date('YmdHis'),
                'total_price' => $totalPrice,
                'accept_money' => $request->uang_pelanggan,
                'return_money' => $request->uang_pelanggan - $totalPrice,
            ]);

            // Simpan Detail & Potong Stok
            foreach ($items as $sku => $item) {
                $barang = \App\Models\Barang::find($item['id']);
                
                \App\Models\TransactionDetail::create([
                    'transaction_id' => $transaction->id,
                    'barang_id' => $barang->id,
                    'qty' => $item['qty'],
                    'price' => $barang->harga,
                    'subtotal' => $barang->harga * $item['qty'],
                ]);

                // Potong Stok
                $barang->stok -= $item['qty'];
                $barang->save();
            }

            \DB::commit();
            return response()->json(['status' => 'success', 'invoice' => $transaction->invoice_number]);

        } catch (\Exception $e) {
            \DB::rollback(); // Kalau ada error di tengah jalan, batalin semua (uang gak masuk, stok balik lagi)
            return response()->json(['status' => 'error', 'message' => 'Terjadi kesalahan sistem: ' . $e->getMessage()]);
        }
    }
       // FUNGSI BUAT HALAMAN RIWAYAT
    public function riwayat()
    {
        // Ambil semua transaksi, urutin dari yang terbaru
        $transactions = \App\Models\Transaction::with('details.barang')->latest()->get();
        
        return view('riwayat.index', compact('transactions'));
    }
    public function detail($invoice)
    {
         // 1. Cari data transaksi utama berdasarkan nomor invoice
        // (Pake firstOrFail biar kalau iseng masukin URL ngasal, otomatis 404)
        $transaction = \App\Models\Transaction::where('invoice_number', $invoice)->firstOrFail();

        // 2. Cari barang-barang apa aja yang dibeli di invoice tersebut
        // Asumsi: Lo punya relasi detail_transaksi di model, atau kita query manual aja biar gampang
        $details = \App\Models\TransactionDetail::where('transaction_id', $transaction->id)->get();

    // 3. Lempar datanya ke file tampilan (view)
    return view('riwayat.detail', compact('transaction', 'details'));
}

   public function laporan()
    {
        // Ringkasan Atas
        $hariIni = \App\Models\Transaction::whereDate('created_at', date('Y-m-d'))->sum('total_price');
        $bulanIni = \App\Models\Transaction::whereMonth('created_at', date('m'))->sum('total_price');
        $totalTransaksi = \App\Models\Transaction::count();

        // Siapin Data buat Grafik (7 Hari Terakhir)
        $tanggalChart = [];
        $totalChart = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = \Carbon\Carbon::today()->subDays($i)->format('Y-m-d');
            $tanggalChart[] = \Carbon\Carbon::parse($date)->format('d M'); // Format: 01 Apr
            $totalChart[] = \App\Models\Transaction::whereDate('created_at', $date)->sum('total_price');
        }

        // 5 Transaksi Terakhir buat diintip di dashboard
        $transaksiTerbaru = \App\Models\Transaction::latest()->take(5)->get();

        return view('laporan.index', compact(
            'hariIni', 'bulanIni', 'totalTransaksi', 
            'tanggalChart', 'totalChart', 'transaksiTerbaru'
        ));
    }
    public function nota($invoice)
        {
            // Cari transaksi berdasarkan nomor invoice
            $transaction = \App\Models\Transaction::where('invoice_number', $invoice)->with('details.barang')->firstOrFail();
            
            return view('kasir.nota', compact('transaction'));
        }
}
