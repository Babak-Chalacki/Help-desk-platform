<?php

namespace Modules\Admin\Repositories;

use Modules\Admin\Models\Admin;

class AdminRepository implements AdminRepositoryInterface
{

    public function findById(int $id): ?Admin
    {
        return Admin::find($id);
    }

    public function getAdminIfEmailExists(string $email): ?Admin
    {
        return Admin::where('email', $email)->first();
    }
}
