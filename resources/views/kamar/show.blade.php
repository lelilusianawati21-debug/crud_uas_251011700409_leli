@extends('layouts.app')

@section('title', 'Detail Kamar')

@section('content')
    <section class="py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="card shadow-sm border-0">
                        @if ($kamar->gambar)
                            <img src="{{ asset('storage/' . $kamar->gambar) }}" class="card-img-top" alt="{{ $kamar->tipe_kamar }}" style="max-height: 320px; object-fit: cover;">
                        @endif
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="badge text-bg-secondary">{{ $kamar->id_kamar }}</span>
                                <span class="badge {{ $kamar->status === 'Tersedia' ? 'text-bg-success' : ($kamar->status === 'Terisi' ? 'text-bg-warning' : 'text-bg-secondary') }}">
                                    {{ $kamar->status }}
                                </span>
                            </div>

                            <h3 class="fw-bold mb-2">{{ $kamar->tipe_kamar }}</h3>
                            <div class="fs-5 fw-semibold text-primary mb-3">
                                Rp {{ number_format($kamar->harga_per_malam, 0, ',', '.') }} / malam
                            </div>

                            <p class="mb-2"><strong>Kapasitas Orang:</strong> {{ $kamar->kapasitas_orang }} Orang</p>
                            <p class="mb-4"><strong>Fasilitas:</strong> {{ $kamar->fasilitas }}</p>

                            <div class="d-flex gap-2">
                                <a href="{{ route('kamar.edit', $kamar->id) }}" class="btn btn-warning">Edit</a>
                                <a href="{{ route('kamar.index') }}" class="btn btn-secondary">Kembali</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection