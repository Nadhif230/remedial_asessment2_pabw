<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Modules\Lamaran\Models\Lamaran;
use Modules\Lowongan\Models\Lowongan;
use Tests\TestCase;

class JobFinderAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_always_creates_a_pelamar(): void
    {
        $response = $this->post(route('register.store'), [
            'name' => 'Pendaftar Baru',
            'email' => 'baru@example.test',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertDatabaseHas('users', [
            'email' => 'baru@example.test',
            'role' => 'pelamar',
        ]);
    }

    public function test_pelamar_cannot_open_admin_lowongan_form(): void
    {
        $pelamar = User::factory()->create(['role' => 'pelamar']);

        $this->actingAs($pelamar)
            ->get(route('lowongan.create'))
            ->assertForbidden();
    }

    public function test_admin_can_manage_lowongan_and_pelamar_only_sees_the_listing(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $response = $this->actingAs($admin)->post(route('lowongan.store'), [
            'posisi' => 'Analis Data',
            'perusahaan' => 'Perusahaan Bandung',
            'lokasi_kerja' => 'Kabupaten Bandung',
            'gaji' => 7000000,
        ]);

        $response->assertRedirect(route('lowongan.index'));
        $lowongan = Lowongan::firstOrFail();

        $this->put(route('lowongan.update', $lowongan), [
            'posisi' => 'Analis Data Senior',
            'perusahaan' => 'Perusahaan Bandung',
            'lokasi_kerja' => 'Kabupaten Bandung',
            'gaji' => 8000000,
        ])->assertRedirect(route('lowongan.index'));
        $this->assertDatabaseHas('lowongans', ['id' => $lowongan->id, 'posisi' => 'Analis Data Senior']);

        $this->actingAs(User::factory()->create(['role' => 'pelamar']))
            ->get(route('lowongan.index'))
            ->assertOk()
            ->assertDontSee('Tambah lowongan')
            ->assertDontSee('Edit');

        $this->actingAs($admin)
            ->delete(route('lowongan.destroy', $lowongan))
            ->assertRedirect(route('lowongan.index'));
        $this->assertDatabaseMissing('lowongans', ['id' => $lowongan->id]);
    }

    public function test_ajax_lamaran_upload_and_owner_scope_are_enforced(): void
    {
        Storage::fake('public');

        $pelamar = User::factory()->create(['role' => 'pelamar']);
        $pelamarLain = User::factory()->create(['role' => 'pelamar']);
        $lowongan = Lowongan::create([
            'posisi' => 'Pengembang Web',
            'perusahaan' => 'Perusahaan Bandung',
            'lokasi_kerja' => 'Kabupaten Bandung',
        ]);
        $lamaranLain = Lamaran::create([
            'user_id' => $pelamarLain->id,
            'lowongan_id' => $lowongan->id,
            'deskripsi_lamaran' => 'Lamaran milik pengguna lain',
        ]);

        $this->actingAs($pelamar)
            ->post(route('lamaran.store'), [
                'lowongan_id' => $lowongan->id,
                'deskripsi_lamaran' => 'Saya tertarik dengan posisi ini.',
                'cv_file' => UploadedFile::fake()->create('lampiran.txt', 100, 'text/plain'),
            ], ['Accept' => 'application/json'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('cv_file');

        $this->actingAs($pelamar)
            ->post(route('lamaran.store'), [
                'lowongan_id' => $lowongan->id,
                'deskripsi_lamaran' => 'Saya tertarik dengan posisi ini.',
                'cv_file' => UploadedFile::fake()->create('cv.pdf', 100, 'application/pdf'),
            ], ['Accept' => 'application/json'])
            ->assertCreated()
            ->assertJsonPath('message', 'Lamaran berhasil dikirim.');

        $lamaran = Lamaran::where('user_id', $pelamar->id)->firstOrFail();
        Storage::disk('public')->assertExists($lamaran->cv_file);

        $this->getJson(route('lamaran.data'))
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.id', $lamaran->id);

        $this->putJson(route('lamaran.update', $lamaran->id), [
            'lowongan_id' => $lowongan->id,
            'deskripsi_lamaran' => 'Deskripsi lamaran diperbarui.',
        ])->assertOk();

        $this->deleteJson(route('lamaran.destroy', $lamaranLain->id))
            ->assertNotFound();

        $this->actingAs(User::factory()->create(['role' => 'admin']))
            ->deleteJson(route('lamaran.destroy', $lamaranLain->id))
            ->assertOk();
    }
}
