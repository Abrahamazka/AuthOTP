<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use  Illuminate\Support\Facades\Validator;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;

class AdminController extends Controller
{
    public function getAllUsers()
    {
        $users = User::orderBy('created_at', 'desc')->get();

        return response()->json(['message' => 'Berhasil mengambil data', 'data' => $users], 200);
    }
    public function deleteUser($id)
    {
        $user = User::find($id);

        if (!$user) {
            return response()->json(['message' => 'Target tidak ditemukan!'], 404);
        }

        if ($user->foto) {
            Storage::disk('public')->delete($user->foto);
        }

        $user->delete();

        return response()->json(['message' => 'Akun berhasil Dihapus!'], 200);
    }

    public function ubahRole(Request $request, $id)
    {
        /** @var \Illuminate\Contracts\Auth\StatefulGuard $auth */
        $auth = auth('api');

        if ((int)$id === $auth->id()) {
            return response()->json([
                'message' => 'Anda tidak dapat mengubah role akun Anda sendiri!'
            ], 403);
        }

        $request->validate([
            'role' => 'required|in:admin,user'
        ]);

        $user = User::find($id);

        if (!$user) {
            return response()->json(['message' => 'Target tidak ditemukan!'], 404);
        }

        $user->role = $request->role;
        $user->save();

        return response()->json(['message' => 'Role berhasil diubah!'], 200);
    }

    public function resetPasswordUser($id)
    {
        $user = User::find($id);

        if (!$user) {
            return response()->json(['message' => 'Target tidak ditemukan!'], 404);
        }

        $user->password = Hash::make('Sandibaru123!');
        $user->save();

        return response()->json(['message' => 'Sandi berhasil direset menjadi: Sandibaru123!'], 200);
    }

    public function createUser(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name'     => 'required|string|max:255',
            'email'    => 'required|string|email|max:255|unique:users',
            'password' => ['required', Password::min(12)->mixedCase()->symbols()],
            'role'     => 'required|in:user,admin',
            'provinsi'  => 'nullable|string',
            'kota'      => 'nullable|string',
            'kecamatan' => 'nullable|string',
            'kelurahan' => 'nullable|string',
        ], [
            'name.required'      => 'Nama lengkap wajib diisi.',
            'email.required'     => 'Email wajib diisi.',
            'email.email'        => 'Format email tidak valid.',
            'email.unique'       => 'Email ini sudah terdaftar.',
            'password.required'  => 'Password wajib diisi.',
            'password.min'       => 'Password minimal harus 12 karakter.',
            'password.mixed'     => 'Password harus mengandung kombinasi huruf besar dan huruf kecil.',
            'password.symbols'   => 'Password harus mengandung setidaknya satu simbol (@, #, $, dll).',
            'role.required'      => 'Role wajib dipilih.',
            'role.in'            => 'Role hanya boleh berisi user atau admin.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Data tidak valid!',
                'errors'  => $validator->errors()
            ], 422);
        }

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => $request->role,
            'provinsi'  => $request->provinsi,
            'kota'      => $request->kota,
            'kecamatan' => $request->kecamatan,
            'kelurahan' => $request->kelurahan,
        ]);

        return response()->json([
            'message' => 'User baru berhasil ditambahkan!',
            'data'    => $user
        ], 201);
    }
    public function updateUserAdmin(Request $request, $id)
    {
        $user = User::find($id);
        if (!$user) {
            return response()->json(['message' => 'User tidak ditemukan!'], 404);
        }
        $validator = Validator::make($request->all(), [
            'name'      => 'required|string|max:255',
            'email'     => 'required|string|email|max:255|unique:users,email,' . $id,
            'role'      => 'required|in:admin,user',
            'provinsi'  => 'nullable|string',
            'kota'      => 'nullable|string',
            'kecamatan' => 'nullable|string',
            'kelurahan' => 'nullable|string',
        ]);

        if (Auth::id() == $id && $request->role !== $user->role) {
            return response()->json([
                'message' => 'Aksi ditolak! Anda tidak dapat mengubah role akun Anda sendiri.'
            ], 403);
        }

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Data tidak valid!',
                'errors'  => $validator->errors()
            ], 422);
        }

        $user->name      = $request->name;
        $user->email     = $request->email;
        $user->role      = $request->role;
        $user->provinsi  = $request->provinsi;
        $user->kota      = $request->kota;
        $user->kecamatan = $request->kecamatan;
        $user->kelurahan = $request->kelurahan;
        $user->save();

        return response()->json(['message' => 'Data user berhasil diperbarui!'], 200);
    }

    public function manyDelete(Request $request)
    {
        $ids = $request->ids;

        User::whereIn('id', $ids)->delete();
        return response()->json(['message' => 'Data berhasil dihapus!']);
    }

    public function manyResetPassword(Request $request)
    {
        $ids = $request->ids;

        User::whereIn('id', $ids)->update([
            'password' => bcrypt('Sandibaru123!')
        ]);

        return response()->json(['message' => 'Sandi berhasil di reset!']);
    }

    public function manyUpdate(Request $request)
    {
        $ids = $request->ids;

        if (!$ids || count($ids) === 0) {
            return response()->json(['ok' => false, 'message' => 'Tidak ada user yang dipilih.'], 400);
        }

        $dataBerubah = array_filter([
            'role'      => $request->role,
            'provinsi'  => $request->provinsi,
            'kota'      => $request->kota,
            'kecamatan' => $request->kecamatan,
            'kelurahan' => $request->kelurahan
        ]);

        if (empty($dataBerubah)) {
            return response()->json([
                'ok' => false,
                'message' => 'Tidak ada perubahan yang dilakukan.'
            ], 400);
        }

        User::whereIn('id', $ids)->update($dataBerubah);

        return response()->json([
            'ok' => true,
            'message' => count($ids) . 'user berhasil diperbarui!'
        ]);
    }
}
