@extends('layouts.admin')

@section('title', 'Kelola Data Kamar')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h2 class="fw-bold mb-1">Data Kamar Hotel</h2>
            <p class="text-secondary small mb-0">Kelola data kamar (Create, Read, Update, Delete) sesuai kategori NIM 9[cite: 1].</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('kamar.create') }}" class="btn btn-dark btn-sm">+ Tambah Data</a>
            <a href="{{ route('kamar.exportPdf') }}" class="btn btn-danger btn-sm">Export PDF</a>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card shadow-sm border-0">
        <div class="card-body">
            <div class="table-responsive">
                <table id="tabel-kamar" class="table table-striped table-bordered align-middle w-100">
                    <thead class="table-dark">
                        <tr>
                            <th>ID Kamar</th>
                            <th>Gambar</th>
                            <th>Tipe Kamar</th>
                            <th>Harga / Malam</th>
                            <th>Fasilitas</th>
                            <th>Status</th>
                            <th>Kapasitas Orang</th>
                            <th style="width: 170px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($kamars as $kamar)
                            <tr>
                                <td class="fw-semibold">{{ $kamar->id_kamar }}</td>
                                <td>
                                    @if ($kamar->gambar)
                                        <img src="{{ asset($kamar->gambar) }}" alt="{{ $kamar->tipe_kamar }}" style="width: 72px; height: 48px; object-fit: cover;" class="rounded">
                                    @else
                                        <span class="text-secondary small">-</span>
                                    @endif
                                </td>
                                <td>{{ $kamar->tipe_kamar }}</td>
                                <td>Rp {{ number_format($kamar->harga_per_malam, 0, ',', '.') }}</td>
                                <td>{{ $kamar->fasilitas }}</td>
                                <td>
                                    <span class="badge {{ $kamar->status === 'Tersedia' ? 'text-bg-success' : ($kamar->status === 'Terisi' ? 'text-bg-warning' : 'text-bg-secondary') }}">
                                        {{ $kamar->status }}
                                    </span>
                                </td>
                                <td>{{ $kamar->kapasitas_orang }} Orang</td>
                                <td>
                                    <div class="d-flex flex-wrap gap-1">
                                        <a href="{{ route('kamar.show', $kamar->id) }}" class="btn btn-info btn-sm text-white">Detail</a>
                                        <a href="{{ route('kamar.edit', $kamar->id) }}" class="btn btn-warning btn-sm">Edit</a>
                                        <form action="{{ route('kamar.destroy', $kamar->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus data kamar ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
    <script>
        $(document).ready(function () {
            $('#tabel-kamar').DataTable();
        });
    </script>
@endpush