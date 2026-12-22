<?php

namespace Database\Factories;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    /**
     * The current password being used by the factory.
     */
    protected static ?string $password;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password'),
            'role' => UserRole::Customer,
            'phone' => fake()->optional(0.7)->phoneNumber(),
            'company' => fake()->optional(0.7)->company(),
            'job_title' => fake()->optional(0.5)->jobTitle(),
            'is_active' => true,
            'remember_token' => Str::random(10),
        ];
    }

    public function admin(): static
    {
        return $this->state(fn (array $attributes): array => [
            'role' => UserRole::Admin,
            'job_title' => 'Operations Director',
        ]);
    }

    public function staff(): static
    {
        return $this->state(fn (array $attributes): array => [
            'role' => UserRole::Staff,
            'company' => null,
            'job_title' => fake()->randomElement([
                'Senior Engineer',
                'Support Specialist',
                'Project Coordinator',
                'Creative Lead',
                'Account Strategist',
            ]),
        ]);
    }

    public function customer(): static
    {
        return $this->state(fn (array $attributes): array => [
            'role' => UserRole::Customer,
        ]);
    }

    public function inactive(): static
    {
        return $this->state(fn (array $attributes): array => [
            'is_active' => false,
        ]);
    }

    public function unverified(): static
    {
        return $this->state(fn (array $attributes): array => [
            'email_verified_at' => null,
        ]);
    }
}
