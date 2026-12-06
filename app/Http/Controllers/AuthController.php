<?php

namespace App\Http\Controllers;

use App\Enums\CompanyStatus;
use App\Enums\Role;
use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password as PasswordRule;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()->withErrors(['email' => 'Email hoặc mật khẩu không đúng.'])->onlyInput('email');
        }

        if ($request->user()->is_locked) {
            $this->signOut($request);

            return back()->withErrors(['email' => 'Tài khoản của bạn đã bị khoá.'])->onlyInput('email');
        }

        $request->session()->regenerate();

        return redirect()->intended($this->homeFor($request->user()));
    }

    public function showRegister(): View
    {
        return view('auth.register');
    }

    public function register(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'role' => ['required', Rule::in([Role::Candidate->value, Role::Recruiter->value])],
            'name' => ['required', 'string', 'max:255'],
            'company_name' => ['nullable', 'required_if:role,recruiter', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', PasswordRule::min(8)],
        ]);

        $user = DB::transaction(function () use ($data) {
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => $data['password'],
                'role' => $data['role'],
            ]);

            if ($user->hasRole(Role::Recruiter)) {
                $user->company()->create(['name' => $data['company_name'], 'status' => CompanyStatus::Pending]);
            }

            return $user;
        });

        Auth::login($user);
        $request->session()->regenerate();

        return redirect($this->homeFor($user))->with('success', 'Tạo tài khoản thành công. Chào mừng bạn đến với ForestMap!');
    }

    public function logout(Request $request): RedirectResponse
    {
        $this->signOut($request);

        return redirect()->route('home');
    }

    public function showForgotPassword(): View
    {
        return view('auth.forgot-password');
    }

    public function sendResetLink(Request $request): RedirectResponse
    {
        $request->validate(['email' => ['required', 'email']]);

        Password::sendResetLink($request->only('email'));

        // Luôn báo thành công để không lộ email nào đã đăng ký
        return back()->with('status', 'Nếu email tồn tại, link đặt lại mật khẩu đã được gửi.');
    }

    public function showResetPassword(Request $request, string $token): View
    {
        return view('auth.reset-password', ['token' => $token, 'email' => $request->query('email')]);
    }

    public function resetPassword(Request $request): RedirectResponse
    {
        $request->validate([
            'token' => ['required'],
            'email' => ['required', 'email'],
            'password' => ['required', 'confirmed', PasswordRule::min(8)],
        ]);

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function (User $user, string $password) {
                $user->forceFill(['password' => $password, 'remember_token' => Str::random(60)])->save();
                event(new PasswordReset($user));
            }
        );

        return $status === Password::PASSWORD_RESET
            ? redirect()->route('login')->with('status', 'Đặt lại mật khẩu thành công, vui lòng đăng nhập.')
            : back()->withErrors(['email' => 'Link đặt lại mật khẩu không hợp lệ hoặc đã hết hạn.'])->onlyInput('email');
    }

    private function homeFor(User $user): string
    {
        return match ($user->role) {
            Role::Admin => url('/admin'),
            Role::Recruiter => route('recruiter.dashboard'),
            Role::Candidate => route('jobs.index'),
        };
    }

    private function signOut(Request $request): void
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
    }
}
