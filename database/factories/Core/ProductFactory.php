<?php
declare(strict_types=1);

namespace Database\Factories\Core;

use App\Models\Core\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProductFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Product::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition(): array
    {
        $faker = $this->faker;
        static $price_range;

        return [
            //'photo',
            'name'             => $name = $faker->unique()->words(rand(2, 3), true),
            'slug'             => Product::makeUniqueSlug($name),
            'price'            => $faker->randomElement(is_array($price_range) ? $price_range : ($price_range = range(500, 800000, 500))),
            'description'      => $faker->realText,
            'badge'            => $faker->word,
            'manufacture_year' => $faker->year(),
            'popularity'       => rand(0, 100),
            'weight'           => $faker->randomFloat(2, 0.2, 25),
            'dimensions'       => $faker->randomFloat(4, 0.1, 10),
            'meta_data'        => [],
            'on_display'       => true,
        ];
    }
}
