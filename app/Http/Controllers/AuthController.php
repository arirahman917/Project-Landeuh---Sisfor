<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Support\HostingerEnv;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Str;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use App\Mail\ResetPasswordMail;

class AuthController extends Controller
{
    /**
     * Validate redirect targets so OAuth callbacks only return to safe relative paths.
     */
    private function sanitizeRedirectPath(?string $target): string
    {
        if (!is_string($target)) {
            return '/';
        }

        $trimmed = trim($target);
        if ($trimmed === '' || preg_match('/[\r\n\x00-\x1f\x7f\\\\]/', $trimmed)) {
            return '/';
        }

        // Convert same-origin absolute URL into a relative path before validation.
        if (preg_match('#^https?://#i', $trimmed)) {
            $parsed = parse_url($trimmed);
            $appHost = parse_url((string) config('app.url'), PHP_URL_HOST);
            $requestHost = request()?->getHost();
            $host = $parsed['host'] ?? '';

            if ($host === '' || (!hash_equals((string) $appHost, $host) && !hash_equals((string) $requestHost, $host))) {
                return '/';
            }

            $path = $parsed['path'] ?? '/';
            $query = isset($parsed['query']) ? '?' . $parsed['query'] : '';
            $trimmed = $path . $query;
        }

        if (!str_starts_with($trimmed, '/') || str_starts_with($trimmed, '//')) {
            return '/';
        }

        return $trimmed;
    }
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'phone' => 'required|string|max:20',
            'password' => 'required|string|min:6',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => Hash::make($request->password),
        ]);

        // Langsung tandai email sebagai terverifikasi agar tidak perlu verifikasi lagi
        $user->email_verified_at = now();
        $user->save();

        Auth::login($user);
        $request->session()->regenerate();

        return response()->json(['message' => 'Registration successful', 'user' => $user], 201);
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|string|email',
            'password' => 'required|string',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return response()->json(['message' => 'Login successful', 'user' => Auth::user()], 200);
        }

        return response()->json(['message' => 'The provided credentials do not match our records.'], 401);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }

    public function adminLogin(Request $request)
    {
        $request->validate([
            'email'    => 'required|string|email',
            'password' => 'required|string',
        ]);

        $credentials = $request->only('email', 'password');

        if (Auth::guard('admin')->attempt($credentials)) {
            $user = Auth::guard('admin')->user();

            // Tolak jika akun Superadmin mencoba login di form login admin
            if ($user->role === 'superadmin') {
                Auth::guard('admin')->logout();
                return response()->json([
                    'message' => 'Akses ditolak: Akun Superadmin harus login melalui portal Superadmin.'
                ], 403);
            }

            // Pastikan user memiliki role admin
            if ($user->role === 'admin') {
                if ($user->status === 'pending') {
                    Auth::guard('admin')->logout();
                    if ($request->wantsJson() || $request->ajax()) {
                        return response()->json(['message' => 'Akun Anda masih dalam antrean persetujuan Superadmin.'], 403);
                    }
                    return redirect()->back()->with('error', 'Akun Anda masih dalam antrean persetujuan Superadmin.');
                }
                if ($user->status === 'rejected') {
                    Auth::guard('admin')->logout();
                    if ($request->wantsJson() || $request->ajax()) {
                        return response()->json(['message' => 'Pendaftaran akun Anda ditolak oleh Superadmin.'], 403);
                    }
                    return redirect()->back()->with('error', 'Pendaftaran akun Anda ditolak oleh Superadmin.');
                }

                // Update last login & log activity
                $request->session()->regenerate();
                $user->update(['last_login_at' => now()]);
                \App\Models\ActivityLog::log("Login ke Dashboard", $user->id);

                if ($request->wantsJson() || $request->ajax()) {
                    return response()->json([
                        'message' => 'Admin login successful',
                        'redirect' => route('admin.dashboard')
                    ], 200);
                }
                return redirect()->route('admin.dashboard');
            }

            // Bukan admin — logout dan tolak
            Auth::guard('admin')->logout();
            if ($request->wantsJson() || $request->ajax()) {
                return response()->json(['message' => 'Akses ditolak: bukan akun admin.'], 403);
            }
            return redirect()->back()->with('error', 'Akses ditolak: bukan akun admin.');
        }

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json(['message' => 'Email atau password salah.'], 401);
        }
        return redirect()->back()->with('error', 'Email atau password salah.');
    }

    public function adminRegister(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'gender' => 'required|in:Laki-laki,Perempuan',
            'phone' => 'required|string|max:20',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:6',
        ]);

        $user = User::create([
            'name' => $request->name,
            'gender' => $request->gender,
            'phone' => $request->phone,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'admin',
            'status' => 'pending',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Pendaftaran admin berhasil! Akun Anda sedang menunggu persetujuan Superadmin.'
        ], 201);
    }

    public function adminLogout(Request $request)
    {
        if (Auth::guard('admin')->check()) {
            $user = Auth::guard('admin')->user();
            \App\Models\ActivityLog::log("Logout dari Dashboard", $user->id);
        }
        Auth::guard('admin')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json(['message' => 'Admin logout successful'], 200);
        }
        return redirect()->route('admin.login')->with('info', 'Anda telah logout.');
    }

    /**
     * Refresh Google Socialite config from disk .env files to bypass stale LiteSpeed/FastCGI process env.
     */
    private function applyFreshGoogleConfig(): void
    {
        if (app()->runningUnitTests()) {
            return;
        }

        $diskEnv = HostingerEnv::resolveFromDisk('GOOGLE_', true);
        if ($diskEnv === []) {
            return;
        }

        $current = (array) config('services.google', []);
        $updated = [
            'client_id' => trim((string) ($diskEnv['GOOGLE_CLIENT_ID'] ?? ($current['client_id'] ?? ''))),
            'client_secret' => trim((string) ($diskEnv['GOOGLE_CLIENT_SECRET'] ?? ($current['client_secret'] ?? ''))),
            'redirect' => trim((string) ($diskEnv['GOOGLE_REDIRECT_URI'] ?? ($current['redirect'] ?? ''))),
        ];

        if ($updated !== $current) {
            config(['services.google' => $updated]);
            Socialite::forgetDrivers();
        }
    }

    public function redirectToGoogle(Request $request)
    {
        $this->applyFreshGoogleConfig();

        if ($request->filled('redirect')) {
            session()->put('url.intended', $this->sanitizeRedirectPath($request->query('redirect')));
        } else {
            $previous = $this->sanitizeRedirectPath(url()->previous());
            if ($previous !== '/' && !str_contains($previous, '/auth/') && !str_contains($previous, '/login')) {
                session()->put('url.intended', $previous);
            } else {
                session()->put('url.intended', '/');
            }
        }
        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback(Request $request)
    {
        $this->applyFreshGoogleConfig();

        try {
            $googleUser = Socialite::driver('google')->user();

            $user = User::where('email', $googleUser->getEmail())->first();

            if (!$user) {
                $user = User::create([
                    'name' => $googleUser->getName(),
                    'email' => $googleUser->getEmail(),
                    'password' => Hash::make(Str::random(32)),
                    'google_id' => $googleUser->getId(),
                    'email_verified_at' => now(), // Auto verify if from google
                    'role' => 'user'
                ]);
                \Log::info('Google OAuth - new user created: ' . $user->id);
            } else {
                if (!$user->google_id) {
                    $user->update(['google_id' => $googleUser->getId()]);
                }
                if (!$user->email_verified_at) {
                    $user->update(['email_verified_at' => now()]);
                }
                \Log::info('Google OAuth - existing user logged in: ' . $user->id);
            }

            Auth::login($user);
            $request->session()->regenerate();

            $intended = $this->sanitizeRedirectPath(session()->pull('url.intended', '/'));
            return redirect()->to($intended);
        } catch (\Exception $e) {
            \Log::error('Google OAuth error: ' . $e->getMessage() . ' | Trace: ' . $e->getTraceAsString());
            return redirect('/')->with('error', 'Login Google gagal. Silakan coba lagi.');
        }
    }

    public function forgotPassword(Request $request)
    {
        $request->validate(['email' => 'required|email|exists:users,email']);

        $token = Str::random(60);

        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $request->email],
            ['token' => Hash::make($token), 'created_at' => now()]
        );

        $resetLink = url('/reset-password/' . $token . '?email=' . urlencode($request->email));

        try {
            Mail::to($request->email)->send(new ResetPasswordMail($resetLink));
        } catch (\Exception $e) {
            \Log::error('Failed to send reset password email: ' . $e->getMessage());
        }

        return response()->json(['message' => 'Link reset password telah dikirim ke email Anda.']);
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
            'token' => 'required|string',
            'password' => 'required|string|min:6|confirmed',
        ]);

        $record = DB::table('password_reset_tokens')->where('email', $request->email)->first();

        $isExpired = !$record
            || empty($record->created_at)
            || Carbon::parse($record->created_at)->addMinutes(60)->isPast();

        if ($isExpired || !Hash::check($request->token, $record->token)) {
            if ($record) {
                DB::table('password_reset_tokens')->where('email', $request->email)->delete();
            }
            return response()->json(['message' => 'Token reset password tidak valid atau sudah kedaluwarsa.'], 400);
        }

        $user = User::where('email', $request->email)->first();
        $user->update(['password' => Hash::make($request->password)]);

        DB::table('password_reset_tokens')->where('email', $request->email)->delete();

        return response()->json(['message' => 'Password berhasil diubah! Silakan login.']);
    }
}
