<?php

namespace Database\Factories;

use App\Models\Country;
use App\Models\Governorate;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\User>
 */
class UserFactory extends Factory
{
    protected static ?string $password;

    public function definition(): array
    {
        $country = Country::inRandomOrder()->first();
        if (!$country) {
            throw new \Exception("No countries found! Please seed the countries table.");
        }

        $governorate = $country->governorates()->inRandomOrder()->first();
        if (!$governorate) {
            throw new \Exception("No governorates found for country {$country->id}! Please seed the governorates table.");
        }

        return [
            'name' => fake()->name(),
            'mobile' => fake()->unique()->numerify('050#######'),
            'is_mobile_verified' => fake()->boolean(),
            'mobile_verified_at' => now(),
            'is_active' => 1,
            'country_id' => $country->id,
            'governorate_id' => $governorate->id,
            'city_id' => random_int(1, 4),
            'password' => static::$password ??= Hash::make('password'),
            'remember_token' => Str::random(10),
        ];
    }

    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_mobile_verified' => false,
            'mobile_verified_at' => null,
        ]);
    }
}
