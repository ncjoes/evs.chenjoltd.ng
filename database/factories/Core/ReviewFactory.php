<?php
declare(strict_types=1);

namespace Database\Factories\Core;

use App\Models\Core\Review;
use Illuminate\Database\Eloquent\Factories\Factory;

class ReviewFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Review::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition(): array
    {
        $faker = $this->faker;

        return [
            'reviewer_name'  => $faker->name(),
            'reviewer_email' => $faker->safeEmail,
            'score'          => rand(1, 5),
            'title'          => $faker->words(5, true),
            'content'        => $faker->realText,
            'is_published'   => true,
        ];
    }
}
