<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Product;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
{
    return response()->json([
        'success' => true,
        'message' => 'Product list',
        'data' => Product::all() 
    ]);
}

/**
 * Store a newly created resource in storage.
 */
public function store(Request $request)
{
    $validated = $request->validate([
        'name' => 'required|min:3|max:100',
        'description' => 'nullable|max:255',
        'price' => 'required|numeric|min:1',
        'stock' => 'required|integer|min:0',
        'image' => 'nullable|image|mimes:jpg,jpeg,png|max:5050',
    ]);

    $product = Product::create($validated);

    return response()->json([
        'success' => true,
        'message' => 'Product created',
        'data' => $product
    ], 201);
}

    /**
     * Display the specified resource.
     */
/**
 * Display the specified resource.
 */
public function show($id)
{
    // Cari produk di database
    $product = Product::find($id);

    // Jika produk tidak ada
    if (!$product) {
        return response()->json([
            'success' => false,
            'message' => 'Product not found'
        ], 404);
    }

    // WAJIB return JSON, bukan View!
    return response()->json([
        'success' => true,
        'message' => 'Detail Produk',
        'data' => $product
    ]);
}

public function update(Request $request, $id)
{
    $product = Product::find($id);

    if (!$product) {
        return response()->json([
            'success' => false,
            'message' => 'Product not found'
        ], 404);
    }

    $product->update($request->all());

    return response()->json([
        'success' => true,
        'data' => $product
    ]);
}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
{
    $product = Product::find($id);

    if (!$product) {
        return response()->json([
            'success' => false,
            'message' => 'Product not found'
        ], 404);
    }

    $product->delete();

    return response()->json([
        'success' => true,
        'message' => 'Product deleted'
    ]);
}
}