<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TransactionDetail extends Model
{
    use HasFactory;

    protected $fillable = [
        'transaction_id',
        'barang_id',
        'qty',
        'price',
        'subtotal',
    ];

    public function barang()
    {
        return $this->belongsTo(Barang::class);
    }
}