<?php
declare(strict_types=1);

namespace Database\Factories\Core;

use App\Models\Core\Brand;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class BrandFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Brand::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition(): array
    {
        $faker = $this->faker;

        return [
            'name'    => $name = $faker->company(),
            'slug'    => Str::slug($name),
            'website' => get_domain($faker->url),
        ];
    }
}
