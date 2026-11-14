<?php
declare(strict_types=1);

namespace Database\Factories\CMS;

use App\Models\CMS\Slide;
use Illuminate\Database\Eloquent\Factories\Factory;

class SlideFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Slide::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition(): array
    {
        $faker = $this->faker;

        return [
            'title'        => $faker->sentence(3),
            'description'  => $faker->sentence(10),
            'action_url'   => $faker->url,
            'action_label' => $faker->sentence(2),
        ];
    }
}
