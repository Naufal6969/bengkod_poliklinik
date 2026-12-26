<?php

namespace App\Http\Controllers;

use App\Models\JadwalPeriksa;
use App\Models\Obat;
use App\Models\Periksa;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class ExportPdfController extends Controller
{
    // ======================================
    // EXPORT PDF ROLE ADMIN
    // ======================================

    public function dokter()
    {
        $dokters = User::query()
            ->with('poli')
            ->where('role', 'dokter')
            ->orderBy('nama')
            ->get();

        $rows = $dokters->map(function ($dokter) {
            return [
                $dokter->id,
                $dokter->nama,
                $dokter->email,
                $dokter->no_ktp ?: '-',
                $dokter->no_hp ?: '-',
                $dokter->alamat ?: '-',
                $dokter->poli?->nama_poli ?: '-',
            ];
        })->all();

        $pdf = Pdf::loadView('exports.pdf.report', [
            'title' => 'Laporan Data Dokter',
            'subtitle' => 'Daftar Dokter Poliklinik',
            'generatedAt' => now()->format('d/m/Y H:i'),
            'headings' => [
                'ID',
                'Nama Dokter',
                'Email',
                'No. KTP',
                'No. HP',
                'Alamat',
                'Poli',
            ],
            'rows' => $rows,
            'rightAlignColumns' => [],
        ])->setPaper('a4', 'landscape');

        return $pdf->download('data-dokter.pdf');
    }

    public function pasien()
    {
        $pasiens = User::query()
            ->where('role', 'pasien')
            ->orderBy('nama')
            ->get();

        $rows = $pasiens->map(function ($pasien) {
            return [
                $pasien->id,
                $pasien->nama,
                $pasien->no_rm ?: '-',
                $pasien->email,
                $pasien->no_ktp ?: '-',
                $pasien->no_hp ?: '-',
                $pasien->alamat ?: '-',
            ];
        })->all();

        $pdf = Pdf::loadView('exports.pdf.report', [
            'title' => 'Laporan Data Pasien',
            'subtitle' => 'Daftar Pasien Poliklinik',
            'generatedAt' => now()->format('d/m/Y H:i'),
            'headings' => [
                'ID',
                'Nama Pasien',
                'No. Rekam Medis',
                'Email',
                'No. KTP',
                'No. HP',
                'Alamat',
            ],
            'rows' => $rows,
            'rightAlignColumns' => [],
        ])->setPaper('a4', 'landscape');

        return $pdf->download('data-pasien.pdf');
    }

    public function obat()
    {
        $obats = Obat::query()
            ->orderBy('nama_obat')
            ->get();

        $rows = $obats->map(function ($obat) {
            return [
                $obat->id,
                $obat->nama_obat,
                $obat->kemasan ?: '-',
                number_format((int) $obat->stok, 0, ',', '.'),
                'Rp ' . number_format((int) $obat->harga, 0, ',', '.'),
            ];
        })->all();

        $pdf = Pdf::loadView('exports.pdf.report', [
            'title' => 'Laporan Data Obat',
            'subtitle' => 'Daftar Obat Poliklinik',
            'generatedAt' => now()->format('d/m/Y H:i'),
            'headings' => [
                'ID',
                'Nama Obat',
                'Kemasan',
                'Stok',
                'Harga',
            ],
            'rows' => $rows,
            'rightAlignColumns' => [3, 4],
        ])->setPaper('a4', 'portrait');

        return $pdf->download('data-obat.pdf');
    }

    // ======================================
    // EXPORT PDF ROLE DOKTER
    // ======================================

    public function jadwalPeriksa()
    {
        $dokter = Auth::user();

        $jadwals = JadwalPeriksa::query()
            ->where('id_dokter', (int) Auth::id())
            ->orderBy('id')
            ->get();

        $rows = $jadwals->map(function ($jadwal) {
            return [
                $jadwal->id,
                $jadwal->hari,
                substr($jadwal->jam_mulai, 0, 5),
                substr($jadwal->jam_selesai, 0, 5),
                $jadwal->status ? 'Aktif' : 'Tidak Aktif',
            ];
        })->all();

        $pdf = Pdf::loadView('exports.pdf.report', [
            'title' => 'Laporan Jadwal Periksa',
            'subtitle' => 'Dokter: ' . ($dokter?->nama ?? '-'),
            'generatedAt' => now()->format('d/m/Y H:i'),
            'headings' => [
                'ID Jadwal',
                'Hari',
                'Jam Mulai',
                'Jam Selesai',
                'Status',
            ],
            'rows' => $rows,
            'rightAlignColumns' => [],
        ])->setPaper('a4', 'portrait');

        return $pdf->download('jadwal-periksa.pdf');
    }

    public function riwayatPasien()
    {
        $dokter = Auth::user();

        $riwayats = Periksa::query()
            ->whereHas(
                'daftarPoli.jadwalPeriksa',
                function ($query) {
                    $query->where('id_dokter', (int) Auth::id());
                }
            )
            ->with([
                'daftarPoli.pasien',
                'daftarPoli.jadwalPeriksa.dokter.poli',
                'detailPeriksas.obat',
            ])
            ->orderByDesc('tgl_periksa')
            ->get();

        $rows = $riwayats->map(function ($periksa) {
            $pendaftaran = $periksa->daftarPoli;

            $daftarObat = $periksa->detailPeriksas
                ->map(function ($detail) {
                    return $detail->obat?->nama_obat;
                })
                ->filter()
                ->implode(', ');

            return [
                $periksa->id,
                $periksa->tgl_periksa
                    ? Carbon::parse($periksa->tgl_periksa)->format('d/m/Y H:i')
                    : '-',
                $pendaftaran?->pasien?->nama ?? '-',
                $pendaftaran?->no_antrian ?? '-',
                $pendaftaran?->jadwalPeriksa?->dokter?->poli?->nama_poli ?? '-',
                $pendaftaran?->keluhan ?: '-',
                $periksa->catatan ?: '-',
                $daftarObat ?: '-',
                'Rp ' . number_format((int) $periksa->biaya_periksa, 0, ',', '.'),
            ];
        })->all();

        $pdf = Pdf::loadView('exports.pdf.report', [
            'title' => 'Laporan Riwayat Pemeriksaan Pasien',
            'subtitle' => 'Dokter: ' . ($dokter?->nama ?? '-'),
            'generatedAt' => now()->format('d/m/Y H:i'),
            'headings' => [
                'ID',
                'Tanggal Periksa',
                'Nama Pasien',
                'No. Antrean',
                'Poli',
                'Keluhan',
                'Catatan Dokter',
                'Obat',
                'Total Biaya',
            ],
            'rows' => $rows,
            'rightAlignColumns' => [8],
        ])->setPaper('a4', 'landscape');

        return $pdf->download('riwayat-pasien.pdf');
    }
}
