<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Katalog Buku Resmi</title>
    <style>
        body {
            font-family: DejaVu Sans, Arial, sans-serif;
            font-size: 11px;
            color: #222;
        }
        /* KOP SURAT */
        .kop {
            text-align: center;
            border-bottom: 3px double #000;
            padding-bottom: 10px;
            margin-bottom: 18px;
        }
        .kop h2 { margin: 0; font-size: 16px; text-transform: uppercase; letter-spacing: 1px; }
        .kop h4 { margin: 4px 0; font-size: 12px; font-weight: normal; }
        .kop p  { margin: 2px 0; font-size: 10px; color: #555; }

        /* INFO LAPORAN */
        .meta-table { width: 100%; margin-bottom: 14px; }
        .meta-table td { padding: 3px 0; border: none; font-size: 11px; }

        /* TABEL DATA */
        .data-table { width: 100%; border-collapse: collapse; margin-top: 8px; }
        .data-table th {
            background-color: #2c3e50;
            color: #ffffff;
            padding: 7px 8px;
            text-align: center;
            font-size: 11px;
        }
        .data-table td { border: 1px solid #aaa; padding: 6px 8px; font-size: 11px; }
        .text-center { text-align: center; }
        .text-right  { text-align: right; }

        .badge-tersedia { color: #1e8449; font-weight: bold; }
        .badge-dipinjam { color: #d68910; font-weight: bold; }
        .badge-habis    { color: #c0392b; font-weight: bold; }

        .row-tersedia { background-color: #f9fff9; }
        .row-dipinjam { background-color: #fffdf0; }
        .row-habis    { background-color: #fff5f5; }

        .total-row { background-color: #f0f4f8; font-weight: bold; }

        /* TANDA TANGAN */
        .ttd-table { width: 100%; margin-top: 40px; }
        .ttd-table td { border: none; text-align: center; width: 50%; vertical-align: top; }
        .ruang-ttd { height: 60px; }
    </style>
</head>
<body>

<!-- KOP SURAT -->
<div class="kop">
    <h2>E-Perpustakaan Kampus Teknik Informatika</h2>
    <h4>Laporan Rekapitulasi Katalog Koleksi Buku Perpustakaan</h4>
    <p>Jl. Pendidikan Raya No. 10, Gedung Perpustakaan Pusat Kampus &nbsp;|&nbsp; Email: perpustakaan@kampus.ac.id</p>
</div>

<!-- INFO LAPORAN -->
<table class="meta-table">
    <tr>
        <td style="width:18%"><b>Filter Status</b></td>
        <td style="width:32%">: {{ $status_aktif }}</td>
        <td style="width:18%"><b>Tanggal Cetak</b></td>
        <td style="width:32%">: {{ $tanggal_cetak }}</td>
    </tr>
    <tr>
        <td><b>Jumlah Data</b></td>
        <td>: {{ count($buku) }} Judul Buku</td>
        <td><b>Status Dokumen</b></td>
        <td>: Resmi (Dicetak Otomatis dari Sistem)</td>
    </tr>
</table>

<!-- TABEL DATA UTAMA -->
<table class="data-table">
    <thead>
        <tr>
            <th style="width:5%">No</th>
            <th style="width:10%">Kode</th>
            <th style="width:30%">Judul Buku</th>
            <th style="width:18%">Penulis</th>
            <th style="width:14%">Kategori</th>
            <th style="width:8%">Stok</th>
            <th style="width:15%">Status</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($buku as $item)
        @php
            $rowClass    = match($item['status']) {
                'Tersedia' => 'row-tersedia',
                'Dipinjam' => 'row-dipinjam',
                default    => 'row-habis',
            };
            $badgeClass = match($item['status']) {
                'Tersedia' => 'badge-tersedia',
                'Dipinjam' => 'badge-dipinjam',
                default    => 'badge-habis',
            };
        @endphp
        <tr class="{{ $rowClass }}">
            <td class="text-center">{{ $loop->iteration }}</td>
            <td class="text-center">{{ $item['kode'] }}</td>
            <td>{{ $item['judul'] }}</td>
            <td>{{ $item['penulis'] }}</td>
            <td class="text-center">{{ $item['kategori'] }}</td>
            <td class="text-center">{{ $item['stok'] }}</td>
            <td class="text-center {{ $badgeClass }}">{{ $item['status'] }}</td>
        </tr>
        @endforeach

        <!-- Baris rekap total -->
        <tr class="total-row">
            <td colspan="5" class="text-right">Total Judul Buku</td>
            <td class="text-center" colspan="2">{{ $ringkasan['total_judul'] }} Judul</td>
        </tr>
        <tr class="total-row">
            <td colspan="5" class="text-right">Total Stok Eksemplar</td>
            <td class="text-center" colspan="2">{{ $ringkasan['total_stok'] }} Eks</td>
        </tr>
        <tr class="total-row" style="background-color:#d9edf7">
            <td colspan="5" class="text-right">Tersedia / Dipinjam / Habis</td>
            <td class="text-center" colspan="2">
                {{ $ringkasan['tersedia'] }} / {{ $ringkasan['dipinjam'] }} / {{ $ringkasan['habis'] }}
            </td>
        </tr>
    </tbody>
</table>

<!-- TANDA TANGAN -->
<table class="ttd-table">
    <tr>
        <td>
            Mengetahui,<br>
            <b>Kepala Perpustakaan</b>
            <div class="ruang-ttd"></div>
            <u><b>( ...................................... )</b></u>
        </td>
        <td>
            {{ $tanggal_cetak }}<br>
            <b>Petugas Perpustakaan</b>
            <div class="ruang-ttd"></div>
            <u><b>( ...................................... )</b></u>
        </td>
    </tr>
</table>

</body>
</html>
