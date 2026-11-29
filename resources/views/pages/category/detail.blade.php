@extends('layouts.master')

@section('content')
    <div class="card">
        <div class="card-header">Detail Kategori</div>
        <div class="card-body">
            <h5>{{ $category->category_name }}</h5>
            <p>{{ $category->description }}</p>
            <a href="{{ route('category.index') }}" class="btn btn-secondary">Kembali</a>
        </div>
    </div>
@endsection
