<?php
declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Auth\Role;
use App\Models\CMS\Category;
use App\Models\CMS\Faq;
use App\Models\CMS\Page;
use App\Models\CMS\Post;
use App\Models\CMS\Slide;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CmsTablesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::transaction(function () {

            $editorRole = Role::create([
                'name'         => Role::EDITOR,
                'display_name' => 'Content-Editor',
                'description'  => "Site Content Editor",
            ]);
            $adminRole  = Role::findByName(Role::ADMIN);
            /**
             * @var \App\Models\Auth\User $user
             */
            foreach ($adminRole->users as $user) {
                $user->roles()->attach($editorRole);
            }

            if (app()->environment(['local', 'staging'])) {
                Slide::factory(8)->create();

                Faq::factory(30)->create();

                Page::factory(6)->create();

                Post::factory(35)->create();
            }
        });
    }
}
