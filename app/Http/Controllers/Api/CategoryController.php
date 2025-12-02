<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    private $categories = [
        ['id' => 1, 'name' => 'Electronics', 'description' => 'Gadget dan perangkat elektronik', 'product_count' => 5],
        ['id' => 2, 'name' => 'Fashion', 'description' => 'Pakaian dan aksesoris', 'product_count' => 12],
        ['id' => 3, 'name' => 'Food', 'description' => 'Makanan dan minuman', 'product_count' => 8],
        ['id' => 4, 'name' => 'Books', 'description' => 'Buku dan majalah', 'product_count' => 20],
        ['id' => 5, 'name' => 'Sports', 'description' => 'Peralatan olahraga', 'product_count' => 15],
    ];

    public function index()
    {
        return response()->json([
            'status' => 'success',
            'data' => $this->categories
        ]);
    }

    public function show(string $id)
    {
        $category = collect($this->categories)->firstWhere('id', (int) $id);
        
        if (!$category) {
            return response()->json([
                'status' => 'error',
                'message' => 'Kategori tidak ditemukan'
            ], 404);
        }
        
        return response()->json([
            'status' => 'success',
            'data' => $category
        ]);
    }
}