<?php

namespace Modules\Admin\Services;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Inertia\Inertia;
use Inertia\Response;
use Modules\Admin\Http\Requests\AdminLoginRequest;
use Modules\Admin\Repositories\AdminRepositoryInterface;

class AdminAuthService implements AdminAuthServiceInterface
{
    public function __construct(
        private readonly AdminRepositoryInterface $adminRepository,
    ) {}

    public function getLogin(): Response
    {
        return Inertia::render('Auth/Admin/AdminLogin');
    }

    public function sendLogin(AdminLoginRequest $request): RedirectResponse
    {
        $admin = $this->adminRepository->getAdminIfEmailExists($request->email);

        if (!$admin || !Hash::check($request->password, $admin->password)) {
            return back()->withErrors([
                'email' => 'The provided credentials do not match our records.',
            ])->onlyInput('email');
        }

        Auth::guard('admin')->login(
            $admin,
            $request->boolean('remember')
        );

        $request->session()->regenerate();

        return redirect()->intended(route('admin.dashboard'));
    }

    public function dashboard(): Response
    {
        return Inertia::render('Admin/Dashboard');
    }

    public function logout(): RedirectResponse
    {
        Auth::guard('admin')->logout();

        return redirect()->route('admin.login');
    }
}
