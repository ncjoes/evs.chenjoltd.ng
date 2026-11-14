<?php
declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class SetupCmsTables extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('cms_pages', function (Blueprint $table) {
            $table->id('id');
            $table->smallInteger('cardinality')->default(0);
            $table->string('slug');
            $table->string('title');
            $table->text('summary')->nullable();
            $table->longText('content');
            $table->string('cover_photo')->nullable();
            $table->string('thumb_photo')->nullable();
            $table->boolean('system_defined')->default(false);
            $table->boolean('show_in_menu')->default(true);
            $table->boolean('show_in_footer')->default(true);
            $table->boolean('is_published')->default(false);
            $table->nullableTimestamps();
            $table->softDeletes();

            $table->unique('slug', 'pages_slug');
        });

        Schema::create('cms_posts', function (Blueprint $table) {
            $table->id('id');
            $table->string('slug', 180);
            $table->string('title');
            $table->text('summary')->nullable();
            $table->longText('content');
            $table->string('cover_photo')->nullable();
            $table->string('category')->nullable();
            $table->text('tags');
            $table->string('author_name')->nullable();
            $table->boolean('allow_comments')->default(false);
            $table->nullableTimestamps();
            $table->timestamp('published_at')->nullable();
            $table->boolean('is_published')->default(false);
            $table->softDeletes();

            $table->unique('slug', 'cms_posts_slug');
        });

        Schema::create('cms_faqs', function (Blueprint $table) {
            $table->id('id');
            $table->string('group');
            $table->smallInteger('cardinality')->default(0);
            $table->string('question');
            $table->text('answer');
            $table->boolean('is_published')->default(true);
            $table->nullableTimestamps();
            $table->softDeletes();
        });

        Schema::create('cms_redirects', function (Blueprint $table) {
            $table->id('id');
            $table->string('slug');
            $table->string('destination');
            $table->nullableTimestamps();

            $table->unique('slug', 'cms_redirects_slug');
        });

        Schema::create('cms_slides', function (Blueprint $table) {
            $table->id('id');
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('photo')->nullable();
            $table->string('action_url')->nullable();
            $table->string('action_label')->nullable();
            $table->tinyInteger('cardinality')->default(0);
            $table->nullableTimestamps();
            $table->softDeletes();
        });

        Schema::create('cms_media', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->morphs('model');
            $table->uuid('uuid')->nullable()->unique();
            $table->string('collection_name');
            $table->string('name');
            $table->string('file_name');
            $table->string('mime_type')->nullable();
            $table->string('disk');
            $table->string('conversions_disk')->nullable();
            $table->unsignedBigInteger('size');
            $table->json('manipulations');
            $table->json('custom_properties');
            $table->json('generated_conversions');
            $table->json('responsive_images');
            $table->unsignedInteger('order_column')->nullable();

            $table->nullableTimestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('cms_media');
        Schema::dropIfExists('cms_slides');
        Schema::dropIfExists('cms_redirects');
        Schema::dropIfExists('cms_faqs');
        Schema::dropIfExists('cms_posts');
        Schema::dropIfExists('cms_pages');
        Schema::dropIfExists('cms_categories');
    }
}
