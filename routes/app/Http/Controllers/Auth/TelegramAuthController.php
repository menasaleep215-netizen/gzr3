<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Str;

class TelegramAuthController extends Controller
{
    /**
     * Handle Telegram Login Widget callback.
     */
    public function callback(Request $request): RedirectResponse
    {
        $botToken = Config::get('services.telegram.bot_token');
        $botUsername = Config::get('services.telegram.bot_username');

        if (!$botToken || !$botUsername) {
            return redirect()->route('login')
                ->withErrors(['telegram' => 'يرجى ضبط مفاتيح تيليجرام في ملف .env']);
        }

        // Verify signature according to Telegram spec
        $expectedHash = $request->input('hash');
        $data = collect($request->except('hash'))
            ->sortKeys()
            ->map(fn ($value, $key) => $key . '=' . $value)
            ->implode("\n");

        $secretKey = hash('sha256', $botToken, true);
        $calculatedHash = hash_hmac('sha256', $data, $secretKey);

        if (!hash_equals((string) $expectedHash, (string) $calculatedHash)) {
            return redirect()->route('login')
                ->withErrors(['telegram' => 'فشل التحقق من بيانات تيليجرام']);
        }

        // Optional: reject old auth payloads (older than 24h)
        $authDate = (int) $request->input('auth_date', 0);
        if ($authDate > 0 && (time() - $authDate) > 86400) {
            return redirect()->route('login')
                ->withErrors(['telegram' => 'انتهت صلاحية محاولة تسجيل الدخول عبر تيليجرام']);
        }

        $telegramId = (string) $request->input('id');
        $telegramUsername = (string) $request->input('username');
        $firstName = (string) $request->input('first_name');
        $lastName = (string) $request->input('last_name');
        $photoUrl = (string) $request->input('photo_url');

        $displayName = trim($firstName . ' ' . $lastName) ?: ($telegramUsername ?: 'Telegram User');

        $user = User::query()
            ->where('telegram_id', $telegramId)
            ->orWhere(function ($q) use ($telegramUsername) {
                if ($telegramUsername) {
                    $q->where('username', $telegramUsername);
                }
            })
            ->first();

        if (!$user) {
            $syntheticEmail = 'tg' . $telegramId . '@telegram.local';
            $username = $telegramUsername ?: ('tg_' . $telegramId);

            $user = User::create([
                'name' => $displayName,
                'email' => $syntheticEmail,
                'username' => $username,
                'password' => Str::password(24), // hashed via casts
            ]);

            // Save Telegram-specific fields (not mass-assignable by default)
            $user->telegram_id = $telegramId;
            if ($telegramUsername) {
                $user->telegram_username = $telegramUsername;
            }
            if ($photoUrl) {
                $user->avatar_url = $photoUrl;
            }
            // Consider Telegram as verified identity
            $user->email_verified_at = now();
            $user->save();
        } else {
            // Keep Telegram fields updated if changed
            $dirty = false;
            if ($user->telegram_id !== $telegramId) { $user->telegram_id = $telegramId; $dirty = true; }
            if ($telegramUsername && $user->telegram_username !== $telegramUsername) { $user->telegram_username = $telegramUsername; $dirty = true; }
            if ($photoUrl && $user->avatar_url !== $photoUrl) { $user->avatar_url = $photoUrl; $dirty = true; }
            if ($dirty) { $user->save(); }
        }

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->intended(route('dashboard', absolute: false));
    }
}