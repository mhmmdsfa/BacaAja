@extends('layouts.app')
@section('content')
<div class="mb-4" data-aos="fade-right">
    <h3 class="fw-bold mb-1">Transaksi Peminjaman</h3>
    <p class="text-muted">Kelola sirkulasi dan riwayat peminjaman buku perpustakaan.</p>
</div>

@if(Auth::user()->role == 'peminjam')
<div class="card border-0 shadow-sm mb-5 overflow-hidden" data-aos="fade-up">
    <div class="row g-0">
        <div class="col-md-4 bg-primary text-white p-4 d-flex flex-column justify-content-center">
            <h5 class="fw-bold mb-2"><i class="fa-solid fa-book-bookmark me-2"></i>Mulai Meminjam</h5>
            <p class="small text-white-50 mb-0">Silakan pilih buku dari koleksi kami. Waktu pinjaman otomatis diatur selama 7 hari ke depan.</p>
        </div>
        <div class="col-md-8 p-4 bg-white d-flex align-items-center">
            <form action="{{ route('peminjaman.store') }}" method="POST" class="w-100">
                @csrf
                <div class="row g-3">
                    <div class="col-md-8">
                        <select name="buku_id" class="form-select form-select-lg fs-6" required>
                            <option value="" disabled selected>Cari dan pilih judul buku...</option>
                            @foreach($buku as $b)
                                <option value="{{ $b->id }}">{{ $b->Judul }} — Karya: {{ $b->Penulis }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <button type="submit" class="btn btn-primary btn-lg w-100 fs-6"><i class="fa-solid fa-paper-plane me-2"></i>Ajukan Pinjaman</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endif

<div class="card border-0 shadow-sm" data-aos="fade-up" data-aos-delay="100">
    <div class="card-header bg-white py-3">
        <h6 class="fw-bold mb-0 text-dark">Data Sirkulasi Terkini</h6>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">Judul Buku</th>
                        @if(Auth::user()->role != 'peminjam') <th>Peminjam</th> @endif
                        <th>Tanggal Pinjam</th>
                        <th>Batas Kembali</th>
                        <th>Status Transaksi</th>
                        <th class="text-center pe-4">Tindakan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($peminjaman as $p)
                    <tr>
                        <td class="ps-4 fw-semibold text-dark">{{ $p->buku->Judul }}</td>
                        @if(Auth::user()->role != 'peminjam')
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="bg-light rounded-circle p-2 me-2 text-primary"><i class="fa-regular fa-user"></i></div>
                                    <span class="fw-medium text-secondary">{{ $p->user->NamaLengkap }}</span>
                                </div>
                            </td>
                        @endif
                        <td class="text-muted">{{ \Carbon\Carbon::parse($p->TanggalPeminjaman)->format('d M Y') }}</td>
                        <td class="text-muted">{{ \Carbon\Carbon::parse($p->TanggalPengembalian)->format('d M Y') }}</td>
                        <td>
                            @if($p->StatusPeminjaman == 'dipinjam')
                                <span class="badge bg-warning text-dark bg-opacity-25 border border-warning-subtle"><i class="fa-solid fa-circle-notch fa-spin me-1" style="font-size: 10px;"></i> Sedang Dipinjam</span>
                            @else
                                <span class="badge bg-success bg-opacity-10 text-success border border-success-subtle"><i class="fa-solid fa-check me-1"></i> Telah Kembali</span>
                            @endif
                        </td>
                        <td class="text-center pe-4">
                            @if($p->StatusPeminjaman == 'dipinjam' && (Auth::user()->role == 'petugas' || Auth::user()->role == 'administrator'))
                            <form action="{{ route('peminjaman.kembalikan', $p->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-success fw-medium"><i class="fa-solid fa-check-double me-1"></i> Proses Selesai</button>
                            </form>
                            @else
                            <span class="text-muted small"><i class="fa-solid fa-minus"></i></span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">
                            <i class="fa-solid fa-inbox fs-1 text-light mb-3"></i><br>
                            Tidak ada riwayat sirkulasi peminjaman.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection