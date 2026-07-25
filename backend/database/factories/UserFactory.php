<?php
namespace Database\Factories;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;

class UserFactory extends Factory
{
    public function definition(): array
    {
        return [
            'full_name'         => fake()->name(),
            'email'             => fake()->unique()->safeEmail(),
            'phone'             => '030' . fake()->numerify('########'),
            'password'          => Hash::make('password'),
            'is_verified'       => true,
            'email_verified_at' => now(),
            'remember_token'    => Str::random(10),
        ];
    }
}
