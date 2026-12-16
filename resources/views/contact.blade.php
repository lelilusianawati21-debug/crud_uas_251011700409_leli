@extends('layouts.app')

@section('title', 'Contact')

@section('content')
    <section class="bg-light py-5 border-bottom">
        <div class="container">
            <span class="badge text-bg-dark mb-2">Informasi & Bantuan</span>
            <h1 class="fw-bold mb-2">Hubungi Kami</h1>
            <p class="text-secondary mb-0">Silakan hubungi pihak hotel untuk pertanyaan reservasi, fasilitas, atau informasi lainnya.</p>
        </div>
    </section>

    <section class="py-5">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-5">
                    <div class="card shadow-sm border-0 h-100">
                        <div class="card-body p-4">
                            <h5 class="fw-bold mb-3">Kontak Hotel</h5>
                            <p class="small text-secondary mb-3">
                                <strong>Alamat:</strong><br>
                                Jl. Raya Serpong No. 123, Tangerang Selatan, Banten
                            </p>
                            <p class="small text-secondary mb-3">
                                <strong>Telepon / WhatsApp:</strong><br>
                                (021) 555-0199
                            </p>
                            <p class="small text-secondary mb-3">
                                <strong>Email:</strong><br>
                                info@grandlaylihotel-demo.test
                            </p>
                            <p class="small text-secondary mb-0">
                                <strong>Layanan Resepsionis:</strong><br>
                                Buka 24 Jam Setiap Hari
                            </p>
                        </div>
                    </div>
                </div>

                <div class="col-lg-7">
                    <div class="card shadow-sm border-0">
                        <div class="card-body p-4">
                            <h5 class="fw-bold mb-3">Kirim Pesan</h5>

                            @if (session('success'))
                                <div class="alert alert-success alert-dismissible fade show" role="alert">
                                    {{ session('success') }}
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            @endif

                            <form action="{{ route('contact.kirim') }}" method="POST">
                                @csrf
                                <div class="mb-3">
                                    <label for="nama" class="form-label">Nama Lengkap</label>
                                    <input type="text" name="nama" id="nama" value="{{ old('nama') }}" class="form-control @error('nama') is-invalid @enderror" placeholder="Masukkan nama Anda">
                                    @error('nama')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="email" class="form-label">Email</label>
                                    <input type="email" name="email" id="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" placeholder="nama@email.com">
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="pesan" class="form-label">Pesan</label>
                                    <textarea name="pesan" id="pesan" rows="4" class="form-control @error('pesan') is-invalid @enderror" placeholder="Tulis pertanyaan atau pesan Anda...">{{ old('pesan') }}</textarea>
                                    @error('pesan')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <button type="submit" class="btn btn-dark px-4">Kirim Pesan</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection