@extends('layouts.master')

@section('content')
    <div class="card">
        <div class="card-header">Edit Data Produk</div>
        <div class="card-body">
            <form action="{{ route('products.update', $updated_produk->id_product) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row">
                    <div class="col-sm-6">
                        <div class="mb-3">
                            <label class="form-label">Nama Produk</label>
                            <input type="text" name="name_product" class="form-control"
                                value="{{ old('name_product', $updated_produk->name_product) }}">
                            @error('name_product')
                                <div id="nameHelp" class="form-text text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-sm-3">
                        <div class="mb-3">
                            <label class="form-label">Stock Produk</label>
                            <input type="number" name="stock_product" class="form-control"
                                value="{{ old('stock_product', $updated_produk->stock_product) }}">
                            @error('stock_product')
                                <div id="stockHelp" class="form-text text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-sm-3">
                        <div class="mb-3">
                            <label class="form-label">Harga Produk</label>
                            <input type="number" name="price_product" class="form-control"
                                value="{{ old('price_product', $updated_produk->price_product) }}">
                            @error('price_product')
                                <div id="priceHelp" class="form-text text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-12">
                        <div class="mb-3">
                            <label class="form-label">Deskripsi Produk</label>
                            <textarea class="form-control" name="description_product"
                                rows="5">{{ old('description_product', $updated_produk->description_product) }}</textarea>
                            @error('description_product')
                                <div id="descHelp" class="form-text text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-sm-12 mt-3">
                        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                        <a href="{{ route('products.index') }}" class="btn btn-secondary">Batal</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection