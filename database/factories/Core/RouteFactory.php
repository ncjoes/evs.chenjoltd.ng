<?php
declare(strict_types=1);

namespace Database\Factories\Core;

use App\Models\Core\Route;
use Illuminate\Database\Eloquent\Factories\Factory;

class RouteFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Route::class;

    /**
     * @inheritDoc
     */
    public function definition()
    {
        return [
            'code'                => 'RT' . $this->faker->unique()->randomNumber(6),
            'originating_regions' => [],
            'destination_regions' => [],
            'delivery_time'       => rand(2, 7),
            'billing_measure'     => $this->faker->randomKey(Route::billingMeasures()),
            'unit_price'          => $this->faker->randomElement(range(1500, 5000, 500)),
        ];
    }
}