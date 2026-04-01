@extends('layouts.app')
@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4" data-aos="fade-right">
    <div>
        <h3 class="fw-bold mb-1">Katalog Data Buku</h3>
        <p class="text-muted mb-0">Manajemen inventaris buku perpustakaan.</p>
    </div>
    <div class="mt-3 mt-md-0 bg-white px-4 py-2 rounded-pill shadow-sm border">
        <span class="fw-semibold text-primary"><i class="fa-solid fa-chart-simple me-2"></i>Total Koleksi: {{ count($buku) }}</span>
    </div>
</div>

<div class="card mb-5 border-0 shadow-sm" data-aos="fade-up">
    <div class="card-header bg-white py-3">
        <h6 class="fw-bold mb-0 text-dark"><i class="fa-solid fa-folder-plus text-primary me-2"></i>Tambah Entri Buku Baru</h6>
    </div>
    <div class="card-body p-4 bg-light bg-opacity-50">
        <form action="{{ route('buku.store') }}" method="POST">
            @csrf
            <div class="row g-3 align-items-end">
                <div class="col-lg-3 col-md-6">
                    <label class="form-label text-muted small fw-medium">Judul Buku</label>
                    <input type="text" name="Judul" class="form-control" placeholder="Masukkan judul" required>
                </div>
                <div class="col-lg-3 col-md-6">
                    <label class="form-label text-muted small fw-medium">Nama Penulis</label>
                    <input type="text" name="Penulis" class="form-control" placeholder="Nama pengarang" required>
                </div>
                <div class="col-lg-3 col-md-6">
                    <label class="form-label text-muted small fw-medium">Penerbit</label>
                    <input type="text" name="Penerbit" class="form-control" placeholder="Perusahaan penerbit" required>
                </div>
                <div class="col-lg-2 col-md-4">
                    <label class="form-label text-muted small fw-medium">Tahun Terbit</label>
                    <input type="number" name="TahunTerbit" class="form-control" placeholder="YYYY" required>
                </div>
                <div class="col-lg-1 col-md-2">
                    <button type="submit" class="btn btn-primary w-100" title="Simpan Data"><i class="fa-solid fa-check"></i></button>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm" data-aos="fade-up" data-aos-delay="100">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th class="ps-4" style="width: 8%;">ID</th>
                        <th style="width: 30%;">Judul Buku</th>
                        <th style="width: 20%;">Penulis</th>
                        <th style="width: 20%;">Penerbit</th>
                        <th style="width: 12%;">Tahun</th>
                        <th class="text-center pe-4" style="width: 10%;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($buku as $b)
                    <tr>
                        <td class="ps-4 fw-medium text-muted">#{{ str_pad($b->id, 4, '0', STR_PAD_LEFT) }}</td>
                        <td class="fw-semibold text-dark">{{ $b->Judul }}</td>
                        <td>{{ $b->Penulis }}</td>
                        <td>{{ $b->Penerbit }}</td>
                        <td><span class="badge bg-light text-dark border">{{ $b->TahunTerbit }}</span></td>
                        <td class="text-center pe-4">
                            <form action="{{ route('buku.destroy', $b->id) }}" method="POST">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-light text-danger border-0 bg-transparent hover-shadow" onclick="return confirm('Apakah Anda yakin ingin menghapus buku ini?')" title="Hapus Data">
                                    <i class="fa-regular fa-trash-can fs-6"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">
                            <i class="fa-solid fa-box-open fs-1 text-light mb-3"></i><br>
                            Belum ada data buku yang terdaftar.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection