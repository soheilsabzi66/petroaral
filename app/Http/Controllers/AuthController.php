<?php
namespace App\Http\Controllers;
use App\Mail\VerifyEmailMail;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function showLogin() { return view('auth.login'); }

    public function login(Request $request)
    {
        $data = $request->validate([
            'email' => ['required','email'],
            'password' => ['required','string','min:6'],
        ]);
        $user = User::where('email', $data['email'])->first();
        if (!$user || !Hash::check($data['password'], $user->password)) {
            return back()->withErrors(['email' => __('messages.invalid_credentials')])->onlyInput('email');
        }
        if (!$user->is_active) {
            return back()->withErrors(['email' => __('messages.account_disabled')])->onlyInput('email');
        }
        if (!$user->email_verified_at) {
            return back()->withErrors(['email' => __('messages.email_not_verified')])->onlyInput('email');
        }
        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();
        $locale = $request->route('locale');
        if ($user->isAdmin() || $user->isSales()) {
            return redirect()->route('admin.dashboard', ['locale' => $locale]);
        }
        return redirect()->route('home', ['locale' => $locale]);
    }

    public function showRegister() { return view('auth.register'); }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => ['required','string','max:120'],
            'email' => ['required','email','unique:users,email'],
            'phone' => ['nullable','string','max:30'],
            'company' => ['nullable','string','max:120'],
            'password' => ['required','confirmed','min:8'],
        ]);
        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
            'company' => $data['company'] ?? null,
            'password' => Hash::make($data['password']),
            'role' => 'customer',
        ]);
        $token = Str::random(64);
        DB::table('email_verifications')->updateOrInsert(
            ['email' => $user->email],
            ['token' => hash('sha256', $token), 'created_at' => now()]
        );
        try {
            Mail::to($user->email)->send(new VerifyEmailMail($user, $token));
        } catch (\Throwable $e) {
            \Log::error('Verify mail failed: '.$e->getMessage());
        }
        return redirect()->route('login', ['locale' => $request->route('locale')])
            ->with('status', __('messages.verify_sent'));
    }

    public function verify($locale, $token)
    {
        $record = DB::table('email_verifications')
            ->where('token', hash('sha256', $token))
            ->where('created_at', '>=', now()->subHours(24))
            ->first();
        if (!$record) {
            return redirect()->route('login', ['locale' => $locale])
                ->withErrors(['email' => __('messages.invalid_token')]);
        }
        $user = User::where('email', $record->email)->first();
        if ($user) {
            $user->email_verified_at = now();
            $user->save();
        }
        DB::table('email_verifications')->where('email', $record->email)->delete();
        return redirect()->route('login', ['locale' => $locale])
            ->with('status', __('messages.email_verified'));
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('home', ['locale' => $request->route('locale')]);
    }

    public function showForgot() { return view('auth.forgot'); }

    public function sendReset(Request $request)
    {
        $data = $request->validate(['email' => ['required','email']]);
        return back()->with('status', __('messages.verify_sent'));
    }
}