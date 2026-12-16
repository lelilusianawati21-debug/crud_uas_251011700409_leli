@extends('layouts.app')

@section('title', 'Galeri')

@section('content')
    @php
        $galeriList = [
            [
                'judul' => 'Kamar Tamu Nyaman',
                'gambar' => 'deluxe room',
                'deskripsi' => 'Penataan ruang yang bersih dan pencahayaan hangat untuk istirahat optimal.',
            ],
            [
                'judul' => 'Area Lobi Hotel',
                'gambar' => 'resepsionis',
                'deskripsi' => 'Ruang tunggu dan layanan resepsionis yang menyambut kedatangan tamu.',
            ],
            [
                'judul' => 'Kolam Renang',
                'gambar' => 'kolam renang',
                'deskripsi' => 'Area bersantai di luar ruangan untuk keluarga dan tamu menginap.',
            ],
        ];

        $ekstensi = ['jpg', 'jpeg', 'png', 'webp'];
    @endphp

    <section class="bg-light py-5 border-bottom">
        <div class="container">
            <span class="badge text-bg-dark mb-2">Dokumentasi Visual</span>
            <h1 class="fw-bold mb-2">Galeri Hotel</h1>
            <p class="text-secondary mb-0">Cuplikan suasana kamar, fasilitas, dan area hotel.</p>
        </div>
    </section>

    <section class="py-5">
        <div class="container">
            <div class="row g-4">
                @foreach ($galeriList as $item)
                    @php
                        $gambarPath = null;
                        foreach ($ekstensi as $ext) {
                            $cek = "images/{$item['gambar']}.{$ext}";
                            if (file_exists(public_path($cek))) {
                                $gambarPath = $cek;
                                break;
                            }
                        }
                    @endphp

                    <div class="col-md-6 col-lg-4">
                        <div class="card h-100 shadow-sm border-0">
                            @if ($gambarPath)
                                <img
                                    src="{{ asset($gambarPath) }}"
                                    class="card-img-top"
                                    alt="{{ $item['judul'] }}"
                                    style="height: 200px; object-fit: cover;"
                                >
                            @else
                                <div class="bg-secondary-subtle text-secondary d-flex align-items-center justify-content-center" style="height: 200px;">
                                    <span class="fw-semibold">{{ $item['judul'] }}</span>
                                </div>
                            @endif

                            <div class="card-body">
                                <h6 class="fw-bold mb-1">{{ $item['judul'] }}</h6>
                                <p class="text-secondary small mb-0">{{ $item['deskripsi'] }}</p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            @if (isset($kamars) && $kamars->whereNotNull('gambar')->isNotEmpty())
                <hr class="my-5">
                <h4 class="fw-bold mb-4">Foto Kamar dari Database</h4>
                <div class="row g-4">
                    @foreach ($kamars->whereNotNull('gambar') as $kamar)
                        @php
                            $dbGambar = file_exists(public_path($kamar->gambar)) ? $kamar->gambar : null;
                        @endphp
                        @if ($dbGambar)
                            <div class="col-md-6 col-lg-4">
                                <div class="card h-100 shadow-sm border-0">
                                    <img
                                        src="{{ asset($dbGambar) }}"
                                        class="card-img-top"
                                        alt="{{ $kamar->tipe_kamar }}"
                                        style="height: 200px; object-fit: cover;"
                                    >
                                    <div class="card-body">
                                        <span class="badge text-bg-secondary mb-1">{{ $kamar->id_kamar }}</span>
                                        <h6 class="fw-bold mb-0">{{ $kamar->tipe_kamar }}</h6>
                                    </div>
                                </div>
                            </div>
                        @endif
                    @endforeach
                </div>
            @endif
        </div>
    </section>
@endsection
