<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Katalog Buku — E-Perpustakaan Kampus</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Segoe UI', Arial, sans-serif; background: #f4f6f9; padding: 30px; color: #333; }

        .container { max-width: 1000px; margin: auto; background: white; padding: 28px; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.08); }

        /* Header */
        .page-header { border-bottom: 3px solid #2980b9; padding-bottom: 14px; margin-bottom: 20px; }
        .page-header h2 { color: #2c3e50; font-size: 20px; margin-bottom: 4px; }
        .page-header small { color: #888; font-size: 13px; }

        /* Statistik */
        .stats-row { display: grid; grid-template-columns: repeat(5, 1fr); gap: 12px; margin-bottom: 20px; }
        .stat-box { padding: 14px; border-radius: 8px; text-align: center; }
        .stat-box .num { font-size: 26px; font-weight: bold; }
        .stat-box .lbl { font-size: 11px; margin-top: 2px; text-transform: uppercase; letter-spacing: .5px; }
        .s-total   { background: #eaf0fb; color: #2980b9; }
        .s-stok    { background: #eafaf1; color: #27ae60; }
        .s-avail   { background: #d4efdf; color: #1e8449; }
        .s-pinjam  { background: #fef9e7; color: #d68910; }
        .s-habis   { background: #fde8e8; color: #c0392b; }

        /* Toolbar */
        .toolbar { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px; margin-bottom: 20px; background: #f8f9fa; padding: 14px 16px; border-radius: 8px; border: 1px solid #e9ecef; }
        .toolbar form { display: flex; align-items: center; gap: 10px; }
        .toolbar select { padding: 8px 12px; border-radius: 5px; border: 1px solid #ccc; font-size: 13px; }
        .toolbar-buttons { display: flex; gap: 8px; flex-wrap: wrap; }
        .btn { padding: 8px 14px; border-radius: 5px; text-decoration: none; color: white; font-size: 13px; font-weight: bold; border: none; cursor: pointer; display: inline-block; }
        .btn-filter  { background: #34495e; }
        .btn-preview { background: #e67e22; }
        .btn-pdf     { background: #e74c3c; }
        .btn-excel   { background: #27ae60; }
        .btn-print   { background: #3498db; }

        /* Tabel */
        table { width: 100%; border-collapse: collapse; font-size: 13px; }
        thead th { background: #2c3e50; color: white; padding: 10px 12px; text-align: left; }
        tbody td { padding: 10px 12px; border-bottom: 1px solid #eee; vertical-align: middle; }
        tbody tr:hover { background: #f9fbff; }

        .badge { display: inline-block; padding: 3px 10px; border-radius: 10px; font-size: 11px; font-weight: bold; color: white; }
        .b-tersedia { background: #27ae60; }
        .b-dipinjam { background: #e67e22; }
        .b-habis    { background: #e74c3c; }

        /* Ringkasan bawah */
        .summary-box { margin-top: 20px; padding: 15px 18px; background: #eef6ff; border-left: 5px solid #2980b9; border-radius: 5px; font-size: 14px; line-height: 2; }

        /* @media print — sembunyikan tombol saat cetak */
        @media print {
            .no-print { display: none !important; }
            body { background: white; padding: 0; }
            .container { box-shadow: none; max-width: 100%; padding: 0; border-radius: 0; }
            .stats-row { grid-template-columns: repeat(5, 1fr); }
        }
    </style>
</head>
<body>
<div class="container">

    <div class="page-header">
        <h2>📚 Laporan Katalog Buku E-Perpustakaan Kampus</h2>
        <small>Filter aktif: <strong>{{ $status_aktif }}</strong> &nbsp;|&nbsp; Dicetak: {{ date('d F Y') }}</small>
    </div>

    <!-- Statistik -->
    <div class="stats-row">
        <div class="stat-box s-total">
            <div class="num">{{ $ringkasan['total_judul'] }}</div>
            <div class="lbl">Total Judul</div>
        </div>
        <div class="stat-box s-stok">
            <div class="num">{{ $ringkasan['total_stok'] }}</div>
            <div class="lbl">Total Stok</div>
        </div>
        <div class="stat-box s-avail">
            <div class="num">{{ $ringkasan['tersedia'] }}</div>
            <div class="lbl">Tersedia</div>
        </div>
        <div class="stat-box s-pinjam">
            <div class="num">{{ $ringkasan['dipinjam'] }}</div>
            <div class="lbl">Dipinjam</div>
        </div>
        <div class="stat-box s-habis">
            <div class="num">{{ $ringkasan['habis'] }}</div>
            <div class="lbl">Stok Habis</div>
        </div>
    </div>

    <!-- Toolbar filter + tombol export (disembunyikan saat print) -->
    <div class="toolbar no-print">
        <form method="GET" action="{{ url('/laporan') }}">
            <label><b>Filter Status:</b></label>
            <select name="status">
                @foreach (['Semua', 'Tersedia', 'Dipinjam', 'Habis'] as $opt)
                    <option value="{{ $opt }}" {{ $status_aktif === $opt ? 'selected' : '' }}>
                        {{ $opt === 'Semua' ? 'Semua Status' : $opt }}
                    </option>
                @endforeach
            </select>
            <button type="submit" class="btn btn-filter">🔍 Terapkan Filter</button>
        </form>
        <div class="toolbar-buttons">
            <a href="{{ url('/laporan/pdf?status=' . $status_aktif . '&mode=stream') }}" target="_blank" class="btn btn-preview">👁 Preview PDF</a>
            <a href="{{ url('/laporan/pdf?status=' . $status_aktif . '&mode=download') }}" class="btn btn-pdf">⬇ Download PDF</a>
            <a href="{{ url('/laporan/excel?status=' . $status_aktif) }}" class="btn btn-excel">📊 Export Excel (CSV)</a>
            <button onclick="window.print()" class="btn btn-print">🖨 Cetak Langsung</button>
        </div>
    </div>

    <!-- Tabel data buku -->
    <table>
        <thead>
            <tr>
                <th style="width:40px">No</th>
                <th style="width:90px">Kode</th>
                <th>Judul Buku</th>
                <th>Penulis</th>
                <th>Kategori</th>
                <th style="width:60px; text-align:center">Stok</th>
                <th style="width:100px">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($buku as $item)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td><code>{{ $item['kode'] }}</code></td>
                <td><strong>{{ $item['judul'] }}</strong></td>
                <td>{{ $item['penulis'] }}</td>
                <td>{{ $item['kategori'] }}</td>
                <td style="text-align:center">{{ $item['stok'] }}</td>
                <td>
                    @php
                        $cls = match($item['status']) {
                            'Tersedia' => 'b-tersedia',
                            'Dipinjam' => 'b-dipinjam',
                            default    => 'b-habis',
                        };
                    @endphp
                    <span class="badge {{ $cls }}">{{ $item['status'] }}</span>
                </td>
            </tr>
            @empty
            <tr><td colspan="7" style="text-align:center;color:#aaa;padding:20px">Tidak ada data untuk filter ini.</td></tr>
            @endforelse
        </tbody>
    </table>

    <!-- Ringkasan -->
    <div class="summary-box">
        <strong>📋 Ringkasan Koleksi:</strong><br>
        Total Judul: <strong>{{ $ringkasan['total_judul'] }}</strong> &nbsp;|&nbsp;
        Total Stok: <strong>{{ $ringkasan['total_stok'] }}</strong> eksemplar &nbsp;|&nbsp;
        Tersedia: <strong>{{ $ringkasan['tersedia'] }}</strong> judul &nbsp;|&nbsp;
        Dipinjam: <strong>{{ $ringkasan['dipinjam'] }}</strong> judul &nbsp;|&nbsp;
        Stok Habis: <strong>{{ $ringkasan['habis'] }}</strong> judul
    </div>

</div>
</body>
</html>
