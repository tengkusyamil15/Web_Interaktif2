<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ProductApiController extends Controller
{
    /**
     * Mengambil seluruh produk beserta kategorinya.
     */
    public function index(): JsonResponse
    {
        $products = Product::with('category')
            ->orderBy('id_product', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'Daftar data produk berhasil diambil',
            'total_data' => $products->count(),
            'data' => ProductResource::collection($products),
        ], 200);
    }

    /**
     * Memvalidasi dan menyimpan produk baru.
     */
    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'name_product' => 'required|string|min:4|max:50',
            'stock_product' => 'required|integer|min:0',
            'price_product' => 'required|integer|min:0',
            'description_product' => 'required|string',
            'id_category' => 'required|integer|exists:category_product,id_category',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi data produk gagal',
                'errors' => $validator->errors(),
            ], 422);
        }

        $product = Product::create($validator->validated());
        $product->load('category');

        return response()->json([
            'success' => true,
            'message' => 'Data produk berhasil ditambahkan',
            'data' => new ProductResource($product),
        ], 201);
    }

    /**
     * Mengambil detail produk berdasarkan ID.
     */
    public function show(string $id): JsonResponse
    {
        $product = Product::with('category')->find($id);

        if (! $product) {
            return response()->json([
                'success' => false,
                'message' => 'Data produk dengan ID '.$id.' tidak ditemukan',
                'data' => null,
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Detail data produk berhasil diambil',
            'data' => new ProductResource($product),
        ], 200);
    }

    /**
     * Memperbarui atribut produk yang dikirim melalui request.
     */
    public function update(Request $request, string $id): JsonResponse
    {
        $product = Product::find($id);

        if (! $product) {
            return response()->json([
                'success' => false,
                'message' => 'Data produk dengan ID '.$id.' tidak ditemukan',
                'data' => null,
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'name_product' => 'sometimes|required|string|min:4|max:50',
            'stock_product' => 'sometimes|required|integer|min:0',
            'price_product' => 'sometimes|required|integer|min:0',
            'description_product' => 'sometimes|required|string',
            'id_category' => 'sometimes|required|integer|exists:category_product,id_category',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi perubahan data produk gagal',
                'errors' => $validator->errors(),
            ], 422);
        }

        $product->update($validator->validated());
        $product->load('category');

        return response()->json([
            'success' => true,
            'message' => 'Data produk berhasil diperbarui',
            'data' => new ProductResource($product),
        ], 200);
    }

    /**
     * Menghapus produk berdasarkan ID.
     */
    public function destroy(string $id): JsonResponse
    {
        $product = Product::find($id);

        if (! $product) {
            return response()->json([
                'success' => false,
                'message' => 'Data produk dengan ID '.$id.' tidak ditemukan',
                'data' => null,
            ], 404);
        }

        $productName = $product->name_product;
        $product->delete();

        return response()->json([
            'success' => true,
            'message' => 'Produk "'.$productName.'" berhasil dihapus',
        ], 200);
    }
}
