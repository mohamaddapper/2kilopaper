<?php
namespace App\Http\Controllers;

use App\Models\User;
use App\Services\OtpService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function show() { return view('auth.login'); }

    public function send(Request $r, OtpService $otp)
    {
        $phone = normalize_phone((string) $r->input('phone'));
        if (!preg_match('/^09\d{9}$/', $phone)) {
            return back()->withErrors(['phone' => 'شماره موبایل معتبر نیست (مثال: 09123456789)'])->withInput();
        }
        if ($err = $otp->send($phone, $r->ip())) {
            return back()->withErrors(['phone' => $err])->withInput();
        }
        session(['otp_phone' => $phone]);
        return redirect()->route('login.code');
    }

    public function codeForm()
    {
        $phone = session('otp_phone');
        abort_unless($phone, 404);
        $existing = User::where('phone', $phone)->first();
        $needsName = !$existing || empty(trim((string) $existing->name));
        return view('auth.code', ['phone' => $phone, 'needsName' => $needsName]);
    }

    public function verify(Request $r, OtpService $otp)
    {
        $phone = session('otp_phone');
        abort_unless($phone, 404);

        $existing = User::where('phone', $phone)->first();
        $needsName = !$existing || empty(trim((string) $existing->name));
        if ($needsName) {
            $r->validate([
                'name' => 'required|string|max:120',
            ], [
                'name.required' => 'وارد کردن نام و نام خانوادگی برای ثبت‌نام الزامی است.',
            ]);
        }

        $code = normalize_phone((string) $r->input('code'));
        if (!$otp->verify($phone, $code)) {
            return back()->withErrors(['code' => 'کد نادرست یا منقضی شده است.'])->withInput();
        }
        $user = User::firstOrCreate(['phone' => $phone]);
        if ($needsName && $r->filled('name')) {
            $user->name = trim((string) $r->input('name'));
            if ($r->filled('company_name')) {
                $user->company_name = trim((string) $r->input('company_name'));
            }
            $user->save();
        }
        try {
            $user->forceFill(['last_login_at' => now()])->saveQuietly();
        } catch (\Throwable $e) {}
        $r->session()->forget('otp_phone');
        $r->session()->regenerate();
        Auth::login($user, true);
        return redirect()->intended(route('dashboard'));
    }

    public function logout(Request $r)
    {
        Auth::logout();
        $r->session()->invalidate();
        $r->session()->regenerateToken();
        return redirect('/');
    }
}
