<?php

namespace Modules\Admin\Http\Controllers;

use App\Http\Controllers\Controller;
use Inertia\Inertia;
use Inertia\Response;
use Modules\Admin\Http\Requests\AdminLoginRequest;
use Modules\Admin\Services\AdminAuthServiceInterface;

class AuthController extends Controller
{
    public function __construct
    (
        readonly private AdminAuthServiceInterface $adminAuthService
    )
    {}
    public function getLogin(): Response
    {
        return $this->adminAuthService->getLogin();
    }

    public function sendLogin(AdminLoginRequest $request)
    {
        return $this->adminAuthService->sendLogin($request);
    }

    public function logout()
    {
        return $this->adminAuthService->logout();
    }

    public function dashboard(): Response
    {
        return $this->adminAuthService->dashboard();
    }
}        return Inertia::render('Dashboard');

