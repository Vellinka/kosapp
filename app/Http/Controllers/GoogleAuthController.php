<?php

namespace App\Http\Controllers;

use App\Models\User;
use GuzzleHttp\Client;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;
use Throwable;

class GoogleAuthController extends Controller
{
    private function currentCallbackUrl(Request $request): string
    {
        $configured = config('services.google.redirect');
        if (!empty($configured)) {
            return trim($configured);
        }

        $scheme = $request->header('x-forwarded-proto') ?: $request->getScheme();
        $host = $request->header('x-forwarded-host') ?: $request->getHttpHost();

        return $scheme . '://' . $host . '/auth/google/callback';
    }

    public function redirectToGoogle(Request $request)
    {
        try {
            return Socialite::driver('google')
                ->setHttpClient(new Client(['verify' => false]))
                ->redirectUrl($this->currentCallbackUrl($request))
                ->redirect();
        } catch (Throwable $e) {
            return redirect('/login')->withErrors([
                'email' => 'Gagal terhubung ke Google: ' . $e->getMessage(),
            ]);
        }
    }

    public function handleGoogleCallback(Request $request)
    {
        if ($request->has('error')) {
            return redirect('/login')->withErrors([
                'email' => 'Login Google dibatalkan (' . $request->get('error') . ').',
            ]);
        }

        try {
            $googleUser = Socialite::driver('google')
                ->setHttpClient(new Client(['verify' => false]))
                ->redirectUrl($this->currentCallbackUrl($request))
                ->stateless()
                ->user();

            $email = $googleUser->getEmail();
            $user = $email ? User::where('email', $email)->first() : null;

            if (!$user) {
                return redirect('/login')->withErrors([
                    'email' => 'Akun Google (' . ($email ?? 'tidak diketahui') . ') belum terdaftar di KosApp. Silakan daftar terlebih dahulu.',
                ]);
            }

            if (empty($user->google_id)) {
                $user->forceFill([
                    'google_id' => $googleUser->getId(),
                ])->saveQuietly();
            }

            Auth::login($user);
            $request->session()->regenerate();

            return redirect($user->role === 'admin' ? '/admin/dashboard' : '/penghuni/dashboard');
        } catch (Throwable $e) {
            return redirect('/login')->withErrors([
                'email' => 'Akun ini belum terdaftar di KosApp atau verifikasi Google gagal. Silakan daftar terlebih dahulu.',
            ]);
        }
    }
}