<?php
declare(strict_types=1);

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\CMS\Post;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    public function index(Request $request, $category = null)
    {
        if (!is_null($category)) {
            $posts = Post::query()->where(['is_published' => true, 'category' => $category])->orderByDesc('published_at')->simplePaginate(6);
        } else {
            $posts = Post::recent(null, 6);
        }
        $posts->appends(['category' => $category]);
        $categories = Post::query()->where(['is_published' => true])->pluck('category', 'category')->all();

        return view('customer.blog.post-index', [
            'posts'            => $posts,
            'current_category' => $category,
            'post_categories'  => $categories,
        ]);
    }

    public function view(Request $request, Post $post)
    {
        abort_unless($post->isPublished() or (is_object($user = $request->user()) and $user->isAdmin()), 404);

        return view('customer.blog.post-view', ['post' => $post]);
    }

}