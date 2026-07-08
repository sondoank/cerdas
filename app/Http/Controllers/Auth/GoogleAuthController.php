<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;
use App\Models\Antrian;
use Modules\Device\Models\Device;
use Modules\SettingAi\Models\SettingAi;
use Modules\Produk\Models\Produk;

use Illuminate\Support\Str;
use App\Models\Contact;

class GoogleAuthController extends Controller
{
    /**
     * Redirect the user to the Google authentication page.
     *
     * @return \Symfony\Component\HttpFoundation\RedirectResponse
     */
    public function redirectToGoogle(Request $request)
    {
        if ($request->type == 'portal' || $request->getHost() == 'portal.aiwhat.in') {
            session(['google_auth_type' => 'portal']);
        } else {
            session(['google_auth_type' => 'standard']);
        }
        return Socialite::driver('google')->redirect();
    }

    /**
     * Obtain the user information from Google.
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function handleGoogleCallback()
    {
        try {
            $googleUser = Socialite::driver('google')->user();
            $authType = session('google_auth_type', 'standard');
            
            $user = User::where('email', $googleUser->getEmail())->first();

            if ($user) {
                // Update existing user
                $user->update([
                    'google_id' => $googleUser->getId(),
                    'google_token' => $googleUser->token,
                    'google_refresh_token' => $googleUser->refreshToken,
                ]);
            } else {
                // Determine Role
                $roleId = ($authType == 'portal') ? 3 : 2;

                // Create new user (Auto-register as Trial)
                $user = User::create([
                    'name' => $googleUser->getName(),
                    'email' => $googleUser->getEmail(),
                    'google_id' => $googleUser->getId(),
                    'google_token' => $googleUser->token,
                    'google_refresh_token' => $googleUser->refreshToken,
                    'password' => bcrypt(Str::random(16)),
                    'username' => explode('@', $googleUser->getEmail())[0] . rand(100, 999),
                    'role_id' => $roleId,
                    'exp_date' => now()->addDays(7),
                    'produk' => 'Trial',
                    'saldo' => 0,
                    'created_at' => now(),
                ]);

                if ($roleId == 3) {
                    // Initial Setup for Portal User
                    Contact::init($user->id);

                    // Send Welcome Email for Portal
                    try {
                        \Illuminate\Support\Facades\Mail::to($user->email)->send(new \App\Mail\DynamicNotificationEmail(3, [
                            'nama' => $user->name,
                            'panggilan' => $user->name,
                            'produk' => 'Trial (Portal - Google)',
                            'dashboard_url' => route('client.portal.dashboard'),
                        ]));
                    } catch (\Exception $e) {
                        \Illuminate\Support\Facades\Log::error("Failed to send Google Portal Welcome email: " . $e->getMessage());
                    }
                } else {
                    // Initial Setup for new Standard user (Pattern from OrderController)
                    $this->setupNewUser($user);
                }
            }

            Auth::login($user);

            // Redirect based on role or auth type
            if ($user->role_id == 3 || $authType == 'portal') {
                return redirect()->route('client.portal.dashboard');
            }

            return redirect()->route('dashboard');

        } catch (\Exception $e) {
            Log::error('Google Auth Error: ' . $e->getMessage());
            $redirectUrl = (session('google_auth_type') == 'portal') ? route('client.portal.register') : '/';
            return redirect($redirectUrl)->with('error', 'Gagal login/daftar dengan Google: ' . $e->getMessage());
        }
    }

    /**
     * Initial setup for a new Google-registered user.
     */
    private function setupNewUser($user)
    {
        try {
            // 1. Create AI Setting
            $set_default = SettingAi::where('id', 1)->first();
            $set_ai = SettingAi::create([
                'title' => 'Set AI ' . $user->name,
                'user_id' => $user->id,
                'prompt_ai' => $set_default->prompt_ai ?? '',
                'created_at' => now(),
            ]);

            // 2. Create Device
            $device = Device::create([
                'label' => $user->name,
                'user_id' => $user->id,
                'server_id' => '1',
                'setting_ai_id' => $set_ai->id,
                'status' => 'OFFLINE',
                'exp_date' => $user->exp_date,
                'exp_status' => '1',
                'ai' => 0,
                'created_at' => now(),
            ]);

            // 3. Create Product limitation
            Produk::create([
                'user_id' => $user->id,
                'device_id' => $device->id,
                'limitation' => 1000, // Trial limit
                'wa_type' => 'unofficial',
                'created_at' => now(),
            ]);
        } catch (\Exception $e) {
            Log::error("Failed to setup new Google user {$user->id}: " . $e->getMessage());
        }
    }
}
