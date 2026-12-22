<?php

namespace Database\Factories;

use App\Enums\RequestPriority;
use App\Enums\RequestStatus;
use App\Models\ServiceCategory;
use App\Models\ServiceRequest;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ServiceRequest>
 */
class ServiceRequestFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $status = fake()->randomElement(RequestStatus::cases());

        return [
            'reference_number' => 'SF-'.now()->format('Y').'-'.str_pad((string) fake()->unique()->numberBetween(1, 99999), 5, '0', STR_PAD_LEFT),
            'title' => rtrim(fake()->sentence(fake()->numberBetween(4, 7)), '.'),
            'description' => fake()->paragraphs(2, true),
            'service_category_id' => ServiceCategory::factory(),
            'customer_id' => User::factory()->customer(),
            'assigned_to' => null,
            'status' => $status,
            'priority' => fake()->randomElement(RequestPriority::cases()),
            'due_date' => fake()->dateTimeBetween('-5 days', '+21 days')->format('Y-m-d'),
            'completed_at' => $status === RequestStatus::Completed ? now()->subDays(fake()->numberBetween(0, 7)) : null,
        ];
    }

    public function status(RequestStatus $status): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => $status,
            'completed_at' => $status === RequestStatus::Completed ? now()->subDay() : null,
        ]);
    }

    public function priority(RequestPriority $priority): static
    {
        return $this->state(fn (array $attributes): array => [
            'priority' => $priority,
        ]);
    }

    public function overdue(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => RequestStatus::InProgress,
            'due_date' => today()->subDays(3)->toDateString(),
            'completed_at' => null,
        ]);
    }
}
