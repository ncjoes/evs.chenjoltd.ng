<?php
declare(strict_types=1);

namespace App\Http\Controllers\Admin\Blog;

use App\Http\Controllers\Controller;
use App\Models\CMS\Post;
use App\Traits\Controllers\SetImage;
use Illuminate\Http\Request;

class PostController extends Controller
{
    use SetImage;

    public function manage(Request $request)
    {
        $posts = Post::withTrashed()->orderByDesc('published_at')->paginate(25);

        return view('admin.post.manage', [
            'all_posts' => $posts,
        ]);
    }

    public function create(Request $request)
    {
        return view('admin.post.create', []);
    }

    public function update(Request $request, Post $post)
    {
        return view('admin.post.update', [
            'post' => $post,
        ]);
    }

    public function doCreate(Request $request): array
    {
        $input = $request->validate([
            'category' => 'required|max:32',
            'title'    => 'required|max:255',
            'summary'  => 'required|min:40|max:400',
            'content'  => 'required|max:16000',
            'tags'     => 'nullable|string',
        ]);

        $input['slug'] = Post::makeUniqueSlug($input['title']);
        $input['tags'] = is_string($input['tags']) ? explode('\n', $input['tags']) : [];
        /**
         * @var Post $post
         */
        $post = Post::create($input);

        return [
            'status'   => true,
            'message'  => 'Blog Post Created.',
            'redirect' => $post->edit_url,
        ];
    }

    public function doUpdate(Request $request, Post $post): array
    {
        $input = $request->validate([
            'category'     => 'required|max:32',
            'title'        => 'required|max:255',
            'summary'      => 'required|min:40|max:400',
            'content'      => 'required|max:16000',
            'tags'         => 'nullable|string',
            'published_at' => 'required_with:is_published|date',
        ]);

        $input['tags']         = is_string($input['tags']) ? explode('\n', $input['tags']) : [];
        $input['slug']         = Post::makeUniqueSlug($input['title']);
        $input['is_published'] = $request->has('published');

        $post->update($input);

        return [
            'status'   => true,
            'message'  => 'Blog Post Updated.',
            'redirect' => $post->edit_url,
        ];
    }

    /**
     * @param Request $request
     * @param \App\Models\CMS\Post $post
     * @return array
     * @throws \Illuminate\Validation\ValidationException
     */
    public function setImage(Request $request, Post $post): array
    {
        return $this->doSetImage($request, $post);
    }

    public function doManage(Request $request): array
    {
        $valid_actions = ['trash', 'recycle', 'delete'];
        $input         = $request->validate([
            'action' => 'required|in:' . implode(',', $valid_actions),
            'ids'    => 'required|array|min:1',
            'ids.*'  => 'exists:cms_posts,id',
        ]);

        $posts    = Post::whereIn('id', $input['ids']);
        $affected = 0;

        switch ($input['action']) {
            case 'trash':
                $affected = $posts->runSoftDelete();
                break;
            case 'recycle':
                $affected = $posts->restore();
                break;
            case 'delete':
                $affected = $posts->forceDelete();
                break;
        }

        return [
            'mode'     => 'info',
            'message'  => $affected . ' records affected.',
            'redirect' => redirect()->back()->getTargetUrl(),
        ];
    }
}
