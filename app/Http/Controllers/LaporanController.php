<?php

namespace App\Http\Controllers;

use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    /**
     * Data simulasi katalog buku E-Perpustakaan Kampus.
     * Filter berdasarkan status ketersediaan: Semua / Tersedia / Dipinjam / Habis
     */
    private function ambilDataBuku(string $status = 'Semua'): array
    {
        $semuaData = [
            [
                'kode'    => 'BK-001',
                'judul'   => 'Pemrograman Laravel: Panduan Lengkap',
                'penulis' => 'Septa Wijaya',
                'kategori'=> 'Teknologi',
                'stok'    => 5,
                'status'  => 'Tersedia',
            ],
            [
                'kode'    => 'BK-002',
                'judul'   => 'Dasar-Dasar Basis Data & SQL',
                'penulis' => 'Budi Santoso',
                'kategori'=> 'Teknologi',
                'stok'    => 0,
                'status'  => 'Habis',
            ],
            [
                'kode'    => 'BK-003',
                'judul'   => 'Algoritma & Struktur Data',
                'penulis' => 'Rina Marlina',
                'kategori'=> 'Ilmu Komputer',
                'stok'    => 3,
                'status'  => 'Tersedia',
            ],
            [
                'kode'    => 'BK-004',
                'judul'   => 'Jaringan Komputer Modern',
                'penulis' => 'Ahmad Fauzi',
                'kategori'=> 'Jaringan',
                'stok'    => 0,
                'status'  => 'Dipinjam',
            ],
            [
                'kode'    => 'BK-005',
                'judul'   => 'Sistem Operasi: Teori & Praktik',
                'penulis' => 'Dina Puspita',
                'kategori'=> 'Ilmu Komputer',
                'stok'    => 8,
                'status'  => 'Tersedia',
            ],
            [
                'kode'    => 'BK-006',
                'judul'   => 'Kecerdasan Buatan & Machine Learning',
                'penulis' => 'Dr. Hendra Kusuma',
                'kategori'=> 'Teknologi',
                'stok'    => 0,
                'status'  => 'Dipinjam',
            ],
            [
                'kode'    => 'BK-007',
                'judul'   => 'Matematika Diskrit untuk Informatika',
                'penulis' => 'Prof. Sari Dewi',
                'kategori'=> 'Matematika',
                'stok'    => 2,
                'status'  => 'Tersedia',
            ],
            [
                'kode'    => 'BK-008',
                'judul'   => 'Keamanan Sistem Informasi',
                'penulis' => 'Yusuf Hidayat',
                'kategori'=> 'Keamanan',
                'stok'    => 0,
                'status'  => 'Habis',
            ],
        ];

        if ($status !== 'Semua') {
            return array_values(array_filter($semuaData, fn ($b) => $b['status'] === $status));
        }

        return $semuaData;
    }

    /** Hitung ringkasan statistik koleksi buku */
    private function hitungRingkasan(array $buku): array
    {
        $totalStok   = array_sum(array_column($buku, 'stok'));
        $tersedia    = count(array_filter($buku, fn ($b) => $b['status'] === 'Tersedia'));
        $dipinjam    = count(array_filter($buku, fn ($b) => $b['status'] === 'Dipinjam'));
        $habis       = count(array_filter($buku, fn ($b) => $b['status'] === 'Habis'));

        return [
            'total_judul' => count($buku),
            'total_stok'  => $totalStok,
            'tersedia'    => $tersedia,
            'dipinjam'    => $dipinjam,
            'habis'       => $habis,
        ];
    }

    // 1. Halaman utama laporan (/laporan)
    public function index(Request $request)
    {
        $status    = $request->query('status', 'Semua');
        $buku      = $this->ambilDataBuku($status);
        $ringkasan = $this->hitungRingkasan($buku);

        return view('laporan_index', [
            'buku'          => $buku,
            'status_aktif'  => $status,
            'ringkasan'     => $ringkasan,
        ]);
    }

    // 2. Export PDF — DomPDF stream() atau download()
    public function exportPdf(Request $request)
    {
        $status    = $request->query('status', 'Semua');
        $mode      = $request->query('mode', 'download'); // 'stream' atau 'download'
        $buku      = $this->ambilDataBuku($status);
        $ringkasan = $this->hitungRingkasan($buku);

        $pdf = Pdf::loadView('laporan_pdf', [
            'buku'         => $buku,
            'status_aktif' => $status,
            'ringkasan'    => $ringkasan,
            'tanggal_cetak'=> date('d F Y'),
        ])->setPaper('a4', 'portrait');

        $namaFile = 'Laporan-Katalog-Buku-' . $status . '-' . date('Ymd') . '.pdf';

        if ($mode === 'stream') {
            return $pdf->stream($namaFile);
        }

        return $pdf->download($namaFile);
    }

    // 3. Export Excel/CSV — Native streamDownload + UTF-8 BOM
    public function exportExcel(Request $request)
    {
        $status    = $request->query('status', 'Semua');
        $buku      = $this->ambilDataBuku($status);
        $ringkasan = $this->hitungRingkasan($buku);

        $namaFile = 'Laporan-Katalog-Buku-' . $status . '-' . date('Ymd') . '.csv';

        $headers = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$namaFile}\"",
        ];

        return response()->streamDownload(function () use ($buku, $ringkasan) {
            $handle = fopen('php://output', 'w');

            // UTF-8 BOM agar Excel Indonesia membaca karakter dengan benar
            fwrite($handle, "\xEF\xBB\xBF");

            // Header kolom (titik koma untuk Excel setting Indonesia)
            fputcsv($handle, ['No', 'Kode Buku', 'Judul Buku', 'Penulis', 'Kategori', 'Stok', 'Status'], ';');

            // Baris data
            $no = 1;
            foreach ($buku as $row) {
                fputcsv($handle, [
                    $no++,
                    $row['kode'],
                    $row['judul'],
                    $row['penulis'],
                    $row['kategori'],
                    $row['stok'],
                    $row['status'],
                ], ';');
            }

            // Baris kosong + rekapitulasi
            fputcsv($handle, [], ';');
            fputcsv($handle, ['', '', '', '', 'TOTAL JUDUL BUKU', '', $ringkasan['total_judul']], ';');
            fputcsv($handle, ['', '', '', '', 'TOTAL STOK', '', $ringkasan['total_stok']], ';');
            fputcsv($handle, ['', '', '', '', 'TERSEDIA', '', $ringkasan['tersedia']], ';');
            fputcsv($handle, ['', '', '', '', 'SEDANG DIPINJAM', '', $ringkasan['dipinjam']], ';');
            fputcsv($handle, ['', '', '', '', 'STOK HABIS', '', $ringkasan['habis']], ';');

            fclose($handle);
        }, $namaFile, $headers);
    }
}
