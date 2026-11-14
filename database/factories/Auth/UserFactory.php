<?php
declare(strict_types=1);

namespace Database\Factories\Auth;

use App\Models\Auth\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class UserFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = User::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition(): array
    {
        return [
            'uuid'              => User::generateUUID(),
            'email'             => $this->faker->unique()->safeEmail(),
            'password'          => '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', // password
            'gender'            => $gender = $this->faker->randomKey(User::genders()),
            'firstname'         => ($gender == 'F' ? $this->faker->firstNameFemale() : $this->faker->firstNameMale()),
            'lastname'          => $this->faker->lastName,
            'mobile_number'     => $this->faker->numerify('080########'),
            'date_of_birth'     => $this->faker->dateTimeBetween('-48 years', '-13 years'),
            'settings'          => User::defaultSettings(),
            'email_verified_at' => now(),
            'remember_token'    => Str::random(10),
        ];
    }

    /**
     * Indicate that the model's email address should be unverified.
     *
     * @return \Illuminate\Database\Eloquent\Factories\Factory
     */
    public function unverified(): Factory
    {
        return $this->state(function (array $attributes) {
            return [
                'email_verified_at' => null,
            ];
        });
    }
}
