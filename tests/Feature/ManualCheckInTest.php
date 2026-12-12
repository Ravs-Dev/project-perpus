<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\QrSession;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ManualCheckInTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_record_a_student_entry_with_nim_and_pin(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $student = User::factory()->create([
            'nim' => '202400123',
            'role' => 'mahasiswa',
            'pin_manual' => '123456',
        ]);

        $this->actingAs($admin)
            ->postJson('/admin/scan/manual-check-in', [
                'nim' => '202400123',
                'pin_manual' => '123456',
            ])
            ->assertOk()
            ->assertJsonPath('status', 'success');

        $this->assertDatabaseHas('visitor_logs', [
            'user_id' => $student->id,
            'metode' => 'pin',
        ]);
    }

    public function test_wrong_nim_or_pin_does_not_record_an_entry(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        User::factory()->create([
            'nim' => '202400123',
            'role' => 'mahasiswa',
            'pin_manual' => '123456',
        ]);

        $this->actingAs($admin)
            ->postJson('/admin/scan/manual-check-in', [
                'nim' => '202400123',
                'pin_manual' => '000000',
            ])
            ->assertUnprocessable()
            ->assertJsonPath('message', 'NIM atau PIN tidak cocok.');

        $this->assertDatabaseCount('visitor_logs', 0);
    }

    public function test_manual_entry_is_limited_to_admin_users(): void
    {
        $student = User::factory()->create(['role' => 'mahasiswa']);

        $this->actingAs($student)
            ->postJson('/admin/scan/manual-check-in', [
                'nim' => '202400123',
                'pin_manual' => '123456',
            ])
            ->assertForbidden();
    }

    public function test_admin_can_check_in_a_student_using_the_member_qr_token(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $student = User::factory()->create([
            'nim' => '202400456',
            'role' => 'mahasiswa',
            'member_qr_token' => 'MBR-TEST456',
        ]);

        $this->actingAs($admin)
            ->postJson('/admin/scan/verify', ['qr_code' => 'MBR-TEST456'])
            ->assertOk()
            ->assertJsonPath('type', 'masuk');

        $this->assertDatabaseHas('visitor_logs', [
            'user_id' => $student->id,
            'metode' => 'qr',
        ]);
    }

    public function test_empty_qr_input_cannot_create_an_entry_for_a_user_without_a_token(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        User::factory()->create([
            'role' => 'mahasiswa',
            'member_qr_token' => null,
        ]);

        $this->actingAs($admin)
            ->postJson('/admin/scan/verify', [])
            ->assertUnprocessable();

        $this->assertDatabaseCount('visitor_logs', 0);
    }

    public function test_student_qr_session_route_creates_a_session_without_unknown_columns(): void
    {
        $student = User::factory()->create(['role' => 'mahasiswa']);
        $book = Book::create([
            'kode_buku' => 'BK-TEST01',
            'judul' => 'Buku Uji',
            'penulis' => 'Penulis Uji',
            'kategori' => 'Umum',
            'lokasi_rak' => 'A-01',
            'stok' => 1,
        ]);

        $this->actingAs($student)
            ->postJson('/mahasiswa/qr-session', [
                'book_id' => $book->id,
                'jenis' => 'pinjam',
            ])
            ->assertOk()
            ->assertJsonStructure(['token', 'expires_at']);

        $this->assertDatabaseHas('qr_sessions', [
            'user_id' => $student->id,
            'book_id' => $book->id,
            'jenis' => 'pinjam',
            'status' => 'aktif',
        ]);
    }

    public function test_admin_can_scan_a_verification_qr_session_to_record_a_student_entry(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $student = User::factory()->create([
            'nim' => '202400789',
            'role' => 'mahasiswa',
        ]);
        $session = QrSession::create([
            'user_id' => $student->id,
            'book_id' => null,
            'token' => 'QR-ENTRY-TEST01',
            'jenis' => 'verifikasi',
            'status' => 'aktif',
            'expires_at' => now()->addMinutes(5),
        ]);

        $this->actingAs($admin)
            ->postJson('/admin/scan/verify', ['qr_code' => $session->token])
            ->assertOk()
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('type', 'masuk');

        $this->assertDatabaseHas('visitor_logs', [
            'user_id' => $student->id,
            'metode' => 'qr',
        ]);
        $this->assertDatabaseHas('qr_sessions', [
            'id' => $session->id,
            'status' => 'selesai',
        ]);
    }

    public function test_admin_can_process_an_active_book_loan_qr_session(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $student = User::factory()->create(['role' => 'mahasiswa']);
        $book = Book::create([
            'kode_buku' => 'BK-SCAN01',
            'judul' => 'Buku Uji Scan',
            'penulis' => 'Penulis Uji',
            'kategori' => 'Umum',
            'lokasi_rak' => 'A-01',
            'stok' => 1,
        ]);
        $session = QrSession::create([
            'user_id' => $student->id,
            'book_id' => $book->id,
            'token' => 'QR-SCAN-TEST01',
            'jenis' => 'pinjam',
            'status' => 'aktif',
            'expires_at' => now()->addMinutes(5),
        ]);

        $this->actingAs($admin)
            ->postJson('/admin/scan/verify', ['qr_code' => $session->token])
            ->assertOk()
            ->assertJsonPath('status', 'success');

        $this->assertDatabaseHas('loans', [
            'user_id' => $student->id,
            'book_id' => $book->id,
            'status' => 'dipinjam',
        ]);
        $this->assertDatabaseHas('books', ['id' => $book->id, 'stok' => 0]);
        $this->assertDatabaseHas('qr_sessions', [
            'id' => $session->id,
            'status' => 'selesai',
        ]);
    }
}
