<?php
declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Auth\User;
use App\Models\Core\Address;
use App\Models\Core\Brand;
use App\Models\Core\Category;
use App\Models\Core\Courier;
use App\Models\Core\Product;
use App\Models\Core\Review;
use App\Models\Core\Route;
use App\Models\ETC\Country;
use App\Models\ETC\Region;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\Sequence;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use League\Csv\Reader;

class CoreTablesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::beginTransaction();

        $brands_records     = Reader::createFromPath(__DIR__ . DS . 'data' . DS . 'product_brands_partners.csv');
        $categories_records = Reader::createFromPath(__DIR__ . DS . 'data' . DS . 'product_categories.csv');
        $product_records    = Reader::createFromPath(__DIR__ . DS . 'data' . DS . 'products.csv');
        $product_records->setHeaderOffset(0);

        $brands = collect();
        foreach ($brands_records as $row) {
            $brand_name = trim($row[0]);
            $brand_slug = Str::slug($brand_name);

            if (strlen($brand_name)) {
                $brand = Brand::findBySlug($brand_slug) ?: Brand::factory()->create();
                $brand->update([
                    'name' => $brand_name,
                    'slug' => $brand_slug,
                    //'website' => trim($row[1]), ToDo: websites
                ]);

                $brands->push($brand);
            }
        }
        $unbranded = is_object($ub = Brand::findBySlug('unbranded')) ? $ub : Brand::create(['name' => 'Unbranded', 'slug' => 'unbranded']);
        $brands->push($unbranded);

        $categories = collect();
        foreach ($categories_records as $row) {
            $category_name = $name = trim($row[0]);
            $category_slug = Str::slug($category_name);

            $category = Category::findBySlug($category_slug) ?: Category::factory()->create();
            $category->update([
                'slug'        => $category_slug,
                'name'        => $name,
                'cardinality' => 0,
            ]);

            $categories->push($category);
        }

        $products      = collect();
        $uncategorized = Category::findBySlug('others');

        foreach ($product_records as $row) {

            $product_name = trim($row['name']);
            $manufacture_year = intval(trim($row['manufacture_year']));
            $product_slug = Str::slug($product_name.'-'.$manufacture_year);
            $category_id = is_object($category = Category::findBySlug(Str::slug($row['category']))) ? $category->id : $uncategorized->id;
            $brand_id = is_object($brand = Brand::findBySlug(Str::slug($row['brand']))) ? $brand->id : $unbranded->id;

            $product = Product::findBySlug($product_slug) ?: Product::factory()->create(['category_id' => $category_id, 'brand_id' => $brand_id,'on_display'=>true]);
            $product->update([
                'slug'             => $product_slug,
                'name'             => $product_name,
                'price'            => 0,
                'category_id'      => $category_id,
                'description'      => $product->description ?: trim($row['description']),
                'brand_id'         => $brand_id,
                'manufacture_year' => $manufacture_year,
                'weight'           => intval(trim($row['weight'])),
                'dimensions'       => trim($row['dimensions']),
                'popularity'       => 0,
                'meta_data'        => [
                    'transmission' => trim($row['transmission']),
                    'fuel_type'    => trim($row['fuel_type']),
                    'engine_displacement'  => trim($row['engine_displacement']),
                    'horsepower'   => intval(trim($row['horsepower'])),
                    'torque'       => intval(trim($row['torque'])),
                    'drivetrain'   => trim($row['drivetrain']),
                ],
                'badge'            => null,
            ]);
            $products->push($product);
        }

        DB::commit();


        if (app()->environment(['local'])) {

            $allUsers = User::all();

            DB::beginTransaction();
            $couriers  = Courier::factory(10)->create();
            $locations = Region::activeOnly()->get();
            /**
             * @var Courier $courier
             */
            foreach ($couriers as $courier) {
                Route::factory($locations->count())->create([
                    'courier_id' => $courier->id,
                ])->each(function (Route $route) use ($locations) {
                    $route->update([
                        'originating_regions' => [$locations->random()->id],
                        'destination_regions' => $locations->random((int)($locations->count() / 3))->pluck('id')->all(),
                    ]);
                });
            }

            /**
             * @var Category $category
             */
            foreach ($categories as $category) {

                foreach ($category->products as $product) {
                    //$product->addMedia(__DIR__ . '/samples/media.jpg')->preservingOriginal()->toMediaCollection();
                    Review::factory(rand(5, 10))->create(['product_id' => $product->id]);
                }
            }

            $allUsers = $allUsers->merge(User::factory(150)->create());

            $defaultCountry = Country::findByISO2('NG');
            $region_ids     = $defaultCountry->regions()->pluck('id')->all();
            $allProducts    = Product::onDisplay()->get();
            $date_time      = Carbon::now();

            foreach ($allUsers as $user) {
                Address::factory(2)->state(new Sequence(
                    ['type' => Address::TYPE_BILLING],
                    ['type' => Address::TYPE_SHIPPING],
                ))->create([
                    'user_id'    => $user->id,
                    'firstname'  => $user->firstname,
                    'lastname'   => $user->lastname,
                    'email'      => $user->email,
                    'country_id' => $defaultCountry->id,
                    'region_id'  => array_rand($region_ids),
                ]);

                $wishList = $allProducts->take(rand(8, 16));
                foreach ($wishList as $product) {
                    $user->wishes()->attach($product->id, ['added_at' => $date_time]);
                }
            }

            DB::commit();
        }
    }
}
