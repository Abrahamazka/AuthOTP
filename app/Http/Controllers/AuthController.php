<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Cache;
use App\Mail\OtpMail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rules\Password;
use Illuminate\Support\Facades\Http;
use Tymon\JWTAuth\Facades\JWTAuth;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $validatedData = $request->validate([
            'name'      => 'required|string|max:255',
            'email'     => ['required', 'string', 'email:rfc', 'max:255', 'unique:users,email', 'regex:/^[a-zA-Z0-9._%+-]+@(gmail\.com|yahoo\.com|outlook\.com|hotmail\.com|icloud\.com)$/i'],
            'password'  => ['required', 'confirmed', Password::min(12)->mixedCase()->symbols()],
            'provinsi'  => 'required|string',
            'kota'      => 'required|string',
            'kecamatan' => 'required|string',
            'kelurahan' => 'required|string',
        ], [
            'name.required'      => 'Nama lengkap wajib diisi.',
            'email.required'     => 'Email wajib diisi.',
            'email.email'        => 'Format email tidak valid.',
            'email.regex'        => 'Gunakan domain email resmi (seperti @gmail.com, atau @yahoo.com).',
            'email.unique'       => 'Email ini sudah terdaftar. Silakan gunakan email lain.',
            'password.required'  => 'Password wajib diisi.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
            'password.min'       => 'Password minimal harus 12 karakter.',
            'password.mixed'     => 'Password harus mengandung huruf besar dan huruf kecil.',
            'password.symbols'   => 'Password harus mengandung setidaknya satu simbol (@, #, $, dll).',
            'provinsi.required'  => 'Provinsi wajib dipilih.',
            'kota.required'      => 'Kota / Kabupaten wajib dipilih.',
            'kecamatan.required' => 'Kecamatan wajib dipilih.',
            'kelurahan.required' => 'Kelurahan wajib dipilih.',
        ]);

        $validatedData['password'] = Hash::make($validatedData['password']);
        $user = User::create($validatedData);

        return response()->json(['message' => 'Register berhasil', 'user' => $user], 201);
    }

    public function login(Request $request)
    {
        $request->validate([
            'email'                => 'required|string|email',
            'password'             => 'required',
            'g-recaptcha-response' => 'required|string',
        ], [
            'email.required'                => 'Email wajib diisi.',
            'email.email'                   => 'Format email tidak valid.',
            'email.exists'                  => 'Email tidak terdaftar di sistem kami.',
            'password.required'             => 'Password wajib diisi.',
        ]);

        $googleResponse = Http::asForm()->post('https://www.google.com/recaptcha/api/siteverify', [
            'secret'   => env('RECAPTCHA_SECRET'),
            'response' => $request->input('g-recaptcha-response'),
        ]);

        $result = $googleResponse->json();

        if (!($result['success'] ?? false)) {
            return response()->json(['message' => 'Captcha tidak valid atau kedaluwarsa!'], 422);
        }

        $credentials = $request->only('email', 'password');

        if (!$token = auth('api')->attempt($credentials)) {
            return response()->json(['message' => 'Email atau Password salah!'], 401);
        }

        $user = auth('api')->user();


        return response()->json(['status' => 'sukses', 'message' => 'Login berhasil', 'token' => $token, 'user' => $user], 200);
    }

    public function loginOtp(Request $request)
    {
        $request->validate([
            'email'                => 'required|email|exists:users,email',
            'g-recaptcha-response' => 'required|string',
        ], [
            'email.required'                => 'Email wajib diisi.',
            'email.email'                   => 'Format email tidak valid.',
            'email.exists'                  => 'Email ini belum terdaftar. Silakan register terlebih dahulu.',
        ]);

        $googleResponse = Http::asForm()->post('https://www.google.com/recaptcha/api/siteverify', [
            'secret'   => env('RECAPTCHA_SECRET'),
            'response' => $request->input('g-recaptcha-response'),
        ]);

        $result = $googleResponse->json();

        if (!($result['success'] ?? false)) {
            return response()->json(['message' => 'Captcha salah!'], 422);
        }

        $user = User::where('email', $request->email)->first();

        $otp = random_int(100000, 999999);

        $hashedotp = Hash::make($otp);

        Cache::put('otp_' . $user->email, $hashedotp, now()->addMinutes(1));

        Mail::to($user->email)->send(new OtpMail($otp));

        return response()->json(['message' => 'Cek kode OTP di email anda'], 200);
    }

    public function requestOtp(Request $request)
    {
        $request->validate([
            'email' => 'required|string|email|exists:users,email',
            'g-recaptcha-response' => 'required|string',
        ], [
            'email.required'                => 'Email wajib diisi.',
            'email.email'                   => 'Format email tidak valid.',
            'email.exists'                  => 'Email ini belum terdaftar. Silakan register terlebih dahulu.',
        ]);

        $googleResponse = Http::asForm()->post('https://www.google.com/recaptcha/api/siteverify', [
            'secret'   => env('RECAPTCHA_SECRET'),
            'response' => $request->input('g-recaptcha-response'),
        ]);

        $result = $googleResponse->json();

        if (!($result['success'] ?? false)) {
            return response()->json(['message' => 'Captcha salah!'], 422);
        }

        $user = User::where('email', $request->email)->first();

        $otp = random_int(10000000, 99999999);
        $hashedotp = Hash::make($otp);

        Cache::put('otp_' . $user->email, $hashedotp, now()->addMinutes(1));
        Mail::to($user->email)->send(new OtpMail($otp));

        return response()->json(['message' => 'Cek kode OTP di email anda'], 200);
    }

    public function resendOtp(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
        ]);

        $user = User::where('email', $request->email)->first();

        $otp = random_int(10000000, 99999999);
        $hashedotp = Hash::make($otp);

        Cache::put('otp_' . $user->email, $hashedotp, now()->addMinutes(1));
        Mail::to($user->email)->send(new OtpMail($otp));

        return response()->json(['status'  => 'sukses', 'message' => 'Kode OTP baru berhasil dikirim ke email Anda'], 200);
    }
    public function verifyOtp(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'otp' => 'required|numeric',
        ]);

        $simpanOtphash = Cache::get('otp_' . $request->email);

        if (!$simpanOtphash || !Hash::check($request->otp, $simpanOtphash)) {
            return response()->json(['message' => 'Kode OTP tidak valid'], 400);
        }

        Cache::forget('otp_' . $request->email);

        $user = User::where('email', $request->email)->first();

        $token = auth('api')->login($user);

        return response()->json(['status' => 'sukses', 'message' => 'Login berhasil', 'token' => $token, 'user' => $user], 200);
    }

    public function logout()
    {
        try {
            auth('api')->logout();
        } catch (\Exception $e) {
        }
        return response()->json(['status' => 'sukses', 'message' => 'Logout berhasil'], 200);
    }
}
