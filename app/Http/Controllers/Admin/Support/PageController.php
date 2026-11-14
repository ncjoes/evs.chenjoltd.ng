<?php
declare(strict_types=1);

namespace App\Http\Controllers\Admin\Support;

use App\Http\Controllers\Controller;
use App\Models\CMS\Page;
use App\Traits\Controllers\SetImage;
use Illuminate\Http\Request;

class PageController extends Controller
{
    use SetImage;

    public function manage(Request $request)
    {
        $pages = Page::withTrashed()->paginate(25);

        return view('admin.page.manage', [
            'all_pages' => $pages,
        ]);
    }

    public function create(Request $request)
    {
        return view('admin.page.create', []);
    }

    public function update(Request $request, Page $page)
    {
        return view('admin.page.update', [
            'page' => $page,
        ]);
    }

    public function doCreate(Request $request): array
    {
        $input = $request->validate([
            'title'   => 'required|max:255',
            'summary' => 'nullable|min:40|max:400',
            'content' => 'required|max:16000',
        ]);

        $input['slug']           = Page::makeUniqueSlug($input['title']);
        $input['show_in_menu']   = $request->has('show_in_menu');
        $input['show_in_footer'] = $request->has('show_in_footer');
        /**
         * @var Page $page
         */
        $page = Page::create($input);

        return [
            'status'   => true,
            'message'  => 'Page Created.',
            'redirect' => $page->edit_url,
        ];
    }

    public function doUpdate(Request $request, Page $page): array
    {
        $input = $request->validate([
            'title'   => 'required|max:255',
            'summary' => 'nullable|min:40|max:400',
            'content' => 'required|max:16000',
        ]);

        $input['slug']           = $page->system_defined ? $page->slug : Page::makeUniqueSlug($input['title']);
        $input['is_published']   = $request->has('published');
        $input['show_in_menu']   = $request->has('show_in_menu');
        $input['show_in_footer'] = $request->has('show_in_footer');

        $page->update($input);

        return [
            'status'   => true,
            'message'  => 'Page Updated.',
            'redirect' => $page->edit_url,
        ];
    }

    /**
     * @param Request $request
     * @param Page $page
     * @return array
     * @throws \Exception
     */
    public function setImage(Request $request, Page $page): array
    {
        return $this->doSetImage($request, $page);
    }

    public function doManage(Request $request): array
    {
        $valid_actions = ['trash', 'recycle', 'delete'];
        $input = $request->validate([
            'action' => 'required|in:' . implode(',', $valid_actions),
            'ids'    => 'required|array|min:1',
            'ids.*'  => 'exists:cms_pages,id',
        ]);

        $input    = $request->input();
        $pages    = Page::whereIn('id', $input['ids']);
        $affected = 0;

        switch ($input['action']) {
            case 'trash':
                $affected = $pages->runSoftDelete();
                break;
            case 'recycle':
                $affected = $pages->restore();
                break;
            case 'delete':
                $affected = $pages->forceDelete();
                break;
        }

        return [
            'mode'     => 'info',
            'message'  => $affected . ' records affected.',
            'redirect' => redirect()->back()->getTargetUrl(),
        ];
    }
}
