<?php

use App\Models\Produk;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;
use Illuminate\Validation\Rule;

Route::get('/produks', function () {
    return response()->json([
        'status' => 'success',
        'data' => Produk::orderBy('id')->get(),
    ]);
});

Route::get('/produks/{id}', function ($id) {
    $produk = Produk::find($id);
    if (!$produk) {
        return response()->json(['status' => 'error', 'message' => 'Produk tidak ditemukan'], 404);
    }

    return response()->json([
        'status' => 'success',
        'data' => $produk,
    ]);
});

Route::post('/register', function (Request $request) {
    $validated = $request->validate([
        'name' => ['required', 'string', 'max:120'],
        'username' => ['required', 'string', 'max:60', 'unique:users,username'],
        'email' => ['required', 'email', 'unique:users,email'],
        'password' => ['required', 'string', 'min:6'],
        'phone' => ['nullable', 'string', 'max:30'],
        'address' => ['nullable', 'string', 'max:255'],
        'role' => ['nullable', 'in:admin,user'],
    ]);

    $user = User::create([
        'name' => $validated['name'],
        'username' => $validated['username'],
        'email' => $validated['email'],
        'password' => Hash::make($validated['password']),
        'phone' => $validated['phone'] ?? null,
        'address' => $validated['address'] ?? null,
        'role' => $validated['role'] ?? 'user',
    ]);

    return response()->json([
        'status' => 'success',
        'message' => 'Registrasi berhasil',
        'data' => [
            'id' => $user->id,
            'name' => $user->name,
            'username' => $user->username,
            'email' => $user->email,
            'phone' => $user->phone,
            'address' => $user->address,
            'role' => $user->role,
        ],
    ], 201);
});

Route::post('/login', function (Request $request) {
    $credentials = $request->validate([
        'email' => ['required', 'email'],
        'password' => ['required', 'string', 'min:6'],
    ]);

    $user = User::where('email', $credentials['email'])->first();

    if (!$user || !Hash::check($credentials['password'], $user->password)) {
        return response()->json([
            'status' => 'error',
            'message' => 'Email atau password salah',
        ], 401);
    }

    return response()->json([
        'status' => 'success',
        'message' => 'Login berhasil',
        'data' => [
            'id' => $user->id,
            'name' => $user->name,
            'username' => $user->username,
            'email' => $user->email,
            'phone' => $user->phone,
            'address' => $user->address,
            'role' => $user->role,
        ],
    ]);
});

Route::get('/users', function () {
    return response()->json([
        'status' => 'success',
        'data' => User::select('id', 'name', 'username', 'email', 'phone', 'address', 'role', 'created_at')
            ->orderBy('id')
            ->get(),
    ]);
});

Route::post('/users', function (Request $request) {
    $passwordRules = ['required', 'string', 'min:6'];
    if ($request->has('password_confirmation')) {
        $passwordRules[] = 'confirmed';
    }

    $validated = $request->validate([
        'name' => ['required', 'string', 'max:120'],
        'username' => ['required', 'string', 'max:60', 'unique:users,username'],
        'email' => ['required', 'email', 'unique:users,email'],
        'password' => $passwordRules,
        'phone' => ['nullable', 'string', 'max:30'],
        'address' => ['nullable', 'string', 'max:255'],
        'role' => ['nullable', 'in:admin,user'],
    ]);

    $user = User::create([
        'name' => $validated['name'],
        'username' => $validated['username'],
        'email' => $validated['email'],
        'password' => Hash::make($validated['password']),
        'phone' => $validated['phone'] ?? null,
        'address' => $validated['address'] ?? null,
        'role' => $validated['role'] ?? 'user',
    ]);

    return response()->json([
        'status' => 'success',
        'message' => 'User berhasil dibuat',
        'data' => [
            'id' => $user->id,
            'name' => $user->name,
            'username' => $user->username,
            'email' => $user->email,
            'phone' => $user->phone,
            'address' => $user->address,
            'role' => $user->role,
        ],
    ], 201);
});

Route::get('/users/{id}', function ($id) {
    $user = User::select('id', 'name', 'username', 'email', 'phone', 'address', 'role', 'created_at')->find($id);
    if (!$user) {
        return response()->json(['status' => 'error', 'message' => 'User tidak ditemukan'], 404);
    }

    return response()->json([
        'status' => 'success',
        'data' => $user,
    ]);
});

Route::put('/users/{id}', function (Request $request, $id) {
    $user = User::find($id);
    if (!$user) {
        return response()->json(['status' => 'error', 'message' => 'User tidak ditemukan'], 404);
    }

    $validated = $request->validate([
        'name' => ['sometimes', 'required', 'string', 'max:120'],
        'username' => ['sometimes', 'required', 'string', 'max:60', Rule::unique('users', 'username')->ignore($user->id)],
        'email' => ['sometimes', 'required', 'email', Rule::unique('users', 'email')->ignore($user->id)],
        'password' => ['nullable', 'string', 'min:6'],
        'phone' => ['nullable', 'string', 'max:30'],
        'address' => ['nullable', 'string', 'max:255'],
        'role' => ['sometimes', 'required', 'in:admin,user'],
    ]);

    $data = [];
    foreach (['name', 'username', 'email', 'phone', 'address', 'role'] as $field) {
        if (array_key_exists($field, $validated)) {
            $data[$field] = $validated[$field];
        }
    }

    if (!empty($validated['password'])) {
        $data['password'] = Hash::make($validated['password']);
    }

    $user->update($data);

    return response()->json([
        'status' => 'success',
        'message' => 'User berhasil diperbarui',
        'data' => [
            'id' => $user->id,
            'name' => $user->name,
            'username' => $user->username,
            'email' => $user->email,
            'phone' => $user->phone,
            'address' => $user->address,
            'role' => $user->role,
        ],
    ]);
});

Route::delete('/users/{id}', function ($id) {
    $user = User::find($id);
    if (!$user) {
        return response()->json(['status' => 'error', 'message' => 'User tidak ditemukan'], 404);
    }

    $user->delete();

    return response()->json([
        'status' => 'success',
        'message' => 'User berhasil dihapus',
    ]);
});