<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Transaction;
use App\Models\Product;

class TransactionController extends Controller
{
    // 1. Menambahkan barang ke keranjang (Create)
    public function addToCart(Request $request)
    {
        // Cari produk untuk mendapatkan harga terbaru
        $product = Product::find($request->product_id);

        if (!$product) {
            return response()->json(['message' => 'Produk tidak ditemukan'], 404);
        }

        $transaction = Transaction::create([
            'user_id' => $request->user_id,
            'product_id' => $request->product_id,
            'qty' => $request->qty,
            'total_price' => $product->price * $request->qty,
            'status' => 'pending', // Status awal adalah pending (di keranjang)
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Berhasil masuk keranjang',
            'data'    => $transaction
        ], 201);
    }

    // 2. Menampilkan isi keranjang berdasarkan user_id (Read)
    public function getCart($user_id)
    {
        // Mengambil transaksi pending milik user tertentu beserta data produknya
        $cart = Transaction::with('product')
                            ->where('user_id', $user_id)
                            ->where('status', 'pending')
                            ->get();

        return response()->json([
            'success' => true,
            'data'    => $cart
        ]);
    }

    // 3. Menghapus satu item dari keranjang (Delete)
    public function removeFromCart($id)
    {
        $transaction = Transaction::find($id);
        
        if ($transaction) {
            $transaction->delete();
            return response()->json(['message' => 'Item berhasil dihapus']);
        }

        return response()->json(['message' => 'Item tidak ditemukan'], 404);
    }

    // 4. Proses Checkout: Update status dari pending ke success (Update)
    public function checkout(Request $request)
    {
        Transaction::where('user_id', $request->user_id)
                    ->where('status', 'pending')
                    ->update([
                        'status' => 'success',
                        'payment_method' => $request->payment_method
                    ]);

        return response()->json(['message' => 'Checkout berhasil, status diperbarui menjadi success!']);
    }
}