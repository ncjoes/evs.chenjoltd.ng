<?php
declare(strict_types=1);

namespace Database\Factories\Core;

use App\Models\Core\Address;
use Illuminate\Database\Eloquent\Factories\Factory;

class AddressFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Address::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition(): array
    {
        $faker = $this->faker;

        return [
            'type'           => $faker->randomKey(Address::types()),
            'firstname'      => $faker->firstName(),
            'lastname'       => $faker->lastName(),
            'email'          => $faker->safeEmail(),
            'company'        => $faker->company(),
            'street_address' => $faker->streetAddress(),
            'city'           => $faker->city(),
            'zip_code'       => $faker->numerify('######'),
            'mobile_number'  => $faker->numerify('080########'),
        ];
    }
}
