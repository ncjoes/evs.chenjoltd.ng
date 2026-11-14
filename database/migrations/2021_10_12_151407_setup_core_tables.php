<?php
declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class SetupCoreTables extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('core_settings', function (Blueprint $table) {
            $table->string('group');
            $table->string('key');
            $table->text('value')->nullable();
            $table->string('default')->nullable();
            $table->string('form_type');
            $table->string('form_label');
            $table->text('form_placeholder')->nullable();
            $table->json('form_options');
            $table->boolean('required')->default(false);
            $table->string('validation_rules')->nullable();
            $table->string('description')->nullable();
            $table->smallInteger('cardinality')->default(1);
            $table->timestamps();

            $table->primary(['key', 'group']);
        });

        Schema::create('core_categories', function (Blueprint $table) {
            $table->id('id');
            $table->foreignId('parent_id')->nullable();
            $table->string('slug');
            $table->string('name');
            $table->string('photo')->nullable();
            $table->char('billing_measure', 8);
            $table->tinyInteger('cardinality')->default(0);
            $table->timestamps();

            $table->unique('slug', 'core_categories_slug');

            $table->foreign('parent_id', 'categories_pid')
                  ->references('id')->on('core_categories')
                  ->restrictOnDelete()->cascadeOnUpdate();
        });

        Schema::create('core_brands', function (Blueprint $table) {
            $table->id('id');
            $table->string('slug');
            $table->string('name');
            $table->string('photo')->nullable();
            $table->string('website')->nullable();
            $table->timestamps();

            $table->unique('slug', 'core_categories_slug');
        });

        Schema::create('core_products', function (Blueprint $table) {
            $table->id('id');
            $table->string('slug');
            $table->string('sku')->nullable();
            $table->string('photo1')->nullable();
            $table->string('photo2')->nullable();
            $table->string('name');
            $table->double('price');
            $table->text('description')->nullable();
            $table->string('badge')->nullable();
            $table->foreignId('category_id');
            $table->foreignId('brand_id');
            $table->year('manufacture_year');
            $table->integer('popularity')->default(0)->nullable();
            $table->float('weight')->nullable();
            $table->string('dimensions')->nullable();
            $table->json('meta_data');
            $table->boolean('on_display')->default(false);
            $table->timestamps();

            $table->unique('slug', 'core_products_slug');

            $table->foreign('category_id', 'products_cid')
                  ->references('id')->on('core_categories')
                  ->restrictOnDelete()->cascadeOnUpdate();

            $table->foreign('brand_id', 'products_bid')
                  ->references('id')->on('core_brands')
                  ->restrictOnDelete()->cascadeOnUpdate();
        });

        Schema::create('core_reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id');
            $table->string('reviewer_name');
            $table->string('reviewer_email');
            $table->float('score');
            $table->string('title');
            $table->tinyText('content');
            $table->boolean('is_published')->default(false);
            $table->timestamps();
        });

        Schema::create('core_wishes', function (Blueprint $table) {
            $table->foreignId('user_id'); //customer-ID
            $table->foreignId('product_id');
            $table->timestamp('added_at');

            $table->unique(['user_id', 'product_id'], 'wish_id');

            $table->foreign('user_id', 'wishes_uid')
                  ->references('id')->on('auth_users')
                  ->restrictOnDelete()->cascadeOnUpdate();

            $table->foreign('product_id', 'wishes_pid')
                  ->references('id')->on('core_products')
                  ->restrictOnDelete()->cascadeOnUpdate();
        });

        Schema::create('core_couriers', function (Blueprint $table) {
            $table->id();
            $table->string('photo')->nullable();
            $table->string('name');
            $table->string('phone')->nullable();
            $table->string('website')->nullable();
            $table->string('tracking_url')->nullable();
            $table->tinyInteger('cardinality')->default(0);
            $table->boolean('is_active')->default(false);
            $table->timestamps();
        });

        Schema::create('core_routes', function (Blueprint $table) {
            $table->id();
            $table->string('code');
            $table->foreignId('courier_id');
            $table->json('originating_regions');
            $table->json('destination_regions');
            $table->smallInteger('delivery_time');
            $table->char('billing_measure', 8);
            $table->float('unit_price');
            $table->timestamps();

            $table->foreign('courier_id', 'routes_courId')
                  ->references('id')->on('core_couriers')
                  ->cascadeOnDelete()->cascadeOnUpdate();
        });

        Schema::create('core_addresses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id');
            $table->char('type'); //Billing, Shipping
            $table->string('firstname');
            $table->string('lastname');
            $table->string('email');
            $table->string('company')->nullable();
            $table->foreignId('country_id');
            $table->foreignId('region_id');
            $table->string('street_address');
            $table->string('city');
            $table->string('zip_code');
            $table->string('mobile_number');
            $table->boolean('is_default')->default(true);
            $table->timestamps();

            $table->foreign('user_id', 'addresses_uid')
                  ->references('id')->on('auth_users')
                  ->restrictOnDelete()->cascadeOnUpdate();
        });

        Schema::create('core_carts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable();
            $table->string('tracking_id')->nullable();
            $table->json('products');
            $table->double('sub_total');
            $table->char('status');
            $table->timestamps();
        });

        Schema::create('core_orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id');
            $table->string('uuid');
            $table->integer('products_count');
            $table->double('sub_total');
            $table->double('discount')->default(0);
            $table->double('taxes')->default(0);
            $table->double('shipping_fees')->default(0);
            $table->double('net_total');
            $table->json('billing_address');
            $table->json('shipping_address');
            $table->text('order_notes')->nullable();
            $table->foreignId('courier_id');
            $table->string('tracking_code')->nullable();
            $table->json('payment_details');
            $table->json('shipping_details');
            $table->char('status');
            $table->timestamps();
            $table->timestamp('paid_at')->nullable();
            $table->timestamp('shipped_at')->nullable();
            $table->timestamp('delivered_at')->nullable();

            $table->unique('uuid');

            $table->foreign('user_id', 'orders_uid')
                  ->references('id')->on('auth_users')
                  ->restrictOnDelete()->cascadeOnUpdate();

            $table->foreign('courier_id', 'orders_cid')
                  ->references('id')->on('core_couriers')
                  ->restrictOnDelete()->cascadeOnUpdate();
        });

        Schema::create('core_order_products', function (Blueprint $table) {
            $table->foreignId('order_id');
            $table->foreignId('product_id');
            $table->tinyInteger('quantity');

            $table->unique(['order_id', 'product_id'], 'order_product_id');

            $table->foreign('order_id', 'item_oid')
                  ->references('id')->on('core_orders')
                  ->restrictOnDelete()->cascadeOnUpdate();

            $table->foreign('product_id', 'item_pid')
                  ->references('id')->on('core_products')
                  ->restrictOnDelete()->cascadeOnUpdate();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('core_order_products');
        Schema::dropIfExists('core_orders');
        Schema::dropIfExists('core_carts');
        Schema::dropIfExists('core_addresses');
        Schema::dropIfExists('core_routes');
        Schema::dropIfExists('core_couriers');
        Schema::dropIfExists('core_channels');
        Schema::dropIfExists('core_wishes');
        Schema::dropIfExists('core_reviews');
        Schema::dropIfExists('core_products');
        Schema::dropIfExists('core_brands');
        Schema::dropIfExists('core_categories');
        Schema::dropIfExists('core_settings');
    }
}
