<?php

namespace Tests\Feature;

use App\Models\DaftarPoli;
use App\Models\DetailPeriksa;
use App\Models\JadwalPeriksa;
use App\Models\Obat;
use App\Models\Periksa;
use App\Models\Poli;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExportPdfTest extends TestCase
{
    use RefreshDatabase;

    private int $nomorUser = 0;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    private function buatUser(string $role, ?int $idPoli = null): User
    {
        $this->nomorUser++;

        return User::create([
            'nama' => 'User ' . $role . ' ' . $this->nomorUser,
            'email' => 'pdf-' . $role . '-' . $this->nomorUser . '@example.test',
            'password' => 'Password123!',
            'role' => $role,
            'id_poli' => $idPoli,
        ]);
    }

    public function test_admin_dapat_export_pdf_dokter_pasien_dan_obat(): void
    {
        $admin = $this->buatUser('admin');
        $poli = Poli::create([
            'nama_poli' => 'Poli Umum',
            'keterangan' => 'Layanan umum',
        ]);
        $this->buatUser('dokter', $poli->id);
        $this->buatUser('pasien');

        Obat::create([
            'nama_obat' => 'Paracetamol',
            'kemasan' => 'Strip 10 Tablet',
            'stok' => 50,
            'harga' => 12000,
        ]);

        $endpoints = [
            'export.pdf.admin.dokter' => 'data-dokter.pdf',
            'export.pdf.admin.pasien' => 'data-pasien.pdf',
            'export.pdf.admin.obat' => 'data-obat.pdf',
        ];

        foreach ($endpoints as $routeName => $filename) {
            $response = $this->actingAs($admin)->get(route($routeName));

            $response->assertOk();
            $this->assertStringContainsString(
                'application/pdf',
                (string) $response->headers->get('content-type')
            );
            $this->assertStringContainsString(
                $filename,
                (string) $response->headers->get('content-disposition')
            );
            $this->assertStringStartsWith('%PDF-', $response->getContent());
        }
    }

    public function test_dokter_dapat_export_pdf_jadwal_dan_riwayat_pasien(): void
    {
        $poli = Poli::create([
            'nama_poli' => 'Poli Gigi',
            'keterangan' => 'Layanan gigi',
        ]);
        $dokter = $this->buatUser('dokter', $poli->id);
        $pasien = $this->buatUser('pasien');

        $jadwal = JadwalPeriksa::create([
            'id_dokter' => $dokter->id,
            'hari' => 'Selasa',
            'jam_mulai' => '09:00',
            'jam_selesai' => '13:00',
            'status' => 1,
        ]);

        $daftarPoli = DaftarPoli::create([
            'id_pasien' => $pasien->id,
            'id_jadwal' => $jadwal->id,
            'keluhan' => 'Sakit gigi',
            'no_antrian' => 1,
        ]);

        $obat = Obat::create([
            'nama_obat' => 'Asam Mefenamat',
            'kemasan' => 'Strip 10 Kaplet',
            'stok' => 30,
            'harga' => 15000,
        ]);

        $periksa = Periksa::create([
            'id_daftar_poli' => $daftarPoli->id,
            'tgl_periksa' => now(),
            'catatan' => 'Minum obat setelah makan',
            'biaya_periksa' => 165000,
        ]);

        DetailPeriksa::create([
            'id_periksa' => $periksa->id,
            'id_obat' => $obat->id,
        ]);

        $endpoints = [
            'export.pdf.dokter.jadwal' => 'jadwal-periksa.pdf',
            'export.pdf.dokter.riwayat' => 'riwayat-pasien.pdf',
        ];

        foreach ($endpoints as $routeName => $filename) {
            $response = $this->actingAs($dokter)->get(route($routeName));

            $response->assertOk();
            $this->assertStringContainsString(
                'application/pdf',
                (string) $response->headers->get('content-type')
            );
            $this->assertStringContainsString(
                $filename,
                (string) $response->headers->get('content-disposition')
            );
            $this->assertStringStartsWith('%PDF-', $response->getContent());
        }
    }

    public function test_hak_akses_export_pdf_dibatasi_berdasarkan_role(): void
    {
        $admin = $this->buatUser('admin');
        $dokter = $this->buatUser('dokter');
        $pasien = $this->buatUser('pasien');

        $this->actingAs($dokter)->get(route('export.pdf.admin.dokter'))->assertForbidden();
        $this->actingAs($pasien)->get(route('export.pdf.admin.pasien'))->assertForbidden();
        $this->actingAs($pasien)->get(route('export.pdf.admin.obat'))->assertForbidden();

        $this->actingAs($admin)->get(route('export.pdf.dokter.jadwal'))->assertForbidden();
        $this->actingAs($pasien)->get(route('export.pdf.dokter.riwayat'))->assertForbidden();
    }

    public function test_tombol_export_pdf_tampil_di_halaman_admin_dan_dokter(): void
    {
        $admin = $this->buatUser('admin');
        $dokter = $this->buatUser('dokter');

        $this->actingAs($admin)->get(route('dokter.index'))
            ->assertOk()
            ->assertSee(route('export.pdf.admin.dokter'))
            ->assertSee('Export PDF');

        $this->actingAs($admin)->get(route('pasien.index'))
            ->assertOk()
            ->assertSee(route('export.pdf.admin.pasien'))
            ->assertSee('Export PDF');

        $this->actingAs($admin)->get(route('obat.index'))
            ->assertOk()
            ->assertSee(route('export.pdf.admin.obat'))
            ->assertSee('Export PDF');

        $this->actingAs($dokter)->get(route('jadwal-periksa.index'))
            ->assertOk()
            ->assertSee(route('export.pdf.dokter.jadwal'))
            ->assertSee('Export PDF');

        $this->actingAs($dokter)->get(route('riwayat-pasien.index'))
            ->assertOk()
            ->assertSee(route('export.pdf.dokter.riwayat'))
            ->assertSee('Export PDF');
    }
}
