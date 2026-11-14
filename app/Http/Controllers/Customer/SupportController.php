<?php
declare(strict_types=1);

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Managers\NotificationManager;
use App\Models\CMS\Faq;
use App\Models\CMS\Page;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Lang;
use Illuminate\Support\Str;

class SupportController extends Controller
{
    public function showPage(Request $request, Page $page)
    {
        abort_unless($page->isPublished() or (is_object($user = $request->user()) and $user->isAdmin()), 404);

        return view('customer.support.page', [
            'page' => $page,
        ]);
    }

    public function showContactForm(Request $request)
    {
        return view('customer.support.contact-us', [
        ]);
    }

    public function showFaqs(Request $request)
    {
        $unprocessed_groups = Faq::query()->orderByDesc('cardinality')->orderBy('group')->get()->pluck('group', 'group')->all();
        $faqs               = [];
        $groups             = [];
        foreach ($unprocessed_groups as $group) {
            $key          = Str::slug($group);
            $groups[$key] = $group;
            $faqs[$key]   = Faq::where('group', $group)->orderByDesc('cardinality')->get();
        }

        return view('customer.support.faqs', [
            'groups' => $groups,
            'faqs'   => $faqs,
        ]);
    }

    public function processContactForm(Request $request): array
    {
        abort_unless($request->wantsJson(), 400, Lang::get('http-errors.400'));

        $input         = $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'required|email|max:180',
            'title'   => 'required|string|max:80',
            'message' => 'required|string|max:4096',
        ]);
        $input['time'] = date_time_for_humans(Carbon::now(TIMEZONE));

        $R = NotificationManager::sendContactFormMessage($input);
        if ($R['status']) {
            NotificationManager::sendMessageReceivedNotice($input);
        }

        return [
            'status'   => $R['status'],
            'message'  => ($R['status'] ? 'Message Sent Successfully' : 'An error occurred. Try again.'),
            'redirect' => ($R['status'] ? route('support.contact') : null),
            'debug'    => $R,
        ];
    }
}
