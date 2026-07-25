<?php
namespace Database\Factories;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class ProductFactory extends Factory
{
    public function definition(): array
    {
        $name  = fake()->words(3, true);
        $price = fake()->randomElement([1999, 2199, 2499, 2999, 3299, 3999]);
        return [
            'name'             => ucwords($name),
            'slug'             => Str::slug($name) . '-' . fake()->unique()->randomNumber(4),
            'description'      => fake()->paragraph(3),
            'gender'           => 'girls',
            'age_min'          => 3,
            'age_max'          => 12,
            'price'            => $price,
            'compare_at_price' => $price * 2,
            'sku'              => 'LB-' . strtoupper(fake()->bothify('??##')),
            'stock_quantity'   => fake()->numberBetween(10, 100),
            'is_active'        => true,
            'is_featured'      => fake()->boolean(30),
            'tag'              => fake()->randomElement(['sale', 'new', null]),
            'rating_avg'       => fake()->randomFloat(1, 4.0, 5.0),
            'rating_count'     => fake()->numberBetween(5, 80),
            'primary_image_url'=> 'https://images.unsplash.com/photo-1622290291468-a28f7a7dc6a8?w=700&q=80',
        ];
    }
}
