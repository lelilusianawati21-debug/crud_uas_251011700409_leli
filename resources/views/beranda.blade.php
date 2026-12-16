@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
    {{-- Hero Section --}}
    <section class="bg-light py-5 border-bottom">
        <div class="container py-3">
            <div class="row align-items-center g-4">
                <div class="col-lg-7">
                    <span class="badge text-bg-dark mb-2">Selamat Datang</span>
                    <h1 class="display-5 fw-bold mb-3">Kenyamanan Menginap Terbaik di Grand Layli Hotel</h1>
                    <p class="lead text-secondary mb-4">
                        Temukan pilihan kamar hotel yang nyaman dengan fasilitas lengkap, harga transparan per malam, serta pelayanan ramah.
                    </p>
                    <a href="#daftar-kamar" class="btn btn-dark px-4 py-2">Lihat Kamar</a>
                    <a href="{{ route('contact') }}" class="btn btn-outline-dark px-4 py-2 ms-2">Hubungi Kami</a>
                </div>
                <div class="col-lg-5">
                    <div class="p-4 bg-white rounded-3 shadow-sm border">
                        <h5 class="fw-bold mb-2">Informasi Menginap</h5>
                        <p class="text-secondary small mb-2">Check-in mulai pukul 14.00 WIB & Check-out hingga pukul 12.00 WIB.</p>
                        <p class="text-secondary small mb-0">Data kamar di bawah ini terhubung langsung dengan database aplikasi.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Daftar Kamar --}}
    <section id="daftar-kamar" class="py-5">
        <div class="container">
            <div class="mb-4">
                <h2 class="fw-bold mb-1">Pilihan Kamar Hotel</h2>
                <p class="text-secondary mb-0">Daftar kamar tersedia dan informasi lengkap per unit.</p>
            </div>

            @if ($kamars->isEmpty())
                <div class="alert alert-info" role="alert">
                    Belum ada data kamar yang ditambahkan. Silakan login sebagai admin untuk menambah data kamar.
                </div>
            @else
                <div class="row g-4">
                    @foreach ($kamars as $kamar)
                        @php
                            $gambarPath = null;

                            if ($kamar->gambar && file_exists(public_path($kamar->gambar))) {
                                $gambarPath = $kamar->gambar;
                            } else {
                                $tipeLower = strtolower(trim($kamar->tipe_kamar));
                                $kandidatNama = match (true) {
                                    str_contains($tipeLower, 'family') => ['family room'],
                                    str_contains($tipeLower, 'deluxe') => ['deluxe room'],
                                    str_contains($tipeLower, 'standar') || str_contains($tipeLower, 'standard') => ['standar room', 'standard room'],
                                    default => [$tipeLower],
                                };
                                $ekstensi = ['jpg', 'jpeg', 'png', 'webp'];

                                foreach ($kandidatNama as $nama) {
                                    foreach ($ekstensi as $ext) {
                                        $cek = "images/{$nama}.{$ext}";
                                        if (file_exists(public_path($cek))) {
                                            $gambarPath = $cek;
                                            break 2;
                                        }
                                    }
                                }
                            }
                        @endphp

                        <div class="col-md-6 col-lg-4">
                            <div class="card h-100 shadow-sm border-0">
                                @if ($gambarPath)
                                    <img src="{{ asset($gambarPath) }}" class="card-img-top" alt="{{ $kamar->tipe_kamar }}" style="height: 210px; object-fit: cover;">
                                @else
                                    <div class="bg-secondary-subtle text-secondary d-flex align-items-center justify-content-center" style="height: 210px;">
                                        <span>Tidak Ada Gambar</span>
                                    </div>
                                @endif

                                <div class="card-body d-flex flex-column">
                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                        <span class="badge text-bg-secondary">{{ $kamar->id_kamar }}</span>
                                        <span class="badge {{ $kamar->status === 'Tersedia' ? 'text-bg-success' : 'text-bg-warning' }}">
                                            {{ $kamar->status }}
                                        </span>
                                    </div>

                                    <h5 class="card-title fw-bold mb-1">{{ $kamar->tipe_kamar }}</h5>
                                    <div class="fs-5 fw-semibold text-primary mb-2">
                                        Rp {{ number_format($kamar->harga_per_malam, 0, ',', '.') }} <span class="fs-6 fw-normal text-secondary">/ malam</span>
                                    </div>

                                    <p class="card-text text-secondary small mb-2">
                                        <strong>Kapasitas:</strong> {{ $kamar->kapasitas_orang }} Orang
                                    </p>
                                    <p class="card-text text-secondary small mb-0">
                                        <strong>Fasilitas:</strong> {{ $kamar->fasilitas }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </section>
@endsection
