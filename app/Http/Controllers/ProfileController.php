<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rules\Password;

class ProfileController extends Controller
{
    public function getProfile(Request $request)
    {
        $user = $request->user();

        return response()->json([
            'message' => 'Data profil berhasil diambil.',
            'user'    => $user,
            'foto_url' => $user->foto ? asset('storage/' . $user->foto) : null
        ], 200);
    }

    public function updateProfile(Request $request)
    {
        $user = $request->user();

        $validator = Validator::make($request->all(), [
            'name'      => 'required|string|max:255',
            'provinsi'  => 'nullable|string',
            'kota'      => 'nullable|string',
            'kecamatan' => 'nullable|string',
            'kelurahan' => 'nullable|string',
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'name.max'      => 'Nama maksimal 255 karakter.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Data tidak valid!',
                'errors'  => $validator->errors()
            ], 422);
        }

        $user->name      = $request->name;
        $user->provinsi  = $request->provinsi;
        $user->kota      = $request->kota;
        $user->kecamatan = $request->kecamatan;
        $user->kelurahan = $request->kelurahan;
        $user->save();

        return response()->json([
            'message' => 'Profil berhasil diperbarui!',
            'user'    => $user
        ], 200);
    }

    public function updatePassword(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'current_password' => 'required|string',
            'new_password'     => ['required', 'confirmed', 'different:current_password', Password::min(12)->mixedCase()->symbols()],
        ], [
            'current_password.required' => 'Password saat ini wajib diisi.',
            'new_password.required'     => 'Password baru wajib diisi.',
            'new_password.min'          => 'Password baru minimal harus 12 karakter.',
            'new_password.confirmed'    => 'Konfirmasi password baru tidak cocok.',
            'new_password.different'    => 'Password baru tidak boleh sama dengan password saat ini.',
            'password.mixed'            => 'Password baru harus mengandung huruf besar dan huruf kecil.',
            'password.symbols'          => 'Password baru harus mengandung setidaknya satu simbol (@, #, $, dll).',
            'password.numbers'          => 'Password baru harus mengandung setidaknya satu angka.',
            'password.letters'          => 'Password baru harus mengandung setidaknya satu huruf.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Data tidak valid!',
                'errors'  => $validator->errors()
            ], 422);
        }

        $user = $request->user();

        if (!Hash::check($request->current_password, $user->password)) {
            return response()->json([
                'message' => 'Password saat ini salah!'
            ], 400);
        }

        $user->password = Hash::make($request->new_password);
        $user->save();

        return response()->json(['message' => 'Password berhasil diperbarui!'], 200);
    }

    public function updateFoto(Request $request)
    {
        $user = $request->user();

        $validator = Validator::make($request->all(), [
            'foto' => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
        ], [
            'foto.required' => 'File foto wajib diunggah.',
            'foto.image'    => 'File harus berupa gambar.',
            'foto.mimes'    => 'Format gambar harus jpeg, png, jpg, atau webp !',
            'foto.max'      => 'Ukuran foto maksimal 2MB.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'File tidak valid!',
                'errors'  => $validator->errors()
            ], 422);
        }

        if ($request->hasFile('foto')) {
            if ($user->foto && Storage::disk('public')->exists($user->foto)) {
                Storage::disk('public')->delete($user->foto);
            }

            $path = $request->file('foto')->store('avatars', 'public');

            $user->foto = $path;
            $user->save();

            return response()->json([
                'message'  => 'Foto profil berhasil diperbarui!',
                'foto_url' => asset('storage/' . $user->foto)
            ], 200);
        }

        return response()->json(['message' => 'Tidak ada file yang diunggah'], 400);
    }

    public function hapusFoto(Request $request)
    {
        $user = $request->user();

        if ($user->foto) {
            if (Storage::disk('public')->exists($user->foto)) {
                Storage::disk('public')->delete($user->foto);
            }

            $user->foto = null;
            $user->save();

            return response()->json(['message' => 'Foto profil berhasil dihapus!'], 200);
        }

        return response()->json(['message' => 'Tidak ada foto untuk dihapus'], 400);
    }

    public function requestEmailOtp(Request $request)
    {
        $user = $request->user();

        $validator = Validator::make($request->all(), [
            'current_password' => 'required',
            'new_email'     => ['required', 'string', 'email:rfc', 'max:255', 'unique:users,email', 'regex:/^[a-zA-Z0-9._%+-]+@(gmail\.com|yahoo\.com|outlook\.com|hotmail\.com|icloud\.com)$/i'],
        ], [
            'current_password.required' => 'Password saat ini wajib diisi.',
            'new_email.required'        => 'Email baru wajib diisi.',
            'new_email.regex'           => 'Gunakan domain email resmi (seperti @gmail.com, atau @yahoo.com).',
            'new_email.email'           => 'Format email tidak valid.',
            'new_email.unique'          => 'Email tersebut sudah digunakan akun lain.',
            'new_email.different'       => 'Email baru tidak boleh sama dengan email saat ini.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Data tidak valid!',
                'errors'  => $validator->errors()
            ], 422);
        }

        if (!Hash::check($request->current_password, $user->password)) {
            return response()->json(['message' => 'Password saat ini salah!'], 400);
        }
        $otp = random_int(10000000, 99999999);
        $hashedOtp = Hash::make($otp);

        Cache::put('change_email_otp_' . $user->id, [
            'otp'       => $hashedOtp,
            'new_email' => $request->new_email,
        ], now()->addMinutes(1));
        try {
            Mail::send('emails.otp', ['otp' => $otp], function ($message) use ($request) {
                $message->to($request->new_email)
                    ->subject('Kode Verifikasi Email Anda');
            });
        } catch (\Exception $e) {
            return response()->json(['message' => 'Gagal mengirim email verifikasi.'], 500);
        }

        return response()->json(['message' => 'Kode OTP berhasil dikirim ke email baru Anda.'], 200);
    }

    public function verifyEmailOtp(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'otp' => 'required|digits:8',
        ], [
            'otp.required' => 'Kode OTP wajib diisi.',
            'otp.digits'   => 'Kode OTP harus 8 digit angka.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Data tidak valid!',
                'errors'  => $validator->errors()
            ], 422);
        }

        $user = $request->user();
        $cacheKey = 'change_email_otp_' . $user->id;
        $cacheData = Cache::get($cacheKey);

        if (!$cacheData) {
            return response()->json(['message' => 'Kode OTP sudah kadaluarsa atau tidak valid.'], 400);
        }

        if (!Hash::check($request->otp, $cacheData['otp'])) {
            return response()->json(['message' => 'Kode OTP yang dimasukkan salah!'], 400);
        }

        $user->email = $cacheData['new_email'];
        $user->save();

        Cache::forget($cacheKey);

        return response()->json([
            'message'   => 'Email berhasil diperbarui!',
            'new_email' => $user->email
        ], 200);
    }

    public function deleteAkun(Request $request)
    {
        $request->validate([
            'password' => 'required|string',
        ]);

        $user = $request->user();

        if (!hash::check($request->password, $user->password)) {
            return response()->json([
                'message' => 'Password yang anda masukkan salah!',
            ], 422);
        }

        try {
            /** @var \Illuminate\Contracts\Auth\StatefulGuard $auth */
            $auth = auth('api');

            DB::transaction(function () use ($user, $auth) {
                $auth->logout();

                $user->delete();
            });

            return response()->json([
                'message' => 'Akun Anda telah berhasil dihapus secara permanen.'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Gagal memproses penghapusan akun. Silakan coba lagi.'
            ], 500);
        }
    }
}
