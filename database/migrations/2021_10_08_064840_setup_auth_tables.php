<?php
declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Class SetupAuthTables
 */
class SetupAuthTables extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('auth_users', function (Blueprint $table) {
            $table->id('id');
            $table->string('uuid', 16);
            $table->string('firstname');
            $table->string('lastname');
            $table->date('date_of_birth')->nullable();
            $table->string('mobile_number');
            $table->char('gender')->nullable();
            $table->string('email');
            $table->string('password');
            $table->foreignId('referrer_id')->nullable();
            $table->json('settings');
            $table->timestamp('email_verified_at')->nullable();
            $table->rememberToken();
            $table->nullableTimestamps();
            $table->softDeletes();

            $table->foreign('referrer_id', 'users_referrer_id')
                  ->references('id')->on('auth_users')
                  ->onDelete('set null')->onUpdate('cascade');
        });

        Schema::create('auth_password_resets', function (Blueprint $table) {
            $table->string('email')->index();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('auth_roles', function (Blueprint $table) {
            $table->id('id');
            $table->string('name', 180)->unique();
            $table->string('display_name')->nullable();
            $table->string('description')->nullable();
            $table->timestamps();
        });

        Schema::create('auth_permissions', function (Blueprint $table) {
            $table->id('id');
            $table->string('name', 180)->unique();
            $table->string('display_name')->nullable();
            $table->string('description')->nullable();
            $table->timestamps();
        });

        Schema::create('auth_role_user', function (Blueprint $table) {
            $table->foreignId('role_id');
            $table->foreignId('user_id');

            $table->foreign('role_id', 'ru_rid')->references('id')->on('auth_roles')
                  ->onUpdate('cascade')->onDelete('cascade');
            $table->foreign('user_id', 'ru_uid')->references('id')->on('auth_users')
                  ->onUpdate('cascade')->onDelete('cascade');

            $table->unique(['user_id', 'role_id'], 'rs_uid_rid');
        });

        Schema::create('auth_permission_user', function (Blueprint $table) {
            $table->foreignId('permission_id');
            $table->foreignId('user_id');

            $table->foreign('permission_id', 'pu_pid')->references('id')->on('auth_permissions')
                  ->onUpdate('cascade')->onDelete('cascade');
            $table->foreign('user_id', 'pu_uid')->references('id')->on('auth_users')
                  ->onUpdate('cascade')->onDelete('cascade');

            $table->unique(['user_id', 'permission_id']);
        });

        Schema::create('auth_permission_role', function (Blueprint $table) {
            $table->foreignId('permission_id');
            $table->foreignId('role_id');

            $table->foreign('permission_id', 'pr_pid')->references('id')->on('auth_permissions')
                  ->onUpdate('cascade')->onDelete('cascade');
            $table->foreign('role_id', 'pr_rid')->references('id')->on('auth_roles')
                  ->onUpdate('cascade')->onDelete('cascade');

            $table->primary(['permission_id', 'role_id'], 'pr_pk');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('auth_permission_user');
        Schema::dropIfExists('auth_permission_role');
        Schema::dropIfExists('auth_permissions');
        Schema::dropIfExists('auth_role_user');
        Schema::dropIfExists('auth_roles');
        Schema::dropIfExists('auth_password_resets');
        Schema::dropIfExists('auth_users');
    }
}
