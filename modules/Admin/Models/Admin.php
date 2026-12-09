<?php

namespace Modules\Admin\Models;

use Filament\Panel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Modules\Admin\Database\Factories\AdminFactory;
use Modules\Ticket\Models\TicketMessage;
use Spatie\Permission\Traits\HasRoles;
use Filament\Models\Contracts\FilamentUser;
use Illuminate\Database\Eloquent\Factories\Factory;

class Admin extends Authenticatable implements FilamentUser
{
    use HasRoles, HasFactory;

    protected $fillable = [
        'name',
        'email',
        'password',
        'is_active',
        'last_login_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'is_active' => 'boolean',
            'last_login_at' => 'datetime',
        ];
    }

    protected $guard_name = 'admin';

    public function canAccessPanel(Panel $panel): bool
    {
        return $panel->getId() === 'admin' && $this->hasPermissionTo('dashboard index','admin');
    }

    public function TicketMessages(): HasMany
    {
        return $this->hasMany(TicketMessage::class,'admin_id');
    }

    protected static function newFactory(): Factory
    {
        return AdminFactory::new();
    }
}
