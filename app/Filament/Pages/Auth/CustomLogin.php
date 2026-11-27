<?php

namespace App\Filament\Pages\Auth;

use Filament\Facades\Filament;
use Filament\Http\Responses\Auth\Contracts\LoginResponse;
use Filament\Models\Contracts\FilamentUser;
use Filament\Pages\Auth\Login as BaseLogin;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class CustomLogin extends BaseLogin
{
    protected static string $view = 'filament.pages.auth.custom-login';

    // Honeypot tersembunyi untuk menjebak bot otomatis
    public string $website = '';

    public function getHeading(): string
    {
        return '';
    }

    public function getSubheading(): ?string
    {
        return null;
    }

    public function authenticate(): ?LoginResponse
    {
        // 1. Tolak bot yang mengisi field honeypot
        if (trim($this->website) !== '') {
            Log::warning('SIMPEG login honeypot triggered', [
                'ip' => request()->ip(),
                'ua' => request()->userAgent(),
            ]);

            throw ValidationException::withMessages([
                'data.email' => 'Permintaan login ditolak.',
            ]);
        }

        $data = $this->form->getState();
        $email = Str::lower(trim((string) ($data['email'] ?? '')));
        $ip = (string) request()->ip();

        $accountKey = 'simpeg-login:' . sha1($email . '|' . $ip);
        $ipKey = 'simpeg-login-ip:' . sha1($ip);

        // 2. Blokir brute-force: maks 5 gagal per akun+IP atau 15 gagal per IP dalam 15 menit
        if (RateLimiter::tooManyAttempts($accountKey, 5) || RateLimiter::tooManyAttempts($ipKey, 15)) {
            $seconds = max(
                RateLimiter::availableIn($accountKey),
                RateLimiter::availableIn($ipKey)
            );
            $minutes = (int) ceil($seconds / 60);

            Log::warning('SIMPEG login rate-limited', [
                'email' => $email,
                'ip' => $ip,
                'retry_after_sec' => $seconds,
            ]);

            throw ValidationException::withMessages([
                'data.email' => "Terlalu banyak percobaan gagal. Akun dikunci sementara selama {$minutes} menit.",
            ]);
        }

        if (! Filament::auth()->attempt($this->getCredentialsFromFormData($data), $data['remember'] ?? false)) {
            RateLimiter::hit($accountKey, 900);
            RateLimiter::hit($ipKey, 900);

            Log::warning('SIMPEG login failed', [
                'email' => $email,
                'ip' => $ip,
            ]);

            // Pesan generik agar tidak membocorkan apakah email terdaftar
            throw ValidationException::withMessages([
                'data.email' => 'Email atau kata sandi salah.',
            ]);
        }

        $user = Filament::auth()->user();

        if (
            ($user instanceof FilamentUser) &&
            (! $user->canAccessPanel(Filament::getCurrentPanel()))
        ) {
            Filament::auth()->logout();
            throw ValidationException::withMessages([
                'data.email' => 'Akun tidak memiliki izin akses panel ini.',
            ]);
        }

        RateLimiter::clear($accountKey);
        session()->regenerate();

        Log::info('SIMPEG login success', [
            'user_id' => $user->getAuthIdentifier(),
            'ip' => $ip,
        ]);

        return app(LoginResponse::class);
    }
}
