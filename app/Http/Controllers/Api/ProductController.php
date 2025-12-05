<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;

class ProductController extends Controller
{
    /**
     * GET /api/v1/products
     * Menampilkan semua produk dengan filter opsional
     */
    public function index(Request $request)
    {
        $query = Product::query();
        
        // Filter by category (optional)
        if ($request->has('category')) {
            $query->where('category', $request->category);
        }
        
        // Filter by min_price (optional)
        if ($request->has('min_price')) {
            $query->where('price', '>=', $request->min_price);
        }
        
        // Filter by max_price (optional)
        if ($request->has('max_price')) {
            $query->where('price', '<=', $request->max_price);
        }
        
        $products = $query->get();
        
        return response()->json([
            'status' => 'success',
            'message' => 'Data produk berhasil diambil',
            'total' => $products->count(),
            'data' => $products
        ]);
    }

    /**
     * POST /api/v1/products
     * Menyimpan produk baru dengan validasi
     */
    public function store(Request $request)
    {
        // Validasi input
        $validated = $request->validate([
            'name' => 'required|string|min:3|max:100',
            'price' => 'required|integer|min:1000',
            'stock' => 'required|integer|min:0',
            'category' => 'required|string|in:Electronics,Fashion,Food,Books,Sports',
            'description' => 'nullable|string|max:500'
        ]);
        
        // Simpan ke database
        $product = Product::create($validated);
        
        return response()->json([
            'status' => 'success',
            'message' => 'Produk berhasil ditambahkan',
            'data' => $product
        ], 201);
    }

    /**
     * GET /api/v1/products/{id}
     * Menampilkan detail satu produk
     */
    public function show(string $id)
    {
        $product = Product::find($id);
        
        if (!$product) {
            return response()->json([
                'status' => 'error',
                'message' => 'Produk tidak ditemukan'
            ], 404);
        }
        
        // Tambahkan info tambahan
        $product->formatted_price = 'Rp ' . number_format($product->price, 0, ',', '.');
        $product->availability = $product->stock > 0 ? 'In Stock' : 'Out of Stock';
        
        return response()->json([
            'status' => 'success',
            'data' => $product
        ]);
    }

    /**
     * PUT /api/v1/products/{id}
     * Update produk
     */
    public function update(Request $request, string $id)
    {
        $product = Product::find($id);
        
        if (!$product) {
            return response()->json([
                'status' => 'error',
                'message' => 'Produk tidak ditemukan'
            ], 404);
        }
        
        $validated = $request->validate([
            'name' => 'sometimes|string|min:3|max:100',
            'price' => 'sometimes|integer|min:1000',
            'stock' => 'sometimes|integer|min:0',
            'category' => 'sometimes|string|in:Electronics,Fashion,Food,Books,Sports'
        ]);
        
        $product->update($validated);
        
        return response()->json([
            'status' => 'success',
            'message' => 'Produk berhasil diupdate',
            'data' => $product
        ]);
    }

    /**
     * DELETE /api/v1/products/{id}
     * Hapus produk
     */
    public function destroy(string $id)
    {
        $product = Product::find($id);
        
        if (!$product) {
            return response()->json([
                'status' => 'error',
                'message' => 'Produk tidak ditemukan'
            ], 404);
        }
        
        $product->delete();
        
        return response()->json([
            'status' => 'success',
            'message' => 'Produk berhasil dihapus',
            'deleted_id' => $id
        ]);
    }
}