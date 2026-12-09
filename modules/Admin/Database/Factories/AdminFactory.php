<?php

namespace Modules\Admin\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\Admin\Models\Admin;
use Modules\Product\Enums\DepartmentsNameEnum;

/**
 * @extends Factory<Admin>
 */
class AdminFactory extends Factory
{
    protected $model = Admin::class;

    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'password' => 'password',
            'department' => fake()->randomElement(
                DepartmentsNameEnum::getArray()
            ),
            'is_active' => true,
            'last_login_at' => fake()->optional()->dateTime(),
        ];
    }

    public function superAdmin(): static
    {
        return $this->state(fn () => [
            'name' => 'Super Admin',
            'department' => null,
        ]);
    }

    public function inactive(): static
    {
        return $this->state(fn () => [
            'is_active' => false,
        ]);
    }

    public function department(string $department): static
    {
        return $this->state(fn () => [
            'department' => $department,
        ]);
    }
}
