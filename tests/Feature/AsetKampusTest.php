<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class AsetKampusTest extends TestCase
{
    use RefreshDatabase;

    // 1. Menguji login Admin
    public function test_admin_dapat_login(): void
    {
        $admin = User::factory()->create([
            'name' => 'Admin Test',
            'email' => 'admin@test.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        $response = $this->post('/login/admin', [
            'email' => 'admin@test.com',
            'password' => 'password123',
        ]);

        $response->assertRedirect('/admin/dashboard');
        $this->assertAuthenticatedAs($admin);
    }

    // 2. Menguji hak akses Dashboard Admin
    public function test_peminjam_tidak_bisa_masuk_dashboard_admin(): void
    {
        $peminjam = User::factory()->create([
            'role' => 'peminjam',
        ]);

        $response = $this->actingAs($peminjam)
            ->get('/admin/dashboard');

        $response->assertForbidden();
    }

    // 3. Menguji API daftar aset
    public function test_api_dapat_menampilkan_daftar_aset(): void
    {
        $response = $this->getJson('/api/v1/asets');

        $response->assertOk()
            ->assertJson([
                'success' => true,
                'message' => 'Daftar aset berhasil diambil.',
            ])
            ->assertJsonStructure([
                'success',
                'message',
                'data',
                'pagination',
            ]);
    }

    // 4. Menguji CRUD aset melalui API
    public function test_admin_dapat_melakukan_crud_aset_melalui_api(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
        ]);

        Sanctum::actingAs($admin);

        $referensi = $this->buatReferensiAset();

        // Create
        $this->postJson('/api/v1/asets', [
            'kategori_aset_id' => $referensi['kategori'],
            'lokasi_id' => $referensi['lokasi'],
            'kode_aset' => 'TEST-001',
            'nama_aset' => 'Laptop Pengujian',
            'deskripsi' => 'Aset untuk pengujian otomatis',
            'kondisi' => 'baik',
            'status' => 'tersedia',
        ])->assertCreated()
            ->assertJson([
                'success' => true,
            ]);

        $asetId = DB::table('asets')
            ->where('kode_aset', 'TEST-001')
            ->value('id');

        $this->assertDatabaseHas('asets', [
            'id' => $asetId,
            'nama_aset' => 'Laptop Pengujian',
        ]);

        // Read
        $this->getJson('/api/v1/asets/' . $asetId)
            ->assertOk()
            ->assertJson([
                'success' => true,
            ]);

        // Update
        $this->putJson('/api/v1/asets/' . $asetId, [
            'kategori_aset_id' => $referensi['kategori'],
            'lokasi_id' => $referensi['lokasi'],
            'kode_aset' => 'TEST-001',
            'nama_aset' => 'Laptop Hasil Update',
            'deskripsi' => 'Data aset sudah diubah',
            'kondisi' => 'baik',
            'status' => 'tersedia',
        ])->assertOk()
            ->assertJson([
                'success' => true,
            ]);

        $this->assertDatabaseHas('asets', [
            'id' => $asetId,
            'nama_aset' => 'Laptop Hasil Update',
        ]);

        // Delete
        $this->deleteJson('/api/v1/asets/' . $asetId)
            ->assertOk()
            ->assertJson([
                'success' => true,
            ]);

        $this->assertDatabaseMissing('asets', [
            'id' => $asetId,
        ]);
    }

    // 5. Menguji aturan bisnis peminjaman
    public function test_peminjam_boleh_meminjam_aset_yang_tersedia_dan_baik(): void
    {
        $peminjam = User::factory()->create([
            'role' => 'peminjam',
        ]);

        $referensi = $this->buatReferensiAset();

        $asetId = DB::table('asets')->insertGetId([
            'kategori_aset_id' => $referensi['kategori'],
            'lokasi_id' => $referensi['lokasi'],
            'kode_aset' => 'TEST-002',
            'nama_aset' => 'Komputer Pengujian',
            'deskripsi' => 'Aset untuk pengujian peminjaman',
            'kondisi' => 'baik',
            'status' => 'tersedia',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        Sanctum::actingAs($peminjam);

        $response = $this->postJson(
            '/api/v1/asets/' . $asetId . '/cek-peminjaman'
        );

        $response->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.boleh_dipinjam', true);
    }

    // Membuat data kategori dan lokasi untuk kebutuhan pengujian
    private function buatReferensiAset(): array
    {
        $kategori = DB::table('kategori_asets')->insertGetId([
            'nama_kategori' => 'Elektronik Test',
            'deskripsi' => 'Kategori untuk pengujian',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $lokasi = DB::table('lokasis')->insertGetId([
            'nama_lokasi' => 'Ruang Test',
            'keterangan' => 'Lokasi untuk pengujian',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return [
            'kategori' => $kategori,
            'lokasi' => $lokasi,
        ];
    }
}
