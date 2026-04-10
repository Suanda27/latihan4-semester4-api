<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;

class ProductController extends Controller
{
    /**
     * Get All Products
     *
     * Endpoint ini digunakan untuk mengambil seluruh data produk
     * yang tersedia dalam database.
     */
    public function index()
    {
        $products = Product::all();

        return response()->json([
            'status' => true,
            'data' => $products
        ]);
    }

    /**
     * Get Product By ID
     *
     * Endpoint ini digunakan untuk mengambil detail satu produk
     * berdasarkan ID yang diberikan.
     */
    public function show($id)
    {
        $product = Product::findOrFail($id);

        return response()->json([
            'status' => true,
            'data' => $product
        ]);
    }

    /**
     * Create New Product
     *
     * Endpoint ini digunakan untuk menambahkan data produk baru ke dalam database.
     *
     * @bodyParam nama string required Nama produk
     * @bodyParam deskripsi string required Deskripsi produk
     * @bodyParam harga integer required Harga produk
     * @bodyParam foto string optional Nama file foto produk
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required',
            'deskripsi' => 'required',
            'harga' => 'required|numeric',
            'foto' => 'nullable'
        ]);

        $product = Product::create($validated);

        return response()->json([
            'status' => true,
            'message' => 'Product berhasil ditambahkan',
            'data' => $product
        ]);
    }

    /**
     * Update Product
     *
     * Endpoint ini digunakan untuk memperbarui data produk berdasarkan ID.
     *
     * @bodyParam nama string required Nama produk
     * @bodyParam deskripsi string required Deskripsi produk
     * @bodyParam harga integer required Harga produk
     * @bodyParam foto string optional Nama file foto produk
     */
    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $validated = $request->validate([
            'nama' => 'required',
            'deskripsi' => 'required',
            'harga' => 'required|numeric',
            'foto' => 'nullable'
        ]);

        $product->update($validated);

        return response()->json([
            'status' => true,
            'message' => 'Product berhasil diupdate',
            'data' => $product
        ]);
    }

    /**
     * Delete Product
     *
     * Endpoint ini digunakan untuk menghapus data produk berdasarkan ID.
     */
    public function destroy($id)
    {
        $product = Product::findOrFail($id);

        $product->delete();

        return response()->json([
            'status' => true,
            'message' => 'Product berhasil dihapus'
        ]);
    }
}