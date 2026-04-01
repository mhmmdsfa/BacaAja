@extends('layouts.app')
@section('content')
<div class="mb-5" data-aos="fade-down">
    <div class="card bg-primary text-white overflow-hidden" style="border: none;">
        <div class="card-body p-5 position-relative">
            <div class="row align-items-center position-relative z-1">
                <div class="col-md-8">
                    <h2 class="fw-bold mb-2">Halo, {{ Auth::user()->NamaLengkap }}! 👋</h2>
                    <p class="text-white-50 mb-0 fs-5">Selamat datang di panel kontrol Perpustakaan Digital BacaAja. Akses Anda saat ini adalah <span class="badge bg-light text-primary ms-1">{{ strtoupper(Auth::user()->role) }}</span></p>
                </div>
            </div>
            <div class="position-absolute rounded-circle bg-white opacity-10" style="width: 300px; height: 300px; top: -100px; right: -50px;"></div>
            <div class="position-absolute rounded-circle bg-white opacity-10" style="width: 150px; height: 150px; bottom: -50px; right: 200px;"></div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
        <div class="card h-100 p-4 border-0 shadow-sm" style="transition: transform 0.3s; cursor: pointer;" onmouseover="this.style.transform='translateY(-5px)'" onmouseout="this.style.transform='translateY(0)'">
            <div class="d-flex align-items-center mb-3">
                <div class="bg-primary bg-opacity-10 text-primary rounded-3 p-3 me-3">
                    <i class="fa-solid fa-book-open fs-3"></i>
                </div>
                <h5 class="fw-bold mb-0">Jelajahi Katalog</h5>
            </div>
            <p class="text-muted small mb-4">Temukan ribuan koleksi buku fiksi maupun non-fiksi terbaru di perpustakaan kami.</p>
            <a href="{{ route('peminjaman.index') }}" class="mt-auto text-decoration-none fw-semibold text-primary">Lihat Buku <i class="fa-solid fa-arrow-right ms-1"></i></a>
        </div>
    </div>

    <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
        <div class="card h-100 p-4 border-0 shadow-sm" style="transition: transform 0.3s; cursor: pointer;" onmouseover="this.style.transform='translateY(-5px)'" onmouseout="this.style.transform='translateY(0)'">
            <div class="d-flex align-items-center mb-3">
                <div class="bg-success bg-opacity-10 text-success rounded-3 p-3 me-3">
                    <i class="fa-solid fa-clock-rotate-left fs-3"></i>
                </div>
                <h5 class="fw-bold mb-0">Riwayat Transaksi</h5>
            </div>
            <p class="text-muted small mb-4">Pantau buku yang sedang Anda pinjam beserta tenggat waktu pengembaliannya.</p>
            <a href="{{ route('peminjaman.index') }}" class="mt-auto text-decoration-none fw-semibold text-success">Cek Riwayat <i class="fa-solid fa-arrow-right ms-1"></i></a>
        </div>
    </div>

    @if(Auth::user()->role == 'administrator' || Auth::user()->role == 'petugas')
    <div class="col-md-4" data-aos="fade-up" data-aos-delay="300">
        <div class="card h-100 p-4 border-0 shadow-sm" style="transition: transform 0.3s; cursor: pointer;" onmouseover="this.style.transform='translateY(-5px)'" onmouseout="this.style.transform='translateY(0)'">
            <div class="d-flex align-items-center mb-3">
                <div class="bg-warning bg-opacity-10 text-warning rounded-3 p-3 me-3">
                    <i class="fa-solid fa-file-invoice fs-3"></i>
                </div>
                <h5 class="fw-bold mb-0">Laporan Sistem</h5>
            </div>
            <p class="text-muted small mb-4">Akses khusus staf untuk mencetak dan mengelola rekapitulasi data peminjaman perpustakaan.</p>
            <a href="{{ route('laporan.index') }}" class="mt-auto text-decoration-none fw-semibold text-warning">Buka Laporan <i class="fa-solid fa-arrow-right ms-1"></i></a>
        </div>
    </div>
    @endif
</div>
@endsection