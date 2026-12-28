<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Category;
use App\Models\Complaint;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ComplaintApiTest extends TestCase
{
    use RefreshDatabase;

    private function createMasyarakat(): User
    {
        return User::create([
            'name' => 'Masyarakat Uji',
            'email' => 'masyarakat@example.test',
            'password' => 'password123',
            'role' => 'masyarakat',
        ]);
    }

    private function createAdmin(): User
    {
        return User::create([
            'name' => 'Admin Uji',
            'email' => 'admin@example.test',
            'password' => 'password123',
            'role' => 'admin',
        ]);
    }

    private function createCategory(): Category
    {
        return Category::create([
            'nama_kategori' => 'Jalan',
            'deskripsi' => 'Kerusakan jalan umum',
        ]);
    }

    private function createComplaint(
        User $user,
        Category $category,
        string $status = 'pending'
    ): Complaint {
        return Complaint::create([
            'user_id' => $user->id,
            'category_id' => $category->id,
            'judul' => 'Jalan rusak',
            'isi' => 'Terdapat kerusakan jalan umum.',
            'lokasi' => 'Jalan Merdeka',
            'status' => $status,
        ]);
    }

    // U01: Masyarakat membuat laporan valid.

    public function test_u01_masyarakat_can_create_complaint(): void
    {
        $user = $this->createMasyarakat();
        $category = $this->createCategory();

        $response = $this->actingAs($user, 'sanctum')
            ->postJson('/api/complaints', [
                'category_id' => $category->id,
                'judul' => 'Jalan rusak',
                'isi' => 'Terdapat kerusakan jalan umum.',
                'lokasi' => 'Jalan Merdeka',
            ]);

        $response->assertCreated()
            ->assertJsonPath('data.status', 'pending');

        $this->assertDatabaseHas('complaints', [
            'judul' => 'Jalan rusak',
            'status' => 'pending',
        ]);
    }

    // U02: Tidak boleh menyelesaikan laporan tanpa tanggapan.

    public function test_u02_admin_cannot_complete_without_response(): void
    {
        $admin = $this->createAdmin();
        $user = $this->createMasyarakat();
        $category = $this->createCategory();

        $complaint = $this->createComplaint($user, $category);

        $response = $this->actingAs($admin, 'sanctum')
            ->patchJson(
                "/api/complaints/{$complaint->id}/status",
                ['status' => 'completed']
            );

        $response->assertUnprocessable();

        $this->assertDatabaseHas('complaints', [
            'id' => $complaint->id,
            'status' => 'pending',
        ]);
    }

    // U03: Isi laporan kurang dari 10 karakter.

    public function test_u03_invalid_complaint_is_rejected(): void
    {
        $user = $this->createMasyarakat();
        $category = $this->createCategory();

        $response = $this->actingAs($user, 'sanctum')
            ->postJson('/api/complaints', [
                'category_id' => $category->id,
                'judul' => '',
                'isi' => 'Pendek',
                'lokasi' => 'Jalan Merdeka',
            ]);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors([
                'judul',
                'isi',
            ]);

        $this->assertDatabaseCount('complaints', 0);
    }

    // U04: API privat tidak dapat diakses tanpa token.

    public function test_u04_complaints_require_authentication(): void
    {
        $this->getJson('/api/complaints')
            ->assertUnauthorized();
    }

    // U05: Masyarakat tidak boleh mengubah status.

    public function test_u05_masyarakat_cannot_update_status(): void
    {
        $user = $this->createMasyarakat();
        $category = $this->createCategory();

        $complaint = $this->createComplaint($user, $category);

        $response = $this->actingAs($user, 'sanctum')
            ->patchJson(
                "/api/complaints/{$complaint->id}/status",
                ['status' => 'completed']
            );

        $response->assertForbidden();

        $this->assertDatabaseHas('complaints', [
            'id' => $complaint->id,
            'status' => 'pending',
        ]);
    }

    // U06: Admin memberi tanggapan lalu menyelesaikan laporan.

    public function test_u06_admin_can_respond_and_complete_complaint(): void
    {
        $admin = $this->createAdmin();
        $user = $this->createMasyarakat();
        $category = $this->createCategory();

        $complaint = $this->createComplaint($user, $category);

        $response = $this->actingAs($admin, 'sanctum')
            ->postJson(
                "/api/complaints/{$complaint->id}/responses",
                [
                    'isi_tanggapan' => 'Laporan telah diperiksa.',
                ]
            );

        $response->assertCreated();

        $this->assertDatabaseHas('responses', [
            'complaint_id' => $complaint->id,
            'user_id' => $admin->id,
        ]);

        $this->actingAs($admin, 'sanctum')
            ->patchJson(
                "/api/complaints/{$complaint->id}/status",
                ['status' => 'completed']
            )
            ->assertOk();

        $this->assertDatabaseHas('complaints', [
            'id' => $complaint->id,
            'status' => 'completed',
        ]);

        $this->assertDatabaseHas('complaint_logs', [
            'complaint_id' => $complaint->id,
            'status_baru' => 'completed',
        ]);
    }

    // U07: Pencarian kosong dan reset filter.

    public function test_u07_search_returns_empty_and_reset_returns_data(): void
    {
        $user = $this->createMasyarakat();
        $category = $this->createCategory();

        $this->createComplaint($user, $category);

        $this->actingAs($user, 'sanctum')
            ->getJson('/api/complaints?q=KATA_TIDAK_ADA')
            ->assertOk()
            ->assertJsonPath('total', 0);

        $this->getJson('/api/complaints')
            ->assertOk()
            ->assertJsonPath('total', 1);
    }

    // U08: Pengguna dapat membuat laporan melalui API.

    public function test_u08_mobile_api_can_create_complaint(): void
    {
        $user = $this->createMasyarakat();
        $category = $this->createCategory();

        $response = $this->actingAs($user, 'sanctum')
            ->postJson('/api/complaints', [
                'category_id' => $category->id,
                'judul' => 'Lampu jalan mati',
                'isi' => 'Lampu penerangan jalan tidak menyala.',
                'lokasi' => 'Jalan Ahmad Yani',
            ]);

        $response->assertCreated();

        $this->assertDatabaseHas('complaints', [
            'judul' => 'Lampu jalan mati',
            'user_id' => $user->id,
        ]);
    }
}
