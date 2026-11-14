<?php
declare(strict_types=1);

namespace Database\Seeders;

use App\Models\ETC\Continent;
use App\Models\ETC\Country;
use App\Models\ETC\Currency;
use App\Models\ETC\Region;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use League\Csv\Reader;

/**
 * Class EtcTablesSeeder
 */
class EtcTablesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::transaction(function () {
            $path = 'database' . DS . 'seeders' . DS . 'data' . DS . 'continent_codes.csv';
            $csv  = Reader::createFromPath(base_path($path));

            foreach ($csv as $row) {
                Continent::create([
                    'iso2' => strtoupper(trim($row[0])),
                    'name' => ucwords(trim($row[1])),
                ]);
            }
        });

        DB::transaction(function () {
            $path              = 'database' . DS . 'seeders' . DS . 'data' . DS . 'continents_countries_currencies.csv';
            $csv               = Reader::createFromPath(base_path($path));
            $default_countries = ['NGA',];

            $count = 0;
            foreach ($csv as $row) {
                if ($count++ == 0) {
                    continue;
                }

                Country::create([
                    'continent_id' => Continent::findByISO2($row[0])->id,
                    'name'         => trim($row[1]),
                    'iso2'         => trim($row[2]),
                    'iso3'         => ($iso3 = trim($row[3])),
                    'is_active'    => (in_array($iso3, $default_countries) or !app()->isLocal())
                ]);
            }
        });

        DB::transaction(function () {
            $currencies       = [];
            $default_currency = Currency::DEFAULT;
            $path             = 'database' . DS . 'seeders' . DS . 'data' . DS . 'continents_countries_currencies.csv';
            $csv              = Reader::createFromPath(base_path($path));

            $count = 0;
            foreach ($csv as $row) {
                if ($count++ == 0) {
                    continue;
                }
                $num_code = trim($row[7]);
                if (!empty($num_code)) {
                    $country = Country::findByISO2(trim($row[2]));

                    if (!key_exists($row[7], $currencies)) {
                        $currency              = Currency::create([
                            'num_code'   => $num_code,
                            'alpha_code' => ($code = trim($row[4])),
                            'minor_unit' => trim($row[5]),
                            'name'       => ucwords(trim($row[6])),
                            'is_active'  => ($code == $default_currency),
                        ]);
                        $currencies[$num_code] = $currency;
                    } else {
                        $currency = $currencies[$num_code];
                    }

                    //Associate countries and currencies
                    $country->currencies()->attach($currency->id);
                }
            }

            ///Seed crypto-currencies
            $path            = 'database' . DS . 'seeders' . DS . 'data' . DS . 'crypto_currencies.csv';
            $csv             = Reader::createFromPath(base_path($path));
            $default_cryptos = ['BTC'];

            $count = 0;
            foreach ($csv as $row) {
                if ($count++ == 0) {
                    continue;
                }
                /**
                 * @var Currency $currency
                 */
                $currency = Currency::create([
                    'num_code'   => trim($row[0]),
                    'alpha_code' => $code = trim($row[1]),
                    'minor_unit' => trim($row[2]),
                    'name'       => ucwords(trim($row[3])),
                    'is_active'  => (in_array($code, $default_cryptos) or !app()->isLocal())
                ]);
                $currency->countries()->attach(Country::all());
            }
        });
        self::updateCurrencySymbols();

        DB::transaction(function () {
            $countries = Country::all();

            /**
             * @var Country $country
             */
            foreach ($countries as $country) {
                $directory = base_path('database' . DS . 'seeders' . DS . 'data' . DS . 'locations' . DS . strtolower($country->iso2));
                if (!is_dir($directory)) continue;

                $csv   = Reader::createFromPath($directory . DS . 'regions-capitals.csv');
                $count = 0;
                foreach ($csv as $row) {
                    if ($count++ == 0) {
                        continue;
                    }

                    Region::create([
                        'country_id' => $country->id,
                        'name'       => trim($row[1]),
                        'capital'    => trim($row[2]),
                        'is_active'  => true,
                    ]);
                }

                /**
                 * $csv   = Reader::createFromPath($directory . DS . 'regions-districts.csv');
                 * $count = 0;
                 * foreach ($csv as $row) {
                 * if ($count++ == 0) {
                 * continue;
                 * }
                 *
                 * District::create([
                 * 'name'      => $row[1],
                 * 'region_id' => Region::findByName($row[2])->id,
                 * ]);
                 * }
                 */
            }
        });
    }

    /**
     * @return string
     */
    public static function updateCurrencySymbols(): string
    {
        DB::beginTransaction();
        $path = 'database' . DS . 'seeders' . DS . 'data' . DS . 'currency_symbols.csv';
        $csv  = Reader::createFromPath(base_path($path));

        $count    = 0;
        $affected = 0;
        foreach ($csv as $row) {
            if ($count++ == 0) {
                continue;
            }
            $alpha_code = substr(trim($row[0]), 0, 3);
            $currency   = Currency::where('alpha_code', $alpha_code)->first();
            /**
             * @var Currency $currency
             */
            if (is_object($currency) and $currency->update(['symbol' => trim($row[2])])) $affected++;
        }
        DB::commit();

        return $affected . " currencies updated.";
    }
}
