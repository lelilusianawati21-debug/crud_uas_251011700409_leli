@extends('layouts.app')

@section('title', 'Edit Data Kamar')

@section('content')
    <section class="py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="card shadow-sm border-0">
                        <div class="card-body p-4">
                            <h4 class="fw-bold mb-3">Edit Data Kamar</h4>

                            <form action="{{ route('kamar.update', $kamar->id) }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                @method('PUT')

                                <div class="mb-3">
                                    <label for="id_kamar" class="form-label">ID Kamar</label>
                                    <input type="text" name="id_kamar" id="id_kamar" value="{{ old('id_kamar', $kamar->id_kamar) }}" class="form-control @error('id_kamar') is-invalid @enderror">
                                    @error('id_kamar')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="tipe_kamar" class="form-label">Tipe Kamar</label>
                                    <input type="text" name="tipe_kamar" id="tipe_kamar" value="{{ old('tipe_kamar', $kamar->tipe_kamar) }}" class="form-control @error('tipe_kamar') is-invalid @enderror">
                                    @error('tipe_kamar')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="harga_per_malam" class="form-label">Harga per Malam (Rp)</label>
                                        <input type="number" name="harga_per_malam" id="harga_per_malam" value="{{ old('harga_per_malam', $kamar->harga_per_malam) }}" class="form-control @error('harga_per_malam') is-invalid @enderror">
                                        @error('harga_per_malam')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label for="kapasitas_orang" class="form-label">Kapasitas Orang</label>
                                        <input type="number" name="kapasitas_orang" id="kapasitas_orang" value="{{ old('kapasitas_orang', $kamar->kapasitas_orang) }}" class="form-control @error('kapasitas_orang') is-invalid @enderror">
                                        @error('kapasitas_orang')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label for="status" class="form-label">Status</label>
                                    <select name="status" id="status" class="form-select @error('status') is-invalid @enderror">
                                        <option value="Tersedia" {{ old('status', $kamar->status) == 'Tersedia' ? 'selected' : '' }}>Tersedia</option>
                                        <option value="Terisi" {{ old('status', $kamar->status) == 'Terisi' ? 'selected' : '' }}>Terisi</option>
                                        <option value="Perbaikan" {{ old('status', $kamar->status) == 'Perbaikan' ? 'selected' : '' }}>Perbaikan</option>
                                    </select>
                                    @error('status')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="fasilitas" class="form-label">Fasilitas</label>
                                    <textarea name="fasilitas" id="fasilitas" rows="3" class="form-control @error('fasilitas') is-invalid @enderror">{{ old('fasilitas', $kamar->fasilitas) }}</textarea>
                                    @error('fasilitas')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-4">
                                    <label for="gambar" class="form-label">Gambar Kamar</label>
                                    @if ($kamar->gambar)
                                        <div class="mb-2">
                                            <img src="{{ asset('storage/' . $kamar->gambar) }}" alt="{{ $kamar->tipe_kamar }}" style="width: 110px; height: 75px; object-fit: cover;" class="rounded">
                                        </div>
                                    @endif
                                    <input type="file" name="gambar" id="gambar" class="form-control @error('gambar') is-invalid @enderror" accept="image/*">
                                    @error('gambar')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="d-flex gap-2">
                                    <button type="submit" class="btn btn-dark">Update</button>
                                    <a href="{{ route('kamar.index') }}" class="btn btn-secondary">Kembali</a>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection