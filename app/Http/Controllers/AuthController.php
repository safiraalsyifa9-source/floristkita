<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $cred = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($cred, $request->boolean('remember'))) {
            if (!Auth::user()->is_active) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();
                return back()->withErrors(['email' => 'Akun Anda dinonaktifkan. Hubungi admin.'])->onlyInput('email');
            }
            $request->session()->regenerate();
            return redirect()->intended(route('dashboard'));
        }

        return back()->withErrors(['email' => 'Email atau password salah.'])->onlyInput('email');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'role' => ['required', 'in:pelanggan,pemilik'],
            'phone' => ['nullable', 'string', 'max:30'],
            'store_name' => ['required_if:role,pemilik', 'nullable', 'string', 'max:120'],
            'store_city' => ['nullable', 'string', 'max:100'],
        ]);

        $user = DB::transaction(function () use ($data) {
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => $data['password'],
                'role' => $data['role'],
                'phone' => $data['phone'] ?? null,
                'is_active' => true,
            ]);

            if ($user->role === 'pemilik') {
                $user->store()->create([
                    'name' => $data['store_name'],
                    'phone' => $data['phone'] ?? null,
                    'city' => $data['store_city'] ?? null,
                    'is_active' => true,
                ]);
            }

            return $user;
        });

        Auth::login($user);
        $request->session()->regenerate();
        return redirect()->route('dashboard')->with('success', 'Registrasi berhasil! Selamat datang di FLORISTKITA.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('home');
    }

    public function dashboard()
    {
        return redirect()->route(match (Auth::user()->role) {
            'admin' => 'admin.dashboard',
            'pemilik' => 'owner.dashboard',
            default => 'customer.dashboard',
        });
    }

    public function profile()
    {
        return view('profile');
    }

    public function updateProfile(Request $request)
    {
        $user = $request->user();
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email,' . $user->id],
            'phone' => ['nullable', 'string', 'max:30'],
            'address' => ['nullable', 'string', 'max:500'],
            'bio' => ['nullable', 'string', 'max:600'],
            'avatar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);

        if ($request->hasFile('avatar')) {
            if ($user->avatar && !str_starts_with($user->avatar, 'images/')) {
                Storage::disk('public')->delete($user->avatar);
            }
            $data['avatar'] = $request->file('avatar')->store('avatars', 'public');
        }
        if (empty($data['password'])) {
            unset($data['password']);
        }
        $user->update($data);
        return back()->with('success', 'Profil berhasil diperbarui.');
    }

    public function notifications(Request $request)
    {
        return view('notifications', [
            'notifications' => $request->user()->notifications()->paginate(15),
        ]);
    }

    public function markNotificationRead(Request $request, string $id)
    {
        $notif = $request->user()->notifications()->whereKey($id)->firstOrFail();
        $notif->markAsRead();
        $target = $notif->data['url'] ?? null;
        if ($target && str_starts_with($target, '/')) {
            return redirect($target);
        }
        return back()->with('success', 'Notifikasi ditandai dibaca.');
    }

    public function markAllNotificationsRead(Request $request)
    {
        $request->user()->unreadNotifications->markAsRead();
        return back()->with('success', 'Semua notifikasi telah ditandai dibaca.');
    }
}
