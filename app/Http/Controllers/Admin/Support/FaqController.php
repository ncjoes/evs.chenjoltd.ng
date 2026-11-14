<?php
declare(strict_types=1);

namespace App\Http\Controllers\Admin\Support;

use App\Http\Controllers\Controller;
use App\Models\CMS\Faq;
use Illuminate\Http\Request;

class FaqController extends Controller
{
    public function create(Request $request)
    {
        return view('admin.faq.create');
    }

    public function manage(Request $request)
    {
        $faqs = Faq::withTrashed()->OrderBy('group')->orderByDesc('cardinality')->paginate(15);

        return view('admin.faq.manage', [
            'faqs' => $faqs,
        ]);
    }

    public function update(Request $request, Faq $faq)
    {
        return view('admin.faq.update', [
            'faq' => $faq,
        ]);
    }

    public function doCreate(Request $request): array
    {
        $input = $request->validate([
            'group'       => 'required|max:96',
            'question'    => 'required|max:400',
            'answer'      => 'required',
            'cardinality' => 'required|numeric',
        ]);

        $input['is_published'] = $request->has('is_published');

        $faq = Faq::create($input);

        return [
            'status'   => true,
            'message'  => 'FAQ added successfully.',
            'redirect' => route('admin.faq.manage'),
        ];
    }

    public function doUpdate(Request $request, Faq $faq): array
    {
        $input = $request->validate([
            'group'       => 'required|max:96',
            'question'    => 'required|max:400',
            'answer'      => 'required',
            'cardinality' => 'required|numeric',
        ]);

        $input['is_published'] = $request->has('is_published');

        $faq->update($input);

        return [
            'status'   => true,
            'message'  => 'FAQ Updated.',
            'redirect' => route('admin.faq.manage'),
        ];
    }

    public function doManage(Request $request): array
    {
        $valid_actions = ['delete', 'restore', 'delete_permanently'];
        $this->validate($request, [
            'action' => 'required|in:' . implode(',', $valid_actions),
            'ids'    => 'required|array|min:1',
            'ids.*'  => 'exists:cms_faqs,id',
        ]);

        $input    = $request->input();
        $faqs     = Faq::whereIn('id', $input['ids']);
        $affected = 0;

        switch ($input['action']) {
            case 'delete':
                $affected = $faqs->delete();
                break;
            case 'restore':
                $affected = $faqs->restore();
                break;
            case 'delete_permanently':
                $affected = $faqs->forceDelete();
                break;
        }

        return [
            'mode'     => 'info',
            'message'  => $affected . ' records affected.',
            'redirect' => redirect()->back()->getTargetUrl(),
        ];
    }
}
