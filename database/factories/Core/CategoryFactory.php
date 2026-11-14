<?php
declare(strict_types=1);

namespace Database\Factories\Core;

use App\Models\Core\Category;
use App\Models\Core\Route;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class CategoryFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Category::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition(): array
    {
        return [
            'cardinality'     => 1,
            'name'            => $name = $this->faker->word,
            'slug'            => Str::slug($name),
            'billing_measure' => $this->faker->randomKey(Route::billingMeasures()),
        ];
    }
}
