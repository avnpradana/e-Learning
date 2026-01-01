<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Users;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    /**
     * Mendaftarkan pengguna baru (siswa default).
     */
    public function register(Request $request)
    {
        try {
            // Validasi data input
            $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|string|email|max:255|unique:users',
                'password' => 'required|string|min:8|confirmed',
            ]);

            // Buat pengguna
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'role' => 'siswa', // Default role 'siswa'
                // 'avatar' akan nullable sesuai skema
            ]);

            // Buat token Sanctum
            $token = $user->createToken('authToken')->plainTextToken;

            return response()->json([
                'message' => 'Registrasi berhasil. Selamat datang!',
                'user' => $user,
                'token' => $token
            ], 201);
        } catch (ValidationException $e) {
            return response()->json([
                'message' => 'Gagal melakukan validasi data.',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Terjadi kesalahan saat pendaftaran.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Login pengguna.
     */
    public function login(Request $request)
    {
        try {
            $credentials = $request->validate([
                'email' => 'required|email',
                'password' => 'required',
            ]);

            // Coba otentikasi
            if (!Auth::attempt($request->only('email', 'password'))) {
                throw ValidationException::withMessages([
                    'email' => ['Kredensial yang diberikan tidak cocok dengan catatan kami.'],
                ]);
            }

            $user = Users::where('email', $credentials['email'])->first();

            // Hapus token lama dan buat token baru
            $user->tokens()->delete();
            $token = $user->createToken('authToken')->plainTextToken;

            return response()->json([
                'message' => 'Login berhasil.',
                'user' => $user,
                'token' => $token
            ]);
        } catch (ValidationException $e) {
            return response()->json([
                'message' => 'Gagal login.',
                'errors' => $e->errors()
            ], 401);
        }
    }

    /**
     * Logout pengguna (menghapus token saat ini).
     */
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'message' => 'Logout berhasil. Token telah dicabut.'
        ]);
    }

    /**
     * Mendapatkan detail pengguna yang sedang terotentikasi.
     */
    public function user(Request $request)
    {
        return response()->json([
            'user' => $request->user()
        ]);
    }
}
