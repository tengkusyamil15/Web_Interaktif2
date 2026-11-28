@extends('layouts.master')

@section('content')
    <h1>Daftar Produk Kami</h1>
    <hr>

    <a href="{{ route('products.add') }}" class="btn btn-primary mb-3">
        Tambah Data
    </a>

    @if (session('message'))
        <div class="alert alert-success">
            {{ session('message') }}
        </div>
    @endif

    <div class="card">
        <div class="card-header">
            Produk Kami
        </div>

        <div class="alert alert-primary m-3">
            <b>Nama Toko:</b> {{ $sName }} <br>
            <b>Alamat Toko:</b> {{ $sAddress }} <br>
            <b>Status Toko:</b> {{ $sStatus }}
        </div>

        <div class="card-body">
            <table class="table table-striped table-bordered align-middle">
                <thead>
                    <tr>
                        <th scope="col">No</th>
                        <th scope="col">Nama Produk</th>
                        <th scope="col">Stok</th>
                        <th scope="col">Harga</th>
                        <th scope="col">Deskripsi</th>
                        <th scope="col">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($products as $product)
                        <tr>
                            <td>
                                {{ ($products->currentPage() - 1) * $products->perPage()
                                    + $loop->iteration }}
                            </td>
                            <td>{{ $product->name_product }}</td>
                            <td>{{ $product->stock_product }}</td>
                            <td>
                                Rp {{ number_format($product->price_product, 0, ',', '.') }}
                            </td>
                            <td>{{ $product->description_product ?? '-' }}</td>
                            <td>
                                <button type="button"
                                    class="btn btn-danger btn-sm"
                                    data-bs-toggle="modal"
                                    data-bs-target="#hapus{{ $product->id_product }}">
                                    Hapus
                                </button>

                                <a href="{{ route('products.edit', $product->id_product) }}"
                                    class="btn btn-warning btn-sm">
                                    Edit
                                </a>

                                <a href="{{ route('products.show', $product->id_product) }}"
                                    class="btn btn-info btn-sm">
                                    Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center">
                                Belum ada produk.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <div>
                {{ $products->links('pagination::bootstrap-5') }}

                Halaman: {{ $products->currentPage() }} <br>
                Jumlah Data: {{ $products->total() }} <br>
                Data Per Halaman: {{ $products->perPage() }}
            </div>
        </div>
    </div>

    {{-- Modal konfirmasi hapus --}}
    @foreach ($products as $product)
        <div class="modal fade"
            id="hapus{{ $product->id_product }}"
            tabindex="-1"
            aria-labelledby="hapusLabel{{ $product->id_product }}"
            aria-hidden="true">

            <div class="modal-dialog">
                <form action="{{ route('products.destroy', $product->id_product) }}"
                    method="POST"
                    class="modal-content">

                    @csrf
                    @method('DELETE')

                    <div class="modal-header">
                        <h5 class="modal-title"
                            id="hapusLabel{{ $product->id_product }}">
                            Konfirmasi Hapus
                        </h5>
                        <button type="button"
                            class="btn-close"
                            data-bs-dismiss="modal"
                            aria-label="Tutup">
                        </button>
                    </div>

                    <div class="modal-body">
                        Apakah Anda yakin ingin menghapus produk
                        <b>{{ $product->name_product }}</b>?
                    </div>

                    <div class="modal-footer">
                        <button type="button"
                            class="btn btn-secondary"
                            data-bs-dismiss="modal">
                            Batal
                        </button>

                        <button type="submit" class="btn btn-danger">
                            Hapus Data
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endforeach
@endsection