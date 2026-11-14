<?php
declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Class SetupEtcTables
 */
class SetupEtcTables extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('etc_continents', function (Blueprint $table) {
            $table->id('id');
            $table->char('iso2', 2);
            $table->string('name');
            $table->timestamps();
        });

        Schema::create('etc_currencies', function (Blueprint $table) {
            $table->id('id');
            $table->char('num_code', 8);
            $table->char('alpha_code', 16);
            $table->tinyInteger('minor_unit')->default(2);
            $table->string('name');
            $table->string('symbol', 10)->nullable();
            $table->boolean('is_active')->default(false);
            $table->timestamps();

            $table->unique('num_code', 'currencies_num_code');
            $table->unique('alpha_code', 'currencies_alpha_code');
        });

        Schema::create('etc_countries', function (Blueprint $table) {
            $table->id('id');
            $table->foreignId('continent_id');
            $table->string('name');
            $table->char('iso2', 2);
            $table->char('iso3', 3);
            $table->boolean('is_active')->default(false);
            $table->timestamps();

            $table->foreign('continent_id', 'countries_cid')
                  ->references('id')->on('etc_continents')
                  ->restrictOnDelete()->cascadeOnUpdate();
        });

        Schema::create('etc_country_currency', function (Blueprint $table) {
            $table->id('id');
            $table->foreignId('country_id');
            $table->foreignId('currency_id');
            $table->timestamps();

            $table->foreign('country_id', 'cc_country_id')
                  ->references('id')->on('etc_countries')
                  ->cascadeOnUpdate()->cascadeOnDelete();

            $table->foreign('currency_id', 'cc_currency_id')
                  ->references('id')->on('etc_currencies')
                ->cascadeOnUpdate()->cascadeOnDelete();
        });

        Schema::create('etc_regions', function (Blueprint $table) {
            $table->id('id');
            $table->foreignId('country_id');
            $table->string('name', 180);
            $table->string('capital');
            $table->boolean('is_active')->default(false);
            $table->timestamps();

            $table->unique(['country_id', 'name'], 'regions_name');

            $table->foreign('country_id', 'regions_cid')
                  ->references('id')->on('etc_countries')
                  ->cascadeOnUpdate()->restrictOnDelete();
        });

        Schema::create('etc_districts', function (Blueprint $table) {
            $table->id('id');
            $table->string('name');
            $table->foreignId('region_id');
            $table->timestamps();

            $table->foreign('region_id', 'districts_rid')
                  ->references('id')->on('etc_regions')
                ->cascadeOnUpdate()->restrictOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('etc_districts');
        Schema::dropIfExists('etc_regions');
        Schema::dropIfExists('etc_country_currency');
        Schema::dropIfExists('etc_countries');
        Schema::dropIfExists('etc_currencies');
        Schema::dropIfExists('etc_continents');
    }
}
