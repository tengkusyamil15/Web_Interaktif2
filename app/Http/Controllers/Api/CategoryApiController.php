<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\CategoryProduct;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CategoryApiController extends Controller
{
    /**
     * Mengambil seluruh kategori produk.
     */
    public function index(): JsonResponse
    {
        $categories = CategoryProduct::orderBy('id_category', 'asc')->get();

        return response()->json([
            'success' => true,
            'message' => 'Daftar kategori produk berhasil diambil',
            'total_data' => $categories->count(),
            'data' => $categories,
        ], 200);
    }

    /**
     * Memvalidasi dan menyimpan kategori baru.
     */
    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'category_name' => 'required|string|min:3|max:50',
            'description' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi kategori produk gagal',
                'errors' => $validator->errors(),
            ], 422);
        }

        $category = CategoryProduct::create($validator->validated());

        return response()->json([
            'success' => true,
            'message' => 'Kategori produk berhasil ditambahkan',
            'data' => $category,
        ], 201);
    }

    /**
     * Mengambil detail kategori berdasarkan ID.
     */
    public function show(string $id): JsonResponse
    {
        $category = CategoryProduct::find($id);

        if (! $category) {
            return response()->json([
                'success' => false,
                'message' => 'Data kategori dengan ID '.$id.' tidak ditemukan',
                'data' => null,
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Detail kategori produk berhasil diambil',
            'data' => $category,
        ], 200);
    }

    /**
     * Memperbarui atribut kategori yang dikirim melalui request.
     */
    public function update(Request $request, string $id): JsonResponse
    {
        $category = CategoryProduct::find($id);

        if (! $category) {
            return response()->json([
                'success' => false,
                'message' => 'Data kategori dengan ID '.$id.' tidak ditemukan',
                'data' => null,
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'category_name' => 'sometimes|required|string|min:3|max:50',
            'description' => 'sometimes|required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi perubahan kategori gagal',
                'errors' => $validator->errors(),
            ], 422);
        }

        $category->update($validator->validated());

        return response()->json([
            'success' => true,
            'message' => 'Kategori produk berhasil diperbarui',
            'data' => $category,
        ], 200);
    }

    /**
     * Menghapus kategori yang tidak sedang digunakan oleh produk.
     */
    public function destroy(string $id): JsonResponse
    {
        $category = CategoryProduct::find($id);

        if (! $category) {
            return response()->json([
                'success' => false,
                'message' => 'Data kategori dengan ID '.$id.' tidak ditemukan',
                'data' => null,
            ], 404);
        }

        if (Product::where('id_category', $id)->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'Kategori "'.$category->category_name
                    .'" tidak dapat dihapus karena masih digunakan oleh produk',
            ], 422);
        }

        $categoryName = $category->category_name;
        $category->delete();

        return response()->json([
            'success' => true,
            'message' => 'Kategori "'.$categoryName.'" berhasil dihapus',
        ], 200);
    }
}
