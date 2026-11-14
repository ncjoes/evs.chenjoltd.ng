<?php
declare(strict_types=1);

namespace App\Http\Controllers\Admin\Account;

use App\Http\Controllers\Controller;
use App\Models\Auth\Role;
use App\Models\Auth\User;
use App\Models\Core\Cart;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class UserController extends Controller
{
    public function manage(Request $request)
    {
        $search          = $request->get('search');
        $per_page        = $request->get('per_page', 25);
        $gender          = $request->get('gender');
        $recently_active = $request->get('recently_active');

        $user_genders = User::genders();

        $results = User::query()->orderBy('firstname')->orderBy('lastname');
        $results = in_array($gender, array_keys($user_genders)) ? $results->where('gender', $gender) : $results;
        $results = !is_null($search) ? $results->where('email', 'LIKE', '%' . $search . '%')
                                               ->orWhere('mobile_number', 'LIKE', '%' . $search . '%')
                                               ->orWhere('uuid', 'LIKE', '%' . $search . '%')
                                               ->orWhere('firstname', 'LIKE', '%' . $search . '%')
                                               ->orWhere('lastname', 'LIKE', '%' . $search . '%') : $results;
        if (is_numeric($recently_active)) {
            $past_date         = Carbon::now()->subDays($recently_active);
            $matching_user_ids = Cart::query()->whereDate('created_at', '>=', $past_date)->pluck('user_id')->all();
            $results           = $results->whereIn('id', $matching_user_ids);
        }

        $net_count    = User::query()->count();
        $result_count = $results->count();
        $results      = $results->paginate($per_page);

        return view('admin.account.manage', [
            'users'        => $results,
            'net_count'    => $net_count,
            'result_count' => $result_count,
            'genders'      => $user_genders,
            'filter'       => [
                'search'          => $search,
                'per_page'        => $per_page,
                'gender'          => $gender,
                'recently_active' => $recently_active,
            ],
        ]);
    }

    public function create(Request $request)
    {
        return view('admin.account.create');
    }

    public function update(Request $request, User $user)
    {
        $roles = Role::all();

        return view('cms-admin.user.update', [
            'roles' => $roles,
            'user'  => $user,
        ]);
    }

    public function doCreate(Request $request): array
    {
        $email = $request->has('email') ? $request->input('email') : null;
        $arr   = ['email' => normalize_email($email)];
        $this->validate($request->merge($arr), [
            'email'      => 'required|email|unique:auth_users,email',
            'phone'      => 'required|unique:auth_users,phone',
            'first_name' => 'required|alpha',
            'last_name'  => 'required|alpha',
            'roles'      => 'required|array',
            'roles.*'    => 'exists:auth_roles,id'
        ]);

        $tm_pswd              = str_random('6');
        $input                = $request->input();
        $names                = $input['first_name'] . '-' . $input['last_name'];
        $input['status']      = User::S_PENDING;
        $input['password']    = bcrypt($tm_pswd);
        $input['email_token'] = $input['phone_token'] = [];

        /**
         * @var User $user
         */
        $user = User::create(array_except($input, ['roles']));
        $user->roles()->attach($input['roles']);

        //ToDo -- send welcome mail to new author with their default password

        return [
            'status'   => true,
            'message'  => $names . ' has been invited successfully.',
            'redirect' => route('admin.user.manage'),
        ];
    }

    public function doUpdate(Request $request, User $user): array
    {
        $email = $request->has('email') ? $request->input('email') : null;
        $arr   = ['email' => normalize_email($email)];
        $this->validate($request->merge($arr), [
            'email'      => 'required|email|unique:auth_users,email,' . $user->id,
            'phone'      => 'required|unique:auth_users,phone,' . $user->id,
            'first_name' => 'required|alpha',
            'last_name'  => 'required|alpha',
            //'biography'  => 'required|max:2000',
            'roles'      => 'required|array',
            'roles.*'    => 'exists:auth_roles,id'
        ]);

        $input = $request->input();

        $authorRole = Role::findByName(Role::EDITOR);
        if (!in_array($authorRole->id, $input['roles']) and $authorRole->users()->count() < 2) {
            return [
                'status'  => false,
                'message' => 'You can not remove the only remaining content editor.'
            ];
        }

        $names = $input['first_name'] . '-' . $input['last_name'];

        /**
         * @var User $user
         */
        $user->update(array_except($input, ['roles']));
        $user->roles()->sync($input['roles']);

        return [
            'status'   => true,
            'message'  => $names . ' has been updated successfully.',
            'redirect' => route('admin.user.manage'),
        ];
    }

    public function doManage(Request $request)
    {
        $valid_actions = ['resign', 'reinstate', 'trash', 'recycle', 'delete'];
        $this->validate($request, [
            'action' => 'required|in:' . implode(',', $valid_actions),
            'ids'    => 'required|array|min:1',
            'ids.*'  => 'exists:auth_users,id',
        ]);

        $input    = $request->input();
        $authors  = Author::whereIn('id', $input['ids']);
        $affected = 0;

        switch ($input['action']) {
            case 'resign':
                $affected = $authors->update(['status' => Author::S_DEACTIVATED]);
                break;
            case 'reinstate':
                $affected = $authors->update(['status' => Author::S_ACTIVE]);
                break;
            case 'trash':
                $affected = $authors->delete();
                break;
            case 'recycle':
                $affected = $authors->restore();
                break;
            case 'delete':
                $affected = $authors->forceDelete();
                break;
        }

        return [
            'mode'     => 'info',
            'message'  => $affected . ' records affected.',
            'redirect' => redirect()->back()->getTargetUrl(),
        ];
    }
}
