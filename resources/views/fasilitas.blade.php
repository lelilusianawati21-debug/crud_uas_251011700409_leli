@extends('layouts.app')

@section('title', 'Fasilitas')

@section('content')
    @php
        $fasilitasList = [
            [
                'badge' => 'Rekreasi',
                'nama' => 'Kolam Renang',
                'gambar' => 'kolam renang',
                'deskripsi' => 'Kolam renang bersih dengan area santai untuk dewasa maupun anak-anak.',
            ],
            [
                'badge' => 'Kebugaran',
                'nama' => 'Pusat Kebugaran (Gym)',
                'gambar' => 'gym',
                'deskripsi' => 'Dilengkapi peralatan olahraga dasar untuk menjaga kebugaran selama perjalanan.',
            ],
            [
                'badge' => 'Konektivitas',
                'nama' => 'Wi-Fi Gratis',
                'gambar' => 'wifi',
                'deskripsi' => 'Akses internet nirkabel di seluruh area kamar, lobi, dan restoran hotel.',
            ],
            [
                'badge' => 'Keamanan & Parkir',
                'nama' => 'Area Parkir & Keamanan 24 Jam',
                'gambar' => 'parkir',
                'deskripsi' => 'Area parkir luas yang aman dengan pengawasan petugas dan CCTV 24 jam.',
            ],
            [
                'badge' => 'Bisnis',
                'nama' => 'Ruang Pertemuan',
                'gambar' => 'ruang pertemuan',
                'deskripsi' => 'Ruang rapat nyaman untuk keperluan pertemuan bisnis, seminar, atau acara kecil.',
            ],
            [
                'badge' => 'Layanan Kamar',
                'nama' => 'Resepsionis & Housekeeping',
                'gambar' => 'resepsionis',
                'deskripsi' => 'Layanan resepsionis siap membantu dan pembersihan kamar secara rutin.',
            ],
        ];

        $ekstensi = ['jpg', 'jpeg', 'png', 'webp'];
    @endphp

    <section class="bg-light py-5 border-bottom">
        <div class="container">
            <span class="badge text-bg-dark mb-2">Layanan & Kenyamanan</span>
            <h1 class="fw-bold mb-2">Fasilitas Hotel</h1>
            <p class="text-secondary mb-0">Berbagai fasilitas penunjang untuk kenyamanan tamu selama menginap.</p>
        </div>
    </section>

    <section class="py-5">
        <div class="container">
            <div class="row g-4">
                @foreach ($fasilitasList as $item)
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
                                    alt="{{ $item['nama'] }}"
                                    style="height: 200px; object-fit: cover;"
                                >
                            @else
                                <div class="bg-secondary-subtle text-secondary d-flex align-items-center justify-content-center" style="height: 200px;">
                                    <span>Foto {{ $item['nama'] }}</span>
                                </div>
                            @endif

                            <div class="card-body">
                                <span class="badge text-bg-primary mb-2">{{ $item['badge'] }}</span>
                                <h5 class="card-title fw-bold">{{ $item['nama'] }}</h5>
                                <p class="card-text text-secondary small mb-0">
                                    {{ $item['deskripsi'] }}
                                </p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection
@extends('layouts.app')

@section('title', 'Fasilitas')

@section('content')
    @php
        $fasilitasList = [
            [
                'badge' => 'Rekreasi',
                'nama' => 'Kolam Renang',
                'gambar' => 'kolam renang',
                'deskripsi' => 'Kolam renang bersih dengan area santai untuk dewasa maupun anak-anak.',
            ],
            [
                'badge' => 'Kebugaran',
                'nama' => 'Pusat Kebugaran (Gym)',
                'gambar' => 'gym',
                'deskripsi' => 'Dilengkapi peralatan olahraga dasar untuk menjaga kebugaran selama perjalanan.',
            ],
            [
                'badge' => 'Konektivitas',
                'nama' => 'Wi-Fi Gratis',
                'gambar' => 'wifi',
                'deskripsi' => 'Akses internet nirkabel di seluruh area kamar, lobi, dan restoran hotel.',
            ],
            [
                'badge' => 'Keamanan & Parkir',
                'nama' => 'Area Parkir & Keamanan 24 Jam',
                'gambar' => 'parkir',
                'deskripsi' => 'Area parkir luas yang aman dengan pengawasan petugas dan CCTV 24 jam.',
            ],
            [
                'badge' => 'Bisnis',
                'nama' => 'Ruang Pertemuan',
                'gambar' => 'ruang pertemuan',
                'deskripsi' => 'Ruang rapat nyaman untuk keperluan pertemuan bisnis, seminar, atau acara kecil.',
            ],
            [
                'badge' => 'Layanan Kamar',
                'nama' => 'Resepsionis & Housekeeping',
                'gambar' => 'resepsionis',
                'deskripsi' => 'Layanan resepsionis siap membantu dan pembersihan kamar secara rutin.',
            ],
        ];

        $ekstensi = ['jpg', 'jpeg', 'png', 'webp'];
    @endphp

    <section class="bg-light py-5 border-bottom">
        <div class="container">
            <span class="badge text-bg-dark mb-2">Layanan & Kenyamanan</span>
            <h1 class="fw-bold mb-2">Fasilitas Hotel</h1>
            <p class="text-secondary mb-0">Berbagai fasilitas penunjang untuk kenyamanan tamu selama menginap.</p>
        </div>
    </section>

    <section class="py-5">
        <div class="container">
            <div class="row g-4">
                @foreach ($fasilitasList as $item)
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
                                    alt="{{ $item['nama'] }}"
                                    style="height: 200px; object-fit: cover;"
                                >
                            @else
                                <div class="bg-secondary-subtle text-secondary d-flex align-items-center justify-content-center" style="height: 200px;">
                                    <span>Foto {{ $item['nama'] }}</span>
                                </div>
                            @endif

                            <div class="card-body">
                                <span class="badge text-bg-primary mb-2">{{ $item['badge'] }}</span>
                                <h5 class="card-title fw-bold">{{ $item['nama'] }}</h5>
                                <p class="card-text text-secondary small mb-0">
                                    {{ $item['deskripsi'] }}
                                </p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection
