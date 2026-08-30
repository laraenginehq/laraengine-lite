<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\PartialSignup;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<PartialSignup>
 */
class PartialSignupFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'signup_source' => 'website',
            'ip_address' => fake()->ipv4(),
            'converted_at' => null,
        ];
    }

    public function converted(): static
    {
        return $this->state(fn (array $attributes) => [
            'converted_at' => now(),
        ]);
    }
}
