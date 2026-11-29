<?php

namespace Modules\Admin\Repositories;

use Modules\Admin\Models\Admin;

interface AdminRepositoryInterface
{
    /**
     * @param int $id
     * @return Admin|null
     */
    public function findById(int $id): ?Admin;

    public function getAdminIfEmailExists(string $email): ?Admin;
}
