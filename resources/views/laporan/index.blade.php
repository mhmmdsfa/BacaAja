@extends('layouts.app')
@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4" data-aos="fade-right">
    <div>
        <h3 class="fw-bold mb-1">Rekapitulasi Laporan</h3>
        <p class="text-muted mb-0">Pratinjau data sirkulasi keseluruhan sistem.</p>
    </div>
    <div class="mt-3 mt-md-0">
        <a href="{{ route('laporan.cetak') }}" target="_blank" class="btn btn-primary px-4 shadow-sm">
            <i class="fa-solid fa-print me-2"></i>Cetak Laporan (PDF)
        </a>
    </div>
</div>

<div class="card border-0 shadow-sm" data-aos="fade-up">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-striped table-hover mb-0">
                <thead class="bg-primary text-white" style="border-radius: 12px 12px 0 0;">
                    <tr>
                        <th class="ps-4 text-white bg-primary border-0 rounded-top-start">No.</th>
                        <th class="text-white bg-primary border-0">Detail Peminjam</th>
                        <th class="text-white bg-primary border-0">Buku yang Dipinjam</th>
                        <th class="text-white bg-primary border-0">Tgl. Peminjaman</th>
                        <th class="text-white bg-primary border-0">Tgl. Pengembalian</th>
                        <th class="text-white bg-primary border-0 rounded-top-end">Status Akhir</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($peminjaman as $index => $p)
                    <tr>
                        <td class="ps-4 fw-medium text-muted">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}.</td>
                        <td>
                            <div class="fw-semibold text-dark">{{ $p->user->NamaLengkap }}</div>
                            <div class="small text-muted">{{ $p->user->email }}</div>
                        </td>
                        <td class="fw-medium text-primary">{{ $p->buku->Judul }}</td>
                        <td class="text-muted">{{ \Carbon\Carbon::parse($p->TanggalPeminjaman)->format('d/m/Y') }}</td>
                        <td class="text-muted">{{ \Carbon\Carbon::parse($p->TanggalPengembalian)->format('d/m/Y') }}</td>
                        <td>
                            @if($p->StatusPeminjaman == 'dipinjam')
                                <span class="badge bg-warning text-dark"><i class="fa-regular fa-clock me-1"></i> Dipinjam</span>
                            @else
                                <span class="badge bg-success"><i class="fa-solid fa-check me-1"></i> Dikembalikan</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">Belum ada data laporan yang dapat ditampilkan.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection