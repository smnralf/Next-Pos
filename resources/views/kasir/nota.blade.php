<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nota: {{ $transaction->invoice_number }}</title>
    <style>
        /* Ukuran standar printer thermal 58mm */
        body { font-family: 'Courier New', Courier, monospace; width: 58mm; margin: 0 auto; font-size: 12px; color: #000; }
        .center { text-align: center; }
        .right { text-align: right; }
        .bold { font-weight: bold; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        td { padding: 2px 0; vertical-align: top; }
        .garis { border-bottom: 1px dashed #000; margin: 8px 0; }
        
        /* Hilangkan elemen yang gak penting pas di-print */
        @media print {
            body { width: 100%; margin: 0; }
            @page { margin: 0; }
        }
    </style>
</head>
<body onload="window.print()"> <div class="center bold" style="font-size: 14px;">
        TOKO KLONTONG SULTAN<br>
        <span style="font-size: 10px; font-weight: normal;">Jl. Koding Bersama No. 99, JKT<br>Telp: 0812-3456-7890</span>
    </div>
    
    <div class="garis"></div>
    
    <table style="font-size: 10px;">
        <tr>
            <td>No</td>
            <td>: {{ $transaction->invoice_number }}</td>
        </tr>
        <tr>
            <td>Waktu</td>
            <td>: {{ $transaction->created_at->format('d/m/Y H:i') }}</td>
        </tr>
        <tr>
            <td>Kasir</td>
            <td>: {{ Auth::user()->name }}</td>
        </tr>
    </table>

    <div class="garis"></div>

    <table>
        @foreach($transaction->details as $item)
        <tr>
            <td colspan="3" class="bold">{{ $item->barang->nama_barang }}</td>
        </tr>
        <tr>
            <td>{{ $item->qty }} x</td>
            <td>{{ number_format($item->price, 0, ',', '.') }}</td>
            <td class="right">{{ number_format($item->subtotal, 0, ',', '.') }}</td>
        </tr>
        @endforeach
    </table>

    <div class="garis"></div>

    <table>
        <tr class="bold">
            <td>TOTAL</td>
            <td class="right">Rp {{ number_format($transaction->total_price, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td>TUNAI</td>
            <td class="right">Rp {{ number_format($transaction->accept_money, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td>KEMBALI</td>
            <td class="right">Rp {{ number_format($transaction->return_money, 0, ',', '.') }}</td>
        </tr>
    </table>

    <div class="garis"></div>
    
    <div class="center" style="font-size: 10px; margin-top: 10px;">
        Terima Kasih Atas Kunjungan Anda!<br>
        Semoga pelayanan kami<br>memuaskan.
    </div>

</body>
</html>