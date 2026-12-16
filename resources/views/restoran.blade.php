@extends('layouts.app')

@section('title', 'Restoran')

@section('content')
    @php
        $menuList = [
            [
                'nama' => 'Nasi Goreng Spesial Hotel',
                'harga' => 'Rp 45.000',
                'gambar' => 'Nasi Goreng Spesial',
                'deskripsi' => 'Disajikan hangat dengan telur, ayam suwir, acar, dan kerupuk.',
            ],
            [
                'nama' => 'Beef Steak & Potato Wedges',
                'harga' => 'Rp 85.000',
                'gambar' => 'beef stick&potato wedges',
                'deskripsi' => 'Potongan daging pilihan dengan saus lada hitam dan sayuran.',
            ],
            [
                'nama' => 'Pasta Aglio Olio',
                'harga' => 'Rp 42.000',
                'gambar' => 'pasta',
                'deskripsi' => 'Spaghetti tumis bawang putih, minyak zaitun, dan taburan keju.',
            ],
            [
                'nama' => 'Kopi Susu & Aneka Jus Segar',
                'harga' => 'Rp 25.000',
                'gambar' => 'kopi susu&aneka jus',
                'deskripsi' => 'Pilihan minuman segar untuk menemani waktu santai tamu.',
            ],
        ];

        $ekstensi = ['jpg', 'jpeg', 'png', 'webp'];
    @endphp

    <section class="bg-light py-5 border-bottom">
        <div class="container">
            <span class="badge text-bg-dark mb-2">Kuliner Hotel</span>
            <h1 class="fw-bold mb-2">Restoran & Lounge</h1>
            <p class="text-secondary mb-0">Nikmati hidangan sarapan, makan siang, makan malam, serta aneka minuman pilihan.</p>
        </div>
    </section>

    <section class="py-5">
        <div class="container">
            <div class="row g-4 mb-5">
                <div class="col-lg-8">
                    <div class="card shadow-sm border-0">
                        <div class="card-body p-4">
                            <h4 class="fw-bold mb-3">Menu Andalan Restoran</h4>
                            <div class="row g-3">
                                @foreach ($menuList as $menu)
                                    @php
                                        $gambarPath = null;
                                        foreach ($ekstensi as $ext) {
                                            $cek = "images/{$menu['gambar']}.{$ext}";
                                            if (file_exists(public_path($cek))) {
                                                $gambarPath = $cek;
                                                break;
                                            }
                                        }
                                    @endphp

                                    <div class="col-md-6">
                                        <div class="border rounded overflow-hidden h-100 d-flex flex-column">
                                            @if ($gambarPath)
                                                <img
                                                    src="{{ asset($gambarPath) }}"
                                                    alt="{{ $menu['nama'] }}"
                                                    class="w-100"
                                                    style="height: 170px; object-fit: cover;"
                                                >
                                            @else
                                                <div class="bg-secondary-subtle text-secondary d-flex align-items-center justify-content-center" style="height: 170px;">
                                                    <span class="small">Foto {{ $menu['nama'] }}</span>
                                                </div>
                                            @endif

                                            <div class="p-3 flex-grow-1">
                                                <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
                                                    <h6 class="fw-bold mb-0">{{ $menu['nama'] }}</h6>
                                                    <span class="text-primary fw-semibold text-nowrap">{{ $menu['harga'] }}</span>
                                                </div>
                                                <p class="text-secondary small mb-0">{{ $menu['deskripsi'] }}</p>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="card shadow-sm border-0 bg-light h-100">
                        <div class="card-body p-4">
                            <h5 class="fw-bold mb-3">Jam Operasional Restoran</h5>
                            <ul class="list-unstyled small text-secondary mb-3">
                                <li class="mb-2"><strong>Sarapan:</strong> 06.30 – 10.00 WIB</li>
                                <li class="mb-2"><strong>Makan Siang:</strong> 11.30 – 14.30 WIB</li>
                                <li class="mb-2"><strong>Makan Malam:</strong> 18.00 – 22.00 WIB</li>
                            </ul>
                            <p class="small text-secondary mb-0">Tersedia juga layanan pesan antar ke kamar pada jam operasional.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
