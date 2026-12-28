<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Can;
use Illuminate\Validation\Rules\Password;

class AdminController extends Controller
{
    public function getAllUsers(Request $request)
    {
        $query = User::query();
        $isTypoFallback = false;
        $suggestedSearch = null;

        if ($request->filled('search')) {
            $search = trim($request->search);

            $likeIds = User::where('name', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%")
                ->pluck('id');

            $fuzzyIds = $request->boolean('strict')
                ? collect()
                : User::search($search)->keys();

            if ($likeIds->isEmpty() && $fuzzyIds->isNotEmpty()) {
                $isTypoFallback = true;
                $suggestedSearch = $this->findCloseSuggestion($search, $fuzzyIds->toArray());
            }

            $mergedIds = $likeIds->merge($fuzzyIds)->unique()->values();
            $query->whereIn('id', $mergedIds);
        }

        if ($request->has('roles') && is_array($request->roles)) {
            $query->whereIn('role', $request->roles);
        }
        $this->applyWilayahFilter($query, $request);

        if ($request->filled('date_preset')) {
            switch ($request->date_preset) {
                case 'today':
                    $query->where('created_at', '>=', Carbon::today());
                    break;
                case '7_days':
                    $query->where('created_at', '>=', Carbon::now()->subDays(6)->startOfDay());
                    break;
                case '30_days':
                    $query->where('created_at', '>=', Carbon::now()->subDays(29)->startOfDay());
                    break;
                case 'this_month':
                    $query->where('created_at', '>=', Carbon::now()->startOfMonth()->startOfMonth());
                    break;
                case 'custom':
                    if ($request->filled('date_from')) {
                        $query->where('created_at', '>=', Carbon::parse($request->date_from)->startOfDay());
                    }
                    if ($request->filled('date_to')) {
                        $query->where('created_at', '<=', Carbon::parse($request->date_to)->endOfDay());
                    }
                    break;
            }
        }

        $allowedSort = ['id', 'name', 'email', 'role', 'provinsi', 'kota', 'created_at', 'email_verified_at'];
        $sortBy = in_array($request->input('sort_by'), $allowedSort)
            ? $request->input('sort_by')
            : 'created_at';
        $sortDir = strtolower($request->input('sort_dir')) === 'asc' ? 'asc' : 'desc';

        $allowedPerPages = [5, 10, 25, 50];
        $perPage = in_array((int) $request->input('per_page'), $allowedPerPages)
            ? (int) $request->input('per_page')
            : 5;
        $query->orderBy($sortBy, $sortDir);
        $users = $query->paginate($perPage);

        $totalAdmin = User::where('role', 'admin')->count();
        $totalUser = User::where('role', 'user')->count();

        return response()->json([
            'message' => 'Berhasil mengambil data',
            'data' => $users,
            'is_typo_fallback' => $isTypoFallback,
            'suggested_search' => $suggestedSearch,
            'statistik' => [
                'admin' => $totalAdmin,
                'user' => $totalUser
            ]
        ], 200);
    }

    private function applyWilayahFilter($query, Request $request): void
    {
        $allpath = collect([
            ...($request->input('provinsis', []) ?: []),
            ...($request->input('kotas', []) ?: []),
            ...($request->input('kecamatans', []) ?: []),
            ...($request->input('kelurahans', []) ?: []),
        ])
            ->filter(fn($path) => is_string($path) && trim($path) !== '')
            ->map(fn($path) => trim($path))
            ->unique()
            ->values();

        if ($allpath->isEmpty()) {
            return;
        }

        $leafNodes = $allpath->filter(function ($path) use ($allpath) {
            $prefix = $path . '|';
            return !$allpath->contains(fn($other) => $other !== $path && str_starts_with($other, $prefix));
        })->values();

        $columns = ['provinsi', 'kota', 'kecamatan', 'kelurahan'];

        $query->where(function ($outerQuery) use ($leafNodes, $columns) {
            foreach ($leafNodes as $leaf) {
                $parts = explode('|', $leaf);

                $outerQuery->orWhere(function ($branchQuery) use ($parts, $columns) {
                    foreach ($parts as $index => $value) {
                        if (isset($columns[$index]) && $value !== '') {
                            $branchQuery->where($columns[$index], $value);
                        }
                    }
                });
            }
        });
    }

    private function findCloseSuggestion(string $search, array $candidateIds): ?string
    {
        if (empty($candidateIds)) {
            return null;
        }

        $candidates = User::whereIn('id', $candidateIds)->get(['name', 'email']);
        $needle = mb_strtolower($search);
        $bestWord = null;
        $bestDistance = PHP_INT_MAX;

        foreach ($candidates as $user) {
            $tokens = [];

            if (!empty($user->name)) {
                foreach (preg_split('/\s+/', trim($user->name)) as $part) {
                    $cleanPart = preg_replace('/[^a-zA-Z0-9]/', '', $part);
                    if ($cleanPart !== '') {
                        $tokens[] = mb_strtolower($cleanPart);
                    }
                }
            }

            if (!empty($user->email) && str_contains($user->email, '@')) {
                $localPart = explode('@', $user->email)[0];
                $alphaOnly = preg_replace('/[^a-zA-Z]/', '', $localPart);
                $alnumOnly = preg_replace('/[^a-zA-Z0-9]/', '', $localPart);

                if ($alphaOnly !== '') {
                    $tokens[] = mb_strtolower($alphaOnly);
                }
                if ($alnumOnly !== '' && $alnumOnly !== $alphaOnly) {
                    $tokens[] = mb_strtolower($alnumOnly);
                }
            }

            foreach (array_unique($tokens) as $token) {
                if ($token === $needle || strlen($needle) > 250 || strlen($token) > 250) {
                    continue;
                }

                $distance = levenshtein($needle, $token);
                $maxAllowed = max(2, (int) floor(max(strlen($needle), strlen($token)) * 0.6));

                if ($distance <= $maxAllowed && $distance < $bestDistance) {
                    $bestDistance = $distance;
                    $bestWord = $token;
                }
            }
        }
        return $bestWord;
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

    public function getFilterOptions(Request $request)
    {
        $kategori = $request->query('kategori');
        $search = $request->query('search');

        $allowedKategori = ['provinsi', 'kota', 'kecamatan', 'kelurahan'];
        if (!in_array($kategori, $allowedKategori)) {
            return response()->json([
                'message' => 'Kategori filter tidak valid.',
                'data' => []
            ], 400);
        }

        $query = User::query()
            ->whereNotNull($kategori)
            ->where($kategori, '!=', '');

        $provinsis = array_filter((array) $request->query('provinsis', []));
        $kotas = array_filter((array) $request->query('kotas', []));
        $kecamatans = array_filter((array) $request->query('kecamatans', []));

        if ($kategori === 'kota' && count($provinsis) > 0) {
            $query->whereIn('provinsi', $provinsis);
        } elseif ($kategori === 'kecamatan') {
            if (count($kotas) > 0) {
                $this->applyParentsPaths($query, $kotas, ['provinsi', 'kota']);
            } elseif (count($provinsis) > 0) {
                $query->whereIn('provinsi', $provinsis);
            }
        } elseif ($kategori === 'kelurahan') {
            if (count($kecamatans) > 0) {
                $this->applyParentsPaths($query, $kecamatans, ['provinsi', 'kota', 'kecamatan']);
            } elseif (count($kotas) > 0) {
                $this->applyParentsPaths($query, $kotas, ['provinsi', 'kota']);
            } elseif (count($provinsis) > 0) {
                $query->whereIn('provinsi', $provinsis);
            }
        }

        if ($search) {
            $query->where($kategori, 'LIKE', '%' . $search . '%');
        }

        $options = collect();

        if ($kategori === 'provinsi') {
            $options = $query->select('provinsi')
                ->distinct()
                ->orderBy('provinsi', 'asc')
                ->take(100)
                ->get()
                ->map(fn($item) => [
                    'id' => $item->provinsi,
                    'label' => $item->provinsi,
                    'parent' => null,
                ]);
        } elseif ($kategori === 'kota') {
            $options = $query->select('provinsi', 'kota')
                ->distinct()
                ->orderBy('provinsi', 'asc')
                ->orderBy('kota', 'asc')
                ->take(100)
                ->get()
                ->map(fn($item) => [
                    'id' => "{$item->provinsi}|{$item->kota}",
                    'label' => $item->kota,
                    'parent' => $item->provinsi,
                ]);
        } elseif ($kategori === 'kecamatan') {
            $options = $query->select('provinsi', 'kota', 'kecamatan')
                ->distinct()
                ->orderBy('provinsi', 'asc')
                ->orderBy('kota', 'asc')
                ->orderBy('kecamatan', 'asc')
                ->take(100)
                ->get()
                ->map(fn($item) => [
                    'id' => "{$item->provinsi}|{$item->kota}|{$item->kecamatan}",
                    'label' => $item->kecamatan,
                    'parent' => "{$item->kota} ({$item->provinsi})",
                ]);
        } elseif ($kategori === 'kelurahan') {
            $options = $query->select('provinsi', 'kota', 'kecamatan', 'kelurahan')
                ->distinct()
                ->orderBy('provinsi', 'asc')
                ->orderBy('kota', 'asc')
                ->orderBy('kecamatan', 'asc')
                ->orderBy('kelurahan', 'asc')
                ->take(100)
                ->get()
                ->map(fn($item) => [
                    'id' => "{$item->provinsi}|{$item->kota}|{$item->kecamatan}|{$item->kelurahan}",
                    'label' => $item->kelurahan,
                    'parent' => "{$item->kecamatan} ({$item->kota})",
                ]);
        }

        return response()->json([
            'message' => 'Berhasil mengambil opsi!',
            'data' => $options->values()
        ], 200);
    }

    private function applyParentsPaths($query, array $paths, array $columns): void
    {
        $query->where(function ($outerQuery) use ($paths, $columns) {
            foreach ($paths as $path) {
                $parts = explode('|', (string) $path);
                $outerQuery->orWhere(function ($branchQuery) use ($parts, $columns) {
                    foreach ($columns as $index => $col) {
                        if (isset($parts[$index]) && $parts[$index] !== '') {
                            $branchQuery->where($col, $parts[$index]);
                        }
                    }
                });
            }
        });
    }
}
