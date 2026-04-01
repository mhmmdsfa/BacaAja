<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Laporan - Perpustakaan BacaAja</title>
    <link href="https://fonts.googleapis.com/css2?family=Times+New+Roman:wght@400;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Times New Roman', Times, serif;
            color: #000;
            margin: 0;
            padding: 20px;
        }
        /* Kop Surat Official */
        .kop-surat {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 3px solid #000;
            padding-bottom: 15px;
            position: relative;
        }
        .kop-surat h1 { margin: 0; font-size: 24px; text-transform: uppercase; letter-spacing: 1px; }
        .kop-surat h2 { margin: 5px 0; font-size: 18px; font-weight: normal; }
        .kop-surat p { margin: 0; font-size: 14px; }

        /* Judul Dokumen */
        .judul-dokumen {
            text-align: center;
            font-weight: bold;
            text-decoration: underline;
            margin-bottom: 20px;
            font-size: 16px;
        }

        /* Tabel Data */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
            font-size: 12px;
        }
        th, td {
            border: 1px solid #000;
            padding: 8px 10px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
            text-align: center;
            font-weight: bold;
            text-transform: uppercase;
        }
        td.text-center { text-align: center; }

        /* Tanda Tangan */
        .tanda-tangan {
            width: 300px;
            float: right;
            text-align: center;
            margin-top: 30px;
            font-size: 14px;
        }
        .tanda-tangan .nama {
            margin-top: 70px;
            font-weight: bold;
            text-decoration: underline;
        }

        /* Hilangkan elemen yang tidak perlu saat di-print beneran */
        @media print {
            body { -webkit-print-color-adjust: exact; padding: 0; }
            @page { margin: 2cm; }
        }
    </style>
</head>
<body>

    <div class="kop-surat">
        <h1>Sistem Informasi Perpustakaan Digital</h1>
        <h2>"BacaAja"</h2>
        <p>Jl. Teknologi Informatika No. 123, Kota Cerdas, Telp: (021) 1234567</p>
        <p>Email: admin@bacaaja.com | Website: www.bacaaja.com</p>
    </div>

    <div class="judul-dokumen">
        LAPORAN REKAPITULASI PEMINJAMAN BUKU
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 5%;">NO</th>
                <th style="width: 25%;">NAMA PEMINJAM</th>
                <th style="width: 30%;">JUDUL BUKU</th>
                <th style="width: 15%;">TGL PINJAM</th>
                <th style="width: 15%;">TGL KEMBALI</th>
                <th style="width: 10%;">STATUS</th>
            </tr>
        </thead>
        <tbody>
            @forelse($peminjaman as $index => $p)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td>{{ $p->user->NamaLengkap }}</td>
                <td>{{ $p->buku->Judul }}</td>
                <td class="text-center">{{ \Carbon\Carbon::parse($p->TanggalPeminjaman)->format('d/m/Y') }}</td>
                <td class="text-center">{{ \Carbon\Carbon::parse($p->TanggalPengembalian)->format('d/m/Y') }}</td>
                <td class="text-center">{{ strtoupper($p->StatusPeminjaman) }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="text-center" style="padding: 20px;">Tidak ada data peminjaman untuk dicetak.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="tanda-tangan">
        <p>Dicetak pada: {{ \Carbon\Carbon::now()->format('d F Y') }}</p>
        <p>Mengetahui,<br>Kepala Perpustakaan / Administrator</p>
        <div class="nama">{{ Auth::user()->NamaLengkap ?? 'Admin Utama' }}</div>
    </div>

    <script>
        // Dialog print muncul otomatis saat halaman dirender
        window.onload = function() {
            window.print();
        }
    </script>
</body>
</html>