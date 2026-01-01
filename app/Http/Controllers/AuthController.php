<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Users;
use Illuminate\Support\Facades\Hash;


class AuthController extends Controller
{
   
    public function login()
    {
        return view('backend.login', [
            'title' => 'Login',
        ]);
    }
    public function register()
    {
        return view('backend.register', [
            'title' => 'Register',
        ]);
    }
    public function tambah(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|string',
        ]);
        $data['role'] = 'siswa';
        $data['password'] = bcrypt($request->password);
        $users = Users::create($data);

        return redirect('/login')->with('success', 'User berhasil ditambahkan, silahkan login');
    }
    public function submitLogin(Request $request)
    {
        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            $user = Auth::user();

            // Redirect berdasarkan role
            if ($user->role === 'admin') {
                return redirect()->route('dashboard.index')->with('success', 'Login berhasil sebagai admin');
            } elseif ($user->role === 'guru') {
                return redirect()->route('kelas.index')->with('success', 'Login berhasil sebagai guru');
            } elseif ($user->role === 'siswa') {
                return redirect()->route('home.index')->with('success', 'Login berhasil sebagai siswa');
            }

            // Jika role tidak dikenali, logout
            Auth::logout();
            return redirect('/login')->withErrors(['role' => 'Role tidak dikenali']);
        }


        return back()->withErrors(['login' => 'Email atau password salah']);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
     public function indexguru()
    {
        return view('backend.registerguru', [
            'title' => 'Register Guru',
        ]);
    }
    public function storeGuru(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:100',
            'email'    => 'required|email|unique:users',
            'password' => 'required|min:6',
        ]);

        Users::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => 'guru',
        ]);

        return redirect()->route('login')
            ->with('success', 'Akun guru berhasil dibuat');
    }

}
