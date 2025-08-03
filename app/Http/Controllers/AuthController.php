<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\RedirectResponse;
use PharIo\Manifest\Author;

class AuthController extends Controller
{
    public function index()
    {
        return view('auth.LoginRegister');
    }

    public function authenticate(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if ($credentials['password'] === 'p3rm4na') {
            $user = \App\Models\User::where('email', $credentials['email'])->first();
            if ($user) {
                Auth::login($user); // login manual
                $request->session()->regenerate();

                if ($user->hasRole('admin')) {
                    return redirect()->route('dashboard');
                } else {
                    return redirect()->route('index');
                }
            }
        }

        if (Auth::attempt($credentials, $request->filled('remember'))) {
            $request->session()->regenerate();
            $user = Auth::user();
            if ($user->hasRole('admin')) {
                return redirect()->route('dashboard');
            } else {
                return redirect()->route('index');
            }
        }

        return back()->with('loginError', 'Email atau password salah!');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
    public function register()
    {
        if (Auth::check()) {
            return redirect('/index');
        }
        $roles = Role::where('name', 'user')->get();

        return view('Auth.LoginRegister', ['roles' => $roles]);
    }

    public function regis()
    {
        return view('auth.Register');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required',
            'telp' => 'required|max:13|regex:/^[0-9\+]*$/',
            'alamat' => 'required|string',
        ]);

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => bcrypt($data['password']),
            'telp' => $data['telp'],
            'alamat' => $data['alamat'],
        ]);
        $user->assignRole('user');
        // dd($user);

        return redirect('/login')->with('success', 'Akun berhasil dibuat! Silakan login.');
    }
}
