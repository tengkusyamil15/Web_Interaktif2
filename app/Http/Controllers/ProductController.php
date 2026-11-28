<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(): View
    {
        $data = [
            'sName'    => 'Toko Terapan',
            'sAddress' => 'Jl. Telekomunikasi No. 1, Fakultas Ilmu Terapan',
            'sStatus'  => 'Buka',
            'products' => Product::orderBy('id_product', 'desc')->paginate(10),
        ];

        return view('pages.product.show', $data);
    }

    public function addProduct(): View
    {
        return view('pages.product.addProduct');
    }

    public function storeProduct(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name_product'        => ['required', 'string', 'min:4', 'max:20'],
            'stock_product'       => ['required', 'integer', 'min:0'],
            'price_product'       => ['required', 'integer', 'min:0'],
            'description_product' => ['required', 'string'],
        ], [
            'name_product.required'        => 'Nama produk harus diisi.',
            'name_product.min'             => 'Nama produk minimal 4 karakter.',
            'name_product.max'             => 'Nama produk tidak boleh lebih dari 20 karakter.',
            'stock_product.required'       => 'Stok produk harus diisi.',
            'stock_product.integer'        => 'Stok produk harus berupa angka.',
            'stock_product.min'            => 'Stok produk tidak boleh kurang dari 0.',
            'price_product.required'       => 'Harga produk harus diisi.',
            'price_product.integer'        => 'Harga produk harus berupa angka.',
            'price_product.min'            => 'Harga produk tidak boleh kurang dari 0.',
            'description_product.required' => 'Deskripsi produk harus diisi.',
        ]);

        Product::create([
            'name_product'        => $validated['name_product'],
            'stock_product'       => $validated['stock_product'],
            'price_product'       => $validated['price_product'],
            'description_product' => $validated['description_product'],
            'id_category'         => rand(1, 3),
        ]);

        return redirect()
            ->route('products.index')
            ->with('message', 'Data Berhasil Ditambahkan');
    }

    public function showProduct(int $id): View
    {
        $product = Product::findOrFail($id);

        return view('pages.product.detail', [
            'detail_produk' => $product,
        ]);
    }

    public function editProduct(int $id): View
    {
        $updated_produk = Product::findOrFail($id);

        return view('pages.product.editProduct', [
            'updated_produk' => $updated_produk,
        ]);
    }

    public function updateProduct(Request $request, int $id): RedirectResponse
    {
        $validated = $request->validate([
            'name_product'        => ['required', 'string', 'min:4', 'max:20'],
            'stock_product'       => ['required', 'integer', 'min:0'],
            'price_product'       => ['required', 'integer', 'min:0'],
            'description_product' => ['required', 'string'],
        ], [
            'name_product.required'        => 'Nama produk wajib diisi.',
            'name_product.min'             => 'Nama produk minimal 4 karakter.',
            'name_product.max'             => 'Nama produk maksimal 20 karakter.',
            'stock_product.required'       => 'Stok produk wajib diisi.',
            'stock_product.integer'        => 'Stok produk harus berupa angka.',
            'stock_product.min'            => 'Stok produk tidak boleh kurang dari 0.',
            'price_product.required'       => 'Harga produk wajib diisi.',
            'price_product.integer'        => 'Harga produk harus berupa angka.',
            'price_product.min'            => 'Harga produk tidak boleh kurang dari 0.',
            'description_product.required' => 'Deskripsi produk wajib diisi.',
        ]);

        $product = Product::findOrFail($id);

        $product->update([
            'name_product'        => $validated['name_product'],
            'stock_product'       => $validated['stock_product'],
            'price_product'       => $validated['price_product'],
            'description_product' => $validated['description_product'],
        ]);

        return redirect()
            ->route('products.index')
            ->with('message', 'Data Berhasil Diperbarui');
    }

    public function destroyProduct(int $id): RedirectResponse
    {
        $product = Product::findOrFail($id);
        $product->delete();

        return redirect()
            ->route('products.index')
            ->with('message', 'Data Berhasil Dihapus');
    }
}