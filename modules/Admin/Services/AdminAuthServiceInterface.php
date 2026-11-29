<?php

namespace Modules\Admin\Services;
use Inertia\Response;
use Modules\Admin\Http\Requests\AdminLoginRequest;
interface AdminAuthServiceInterface
{
    /**
     * @param AdminLoginRequest $request
     */
    public function sendLogin(AdminLoginRequest $request);

    /**
     * @return Response
     */
    public function getLogin(): Response;

    /**
     * @return mixed
     */
    public function logout(): mixed;

    /**
     * @return Response
     */
    public function dashboard(): Response;
}
