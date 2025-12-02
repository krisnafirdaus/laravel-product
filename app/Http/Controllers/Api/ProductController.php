<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    // Data dummy (simulasi database)
    private $products = [
        ['id' => 1, 'name' => 'Laptop Gaming', 'price' => 15000000, 'stock' => 10, 'category' => 'Electronics'],
        ['id' => 2, 'name' => 'Mouse Wireless', 'price' => 250000, 'stock' => 50, 'category' => 'Electronics'],
        ['id' => 3, 'name' => 'Keyboard Mechanical', 'price' => 1200000, 'stock' => 25, 'category' => 'Electronics'],
        ['id' => 4, 'name' => 'Monitor 24 inch', 'price' => 3500000, 'stock' => 15, 'category' => 'Electronics'],
        ['id' => 5, 'name' => 'Headset Gaming', 'price' => 800000, 'stock' => 30, 'category' => 'Electronics'],
    ];

    /**
     * GET /api/v1/products
     * Menampilkan semua produk dengan filter opsional
     */
    public function index(Request $request)
    {
        $data = $this->products;
        
        // Filter by category (optional)
        if ($request->has('category')) {
            $data = array_filter($data, function($product) use ($request) {
                return strtolower($product['category']) === strtolower($request->category);
            });
        }
        
        // Filter by min_price (optional)
        if ($request->has('min_price')) {
            $data = array_filter($data, function($product) use ($request) {
                return $product['price'] >= $request->min_price;
            });
        }
        
        // Filter by max_price (optional)
        if ($request->has('max_price')) {
            $data = array_filter($data, function($product) use ($request) {
                return $product['price'] <= $request->max_price;
            });
        }
        
        return response()->json([
            'status' => 'success',
            'message' => 'Data produk berhasil diambil',
            'total' => count($data),
            'data' => array_values($data)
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
        
        // Simulasi create (dalam real app, simpan ke database)
        $newProduct = array_merge(['id' => 6], $validated);
        
        return response()->json([
            'status' => 'success',
            'message' => 'Produk berhasil ditambahkan',
            'data' => $newProduct
        ], 201);
    }

    /**
     * GET /api/v1/products/{id}
     * Menampilkan detail satu produk
     */
    public function show(string $id)
    {
        $product = collect($this->products)->firstWhere('id', (int) $id);
        
        if (!$product) {
            return response()->json([
                'status' => 'error',
                'message' => 'Produk tidak ditemukan'
            ], 404);
        }
        
        // Tambahkan info tambahan
        $product['formatted_price'] = 'Rp ' . number_format($product['price'], 0, ',', '.');
        $product['availability'] = $product['stock'] > 0 ? 'In Stock' : 'Out of Stock';
        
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
        $product = collect($this->products)->firstWhere('id', (int) $id);
        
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
        
        // Simulasi update
        $updatedProduct = array_merge($product, $validated);
        
        return response()->json([
            'status' => 'success',
            'message' => 'Produk berhasil diupdate',
            'data' => $updatedProduct
        ]);
    }

    /**
     * DELETE /api/v1/products/{id}
     * Hapus produk
     */
    public function destroy(string $id)
    {
        $product = collect($this->products)->firstWhere('id', (int) $id);
        
        if (!$product) {
            return response()->json([
                'status' => 'error',
                'message' => 'Produk tidak ditemukan'
            ], 404);
        }
        
        return response()->json([
            'status' => 'success',
            'message' => 'Produk berhasil dihapus',
            'deleted_id' => $id
        ]);
    }
}