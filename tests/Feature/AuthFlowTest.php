<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;

class AuthFlowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Bypass / Mocking respon verifikasi Google reCAPTCHA agar selalu valid saat testing
        Http::fake([
            'https://www.google.com/recaptcha/api/siteverify*' => Http::response(['success' => true], 200),
            'https://www.google.com/recaptcha/api/siteverify'  => Http::response(['success' => true], 200),
        ]);
    }

    /**
     * Helper membuat user dummy langsung dengan data wilayah lengkap
     */
    protected function createTestUser(array $attributes = []): User
    {
        return User::create(array_merge([
            'name'      => 'Existing User',
            'email'     => 'user.lama@gmail.com',
            'password'  => Hash::make('Password123!@#'),
            'provinsi'  => 'JAWA BARAT',
            'kota'      => 'KOTA BANDUNG',
            'kecamatan' => 'COBLONG',
            'kelurahan' => 'DAGO',
        ], $attributes));
    }

    // --- PENGUJIAN REGISTRASI ---

    public function test_registrasi_berhasil_dengan_data_valid()
    {
        $payload = [
            'name'                  => 'Justinus Laksana',
            'email'                 => 'justinus@gmail.com',
            'password'              => 'Password123!@#',
            'password_confirmation' => 'Password123!@#',
            'provinsi'              => 'JAWA BARAT',
            'kota'                  => 'KOTA BANDUNG',
            'kecamatan'             => 'COBLONG',
            'kelurahan'             => 'DAGO',
        ];

        $response = $this->postJson('/api/register', $payload);

        $response->assertStatus(201);
        $this->assertDatabaseHas('users', [
            'email' => 'justinus@gmail.com',
            'name'  => 'Justinus Laksana',
        ]);
    }

    public function test_registrasi_gagal_jika_domain_email_palsu()
    {
        $payload = [
            'name'                  => 'Tester',
            'email'                 => 'disibad2009@qwerty.com',
            'password'              => 'Password123!@#',
            'password_confirmation' => 'Password123!@#',
            'provinsi'              => 'JAWA BARAT',
            'kota'                  => 'KOTA BANDUNG',
            'kecamatan'             => 'COBLONG',
            'kelurahan'             => 'DAGO',
        ];

        $response = $this->postJson('/api/register', $payload);

        $response->assertStatus(422)
                 ->assertJsonValidationErrors(['email']);
    }

    public function test_registrasi_gagal_jika_konfirmasi_password_salah()
    {
        $payload = [
            'name'                  => 'Tester',
            'email'                 => 'tester@gmail.com',
            'password'              => 'Password123!@#',
            'password_confirmation' => 'BedaPassword999!@#',
            'provinsi'              => 'JAWA BARAT',
            'kota'                  => 'KOTA BANDUNG',
            'kecamatan'             => 'COBLONG',
            'kelurahan'             => 'DAGO',
        ];

        $response = $this->postJson('/api/register', $payload);

        $response->assertStatus(422)
                 ->assertJsonValidationErrors(['password']);
    }

    public function test_registrasi_gagal_jika_email_sudah_terdaftar()
    {
        $this->createTestUser([
            'email' => 'user.lama@gmail.com',
        ]);

        $payload = [
            'name'                  => 'User Baru',
            'email'                 => 'user.lama@gmail.com',
            'password'              => 'Password123!@#',
            'password_confirmation' => 'Password123!@#',
            'provinsi'              => 'JAWA BARAT',
            'kota'                  => 'KOTA BANDUNG',
            'kecamatan'             => 'COBLONG',
            'kelurahan'             => 'DAGO',
        ];

        $response = $this->postJson('/api/register', $payload);

        $response->assertStatus(422)
                 ->assertJsonValidationErrors(['email']);
    }

    // --- PENGUJIAN LOGIN & OTP ---

    public function test_login_gagal_jika_password_salah()
    {
        $this->createTestUser([
            'email'    => 'user@gmail.com',
            'password' => Hash::make('Password123!@#'),
        ]);

        $response = $this->postJson('/api/login', [
            'email'                => 'user@gmail.com',
            'password'             => 'PasswordSalah123!@#',
            'g-recaptcha-response' => 'dummy_captcha_token',
        ]);

        $response->assertStatus(401);
    }

    public function test_login_berhasil_memicu_pengiriman_otp()
    {
        $this->createTestUser([
            'email'    => 'user@gmail.com',
            'password' => Hash::make('Password123!@#'),
        ]);

        $response = $this->postJson('/api/login', [
            'email'                => 'user@gmail.com',
            'password'             => 'Password123!@#',
            'g-recaptcha-response' => 'dummy_captcha_token',
        ]);

        $response->assertStatus(200);
    }

    public function test_verifikasi_otp_gagal_jika_kode_salah()
    {
        $user = $this->createTestUser([
            'email' => 'user@gmail.com',
        ]);

        $response = $this->postJson('/api/verify-otp', [
            'email' => $user->email,
            'otp'   => '000000',
        ]);

        $response->assertStatus(400);
    }
}