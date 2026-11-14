<?php
declare(strict_types=1);

namespace Database\Factories\Core;

use App\Models\Core\Order;
use Illuminate\Database\Eloquent\Factories\Factory;

class OrderFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Order::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition(): array
    {
        $faker = $this->faker;

        return [
            //'user_id',
            //'uuid' => Order::generateUUID(),
            //'products_count',
            //'sub_total',
            //'discount',
            //'taxes',
            //'shipping_fees',
            //'net_total',
            //'billing_address',
            //'shipping_address',
            //'courier_id',
            //'payment_details',
            //'status',
            //'date_shipped',
        ];
    }
}
