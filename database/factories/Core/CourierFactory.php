<?php
declare(strict_types=1);

namespace Database\Factories\Core;

use App\Models\Core\Courier;
use Illuminate\Database\Eloquent\Factories\Factory;

class CourierFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Courier::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition(): array
    {
        return [
            'photo'        => null,
            'name'         => $this->faker->company,
            'phone'        => $this->faker->numerify('080########'),
            'website'      => $url = get_domain($this->faker->url()),
            'tracking_url' => 'https://' . $url . '/tracking',
            'cardinality'  => 0,
            'is_active'    => true,
        ];
    }
}
