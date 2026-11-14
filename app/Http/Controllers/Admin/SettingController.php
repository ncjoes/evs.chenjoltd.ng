<?php
declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Core\Setting;
use App\Traits\Controllers\SetImage;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    use SetImage;

    public function view(Request $request)
    {
        $groups   = Setting::query()->orderBy('group')->get()->pluck('group', 'group')->all();
        $settings = [];
        foreach ($groups as $group) {
            $settings[$group] = Setting::where('group', $group)->orderBy('cardinality')->get();
        }

        return view('admin.setting', [
            'groups'   => $groups,
            'settings' => $settings,
        ]);
    }

    public function update(Request $request)
    {
        $input    = $request->input();
        $settings = [];
        foreach ($input as $key => $value) {
            $setting = Setting::where('key', $key)->first();
            if (is_object($setting)) {
                $settings[$key] = $setting;
                $this->validate($request, [$key => $setting->validation_rules]);
            }
        }

        foreach ($settings as $key => $setting) {
            $setting->update(['value' => $input[$key]]);
        }

        return [
            'status'  => true,
            'message' => 'Changes saved successfully.'
        ];
    }

    /**
     * @throws \Illuminate\Validation\ValidationException
     */
    public function setImage(Request $request, Setting $setting): array
    {
        $arr                      = $this->doSetImage($request, $setting);
        $arr['data']['attribute'] = $setting->key();

        return $arr;
    }
}
