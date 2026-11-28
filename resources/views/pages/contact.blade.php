@extends('layouts.master')

@section('content')
    <div class="text-center mb-4 mt-3">
        <h2>Hubungi Kami</h2>
        <p class="text-muted mb-0">Silakan hubungi kami jika Anda memiliki pertanyaan atau membutuhkan informasi.</p>
    </div>

    <div class="row g-4">
        <div class="col-lg-5">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Informasi Kontak</h5>
                </div>
                <div class="card-body">
                    <div class="mb-4">
                        <h6 class="text-primary">Alamat</h6>
                        <p class="mb-0 text-muted">Jl. Telekomunikasi No. 1, Fakultas Ilmu terapan</p>
                    </div>

                    <div class="mb-4">
                        <h6 class="text-primary">Email</h6>
                        <p class="mb-0 text-muted">telkom@fakultas.ac.id</p>
                    </div>

                    <div class="mb-4">
                        <h6 class="text-primary">Telepon</h6>
                        <p class="mb-0 text-muted">+62 812-3456-7890</p>
                    </div>

                    <div>
                        <h6 class="text-primary">Jam Operasional</h6>
                        <p class="mb-0 text-muted">Senin - Jumat, 08.00 - 16.00 WIB</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-7">
            <div class="card shadow-sm">
                <div class="card-header bg-light">
                    <h5 class="mb-0">Kirim Pesan</h5>
                </div>
                <div class="card-body">
                    <form>
                        <div class="mb-3">
                            <label for="name" class="form-label">Nama Lengkap</label>
                            <input type="text" class="form-control" id="name" placeholder="Masukkan nama Anda">
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" placeholder="nama@email.com">
                        </div>

                        <div class="mb-3">
                            <label for="subject" class="form-label">Subjek</label>
                            <input type="text" class="form-control" id="subject" placeholder="Judul pesan">
                        </div>

                        <div class="mb-3">
                            <label for="message" class="form-label">Pesan</label>
                            <textarea class="form-control" id="message" rows="5" placeholder="Tulis pesan Anda"></textarea>
                        </div>

                        <button type="submit" class="btn btn-primary">Kirim Pesan</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection