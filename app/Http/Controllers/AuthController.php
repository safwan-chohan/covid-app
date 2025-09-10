<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // Landing: choose role
    public function chooseRole() {
        return view('auth.choose-role');
    }

    // Show login form by role
    public function showLogin($role) {
        abort_unless(in_array($role, ['admin','patient','hospital']), 404);
        return view('auth.login', compact('role'));
    }

    // Show register form by role
    public function showRegister($role) {
        abort_unless(in_array($role, ['admin','patient','hospital']), 404);
        return view('auth.register', compact('role'));
    }

    // Register
    public function register(Request $request, $role) {
        abort_unless(in_array($role, ['admin','patient','hospital']), 404);

        $rules = [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6|confirmed',
        ];

        if ($role === 'patient') {
            $rules['address'] = 'required|string|max:255';
        }
        if ($role === 'hospital') {
            $rules['location'] = 'required|string|max:255';
        }

        $data = $request->validate($rules);

        $user = User::create([
    'name'        => $data['name'],
    'email'       => $data['email'],
    'password'    => Hash::make($data['password']),
    'role'        => $role,
    'address'     => $data['address'] ?? null,
    'location'    => $data['location'] ?? null,
    'is_approved' => $role === 'hospital' ? 0 : 1, // Hospitals pending, others auto-approved
]);


        Auth::login($user);

        // 🔹 Redirect based on role
        return $this->redirectToDashboard($user->role);
    }

    // Login
    public function login(Request $request, $role) {
        abort_unless(in_array($role, ['admin','patient','hospital']), 404);

        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
    $request->session()->regenerate();

    $user = Auth::user();

    // Role check
    if ($user->role !== $role) {
        Auth::logout();
        return back()->withErrors(['email' => 'This account is not registered as '.ucfirst($role).'.']);
    }

    // 🔹 Check if hospital is approved
    if ($role === 'hospital' && $user->is_approved == 0) {
        Auth::logout();
        return back()->withErrors(['email' => 'Your account is pending admin approval.']);
    }

    // Redirect to dashboard
    return $this->redirectToDashboard($role);
}


        return back()->withErrors(['email' => 'Invalid credentials.']);
    }

    // Common role-based redirect function
    private function redirectToDashboard($role) {
        if ($role === 'admin') {
            return redirect()->route('admin.dashboard');
        } elseif ($role === 'patient') {
            return redirect()->route('patient.dashboard');
        } elseif ($role === 'hospital') {
            return redirect()->route('hospital.dashboard');
        }
        return redirect()->route('choose.role');
    }

    // Optional: logout
    public function logout(Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('choose.role');
    }
}
