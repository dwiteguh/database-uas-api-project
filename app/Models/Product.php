<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Product extends Model
{
    use HasFactory;

    protected $table = 'products';
    protected $primaryKey = 'id';
    protected $fillable = [
        'name', 'description', 'price', 
        'image', 'stock', 'created_at', 'updated_at'
    ];

    /**
     * Relasi ke Model Transaction
     * Satu produk bisa ada di banyak transaksi (keranjang)
     */
    public function transactions()
    {
        return $this->hasMany(Transaction::class, 'product_id');
    }
}