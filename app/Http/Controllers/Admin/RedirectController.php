<?php
declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CMS\Redirect;
use Illuminate\Http\Request;

class RedirectController extends Controller
{
    public function __invoke(Redirect $redirect)
    {
        return redirect($redirect->destination);
    }

    public function create(Request $request)
    {
        return view('admin.redirect.create');
    }

    public function manage(Request $request)
    {
        $redirects = Redirect::all();

        return view('admin.redirect.manage', [
            'redirects' => $redirects,
        ]);
    }

    public function update(Request $request, Redirect $redirect)
    {
        return view('cms-admin.redirect.update', [
            'redirect' => $redirect
        ]);
    }

    /**
     * @throws \Illuminate\Validation\ValidationException
     */
    public function doCreate(Request $request): array
    {
        $input = $request->validate([
            'slug'        => 'required|max:180|unique:cms_redirects,slug',
            'destination' => 'required|max:255',
        ]);

        $input['real_slug']        = url($input['slug']);
        $input['real_destination'] = url($input['destination']);
        $this->validate($request->merge($input), [
            'real_slug'        => 'url',
            'real_destination' => 'url',
        ]);
        $redirect = Redirect::create($input);

        return [
            'status'   => true,
            'message'  => 'New URL Redirect Created.',
            'redirect' => route('admin.redirect.manage'),
        ];
    }

    /**
     * @throws \Illuminate\Validation\ValidationException
     */
    public function doUpdate(Request $request, Redirect $redirect): array
    {
        $input = $request->validate([
            'slug'        => 'required|max:180|unique:cms_redirects,slug,' . $redirect->id,
            'destination' => 'required|max:255',
        ]);

        $input['real_slug']        = url($input['slug']);
        $input['real_destination'] = url($input['destination']);

        $this->validate($request->merge($input), [
            'real_slug'        => 'url',
            'real_destination' => 'url',
        ]);
        $redirect->update($input);

        return [
            'status'   => true,
            'message'  => 'URL Redirect Updated.',
            'redirect' => route('admin.redirect.manage'),
        ];
    }

    public function doManage(Request $request): array
    {
        $valid_actions = ['trash', 'recycle', 'delete'];
        $input         = $request->validate([
            'action' => 'required|in:' . implode(',', $valid_actions),
            'ids'    => 'required|array|min:1',
            'ids.*'  => 'exists:cms_redirects,id',
        ]);

        $redirects = Redirect::whereIn('id', $input['ids']);
        $affected  = 0;

        switch ($input['action']) {
            case 'trash':
                $affected = $redirects->delete();
                break;
            case 'recycle':
                $affected = $redirects->restore();
                break;
            case 'delete':
                $affected = $redirects->forceDelete();
                break;
        }

        return [
            'mode'     => 'info',
            'message'  => $affected . ' records affected.',
            'redirect' => redirect()->back()->getTargetUrl(),
        ];
    }
}
