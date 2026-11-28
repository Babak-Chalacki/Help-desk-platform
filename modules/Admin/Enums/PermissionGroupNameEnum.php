<?php

namespace Modules\Admin\Enums;

enum PermissionGroupNameEnum: string
{
    case ROLE = 'role';
    case ADMIN = 'admin';
    case USER = 'user';
    case DASHBOARD = 'dashboard';
    case TICKET = 'ticket';
}
