<?php
declare(strict_types=1);

namespace Database\Factories\CMS;

use App\Models\CMS\Page;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class PageFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Page::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition(): array
    {
        $faker = $this->faker;
        return [
            'cardinality'    => 0,
            'title'          => $title = $faker->words(2, true),
            'slug'           => Str::slug($title),
            'summary'        => $faker->realText(200),
            'content'        => $faker->realText(2000),
            'is_published'   => true,
            'show_in_menu'   => true,
            'show_in_footer' => true,
        ];
    }
}
