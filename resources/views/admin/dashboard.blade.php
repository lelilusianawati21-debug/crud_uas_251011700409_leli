@extends('layouts.admin')

@section('title', 'Dashboard Admin')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h2 class="fw-bold mb-1">Dashboard Admin</h2>
            <p class="text-secondary small mb-0">Selamat datang, {{ auth()->user()->name ?? 'Administrator' }}.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('kamar.index') }}" class="btn btn-dark btn-sm">Kelola Data Kamar</a>
            <a href="{{ route('kamar.exportPdf') }}" class="btn btn-danger btn-sm">Export PDF</a>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <div class="text-secondary small mb-1">Total Kamar</div>
                    <h3 class="fw-bold mb-0">{{ $totalKamar }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <div class="text-secondary small mb-1">Kamar Tersedia</div>
                    <h3 class="fw-bold text-success mb-0">{{ $kamarTersedia }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <div class="text-secondary small mb-1">Kamar Terisi</div>
                    <h3 class="fw-bold text-warning mb-0">{{ $kamarTerisi }}</h3>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body p-4">
            <h5 class="fw-bold mb-2">Ringkasan Sistem</h5>
            <p class="text-secondary small mb-3">
                Gunakan menu <strong>Daftar Kamar</strong> untuk menambah, melihat detail, mengubah, atau menghapus data kamar hotel, serta <strong>Laporan Kamar (PDF)</strong> untuk mengunduh laporan data kamar.
            </p>
            <a href="{{ route('kamar.create') }}" class="btn btn-primary btn-sm">+ Input Kamar Baru</a>
        </div>
    </div>
@endsection