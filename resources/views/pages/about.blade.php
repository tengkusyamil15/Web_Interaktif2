@extends('layouts.master')

@section('content')
<h2 class="text-center mt-4 mb-3">Halo, Selamat Datang, {{ $Nama }}!</h2>

<div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow mt-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Halaman About</h5>
                </div>
                <div class="card-body">
                    <table class="table table-borderless">
                        <tr>
                            <th width="30%" class="text-muted">Nama</th>
                            <td>: {{ $Nama }}</td>
                        </tr>
                        <tr>
                            <th width="30%" class="text-muted">NIM</th>
                            <td>: {{ $Nim }}</td>
                        </tr>
                        <tr>
                            <th width="30%" class="text-muted">Prodi</th>
                            <td>: {{ $Prodi }}</td>
                        <tr>
                            <th width="30%" class="text-muted">Kelas</th>
                            <td>: {{ $Kelas }}</td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection