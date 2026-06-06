<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Student;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    use ApiResponse;

    /** Login via email/password */
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            throw ValidationException::withMessages(['email' => ['Kredensial tidak valid.']]);
        }

        if (!$user->is_active) {
            return $this->error('Akun Anda dinonaktifkan. Hubungi administrator.', 403);
        }

        // Login explicitly via web guard for Blade views (session)
        Auth::login($user);

        $token = $user->createToken('auth-token')->plainTextToken;

        return $this->success([
            'user' => [
                'id' => $user->id, 'name' => $user->name,
                'email' => $user->email, 'role' => $user->role,
                'avatar' => $user->avatar,
            ],
            'token' => $token,
            'token_type' => 'Bearer',
        ], 'Login berhasil');
    }

    /** Login siswa via NISN */
    public function loginNisn(Request $request)
    {
        $request->validate([
            'nisn' => 'required|string',
            'password' => 'required|string',
        ]);

        $student = Student::where('nisn', $request->nisn)->first();
        if (!$student) {
            throw ValidationException::withMessages(['nisn' => ['NISN tidak ditemukan.']]);
        }

        $user = $student->user;
        if (!$user || !Hash::check($request->password, $user->password)) {
            throw ValidationException::withMessages(['nisn' => ['Kredensial tidak valid.']]);
        }

        if (!$user->is_active) {
            return $this->error('Akun Anda dinonaktifkan.', 403);
        }

        // Login explicitly via web guard for Blade views (session)
        Auth::login($user);

        $token = $user->createToken('auth-token')->plainTextToken;

        return $this->success([
            'user' => [
                'id' => $user->id, 'name' => $user->name, 'role' => $user->role,
                'nisn' => $student->nisn, 'class' => $student->class?->name,
            ],
            'token' => $token,
            'token_type' => 'Bearer',
        ], 'Login berhasil');
    }

    /** Logout */
    public function logout(Request $request)
    {
        // Delete current API token
        if ($request->user() && $request->user()->currentAccessToken()) {
            $request->user()->currentAccessToken()->delete();
        }

        // Clear web session
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return $this->success(null, 'Logout berhasil');
    }

    /** Get current user profile */
    public function me(Request $request)
    {
        $user = $request->user();
        $data = $user->toArray();

        // Load profile based on role
        if ($user->isTeacher()) $data['profile'] = $user->teacher;
        if ($user->isStudent()) $data['profile'] = $user->student?->load('class');

        return $this->success($data);
    }

    /** Update profile */
    public function updateProfile(Request $request)
    {
        $request->validate([
            'name' => 'sometimes|string|max:255',
            'phone' => 'sometimes|string|max:20',
            'avatar' => 'sometimes|image|max:2048',
        ]);

        $user = $request->user();
        $data = $request->only(['name', 'phone']);

        if ($request->hasFile('avatar')) {
            $data['avatar'] = $request->file('avatar')->store('avatars', 'public');
        }

        $user->update($data);

        return $this->success($user->fresh(), 'Profil berhasil diperbarui');
    }

    /** Change password */
    public function changePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required|string',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = $request->user();
        if (!Hash::check($request->current_password, $user->password)) {
            throw ValidationException::withMessages(['current_password' => ['Password saat ini salah.']]);
        }

        $user->update(['password' => Hash::make($request->password)]);

        return $this->success(null, 'Password berhasil diubah');
    }
}
