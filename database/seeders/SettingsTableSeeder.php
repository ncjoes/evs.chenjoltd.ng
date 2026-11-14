<?php
declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Core\Setting;
use App\Models\ETC\Currency;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Class SettingsTableSeeder
 */
class SettingsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::beginTransaction();

        $existing = app()->isLocal() ? [] : Setting::pluck('value', 'key')->all();
        Setting::query()->delete();

        $app_url = config('app.url');
        $app_domain = config('app.domain');

        /**
         * @group Company Info.
         */
        Setting::create([
            'group' => '1_organization_info',
            'key' => Setting::KEY_ORG_NAME,
            'value' => env('ORG_NAME'),
            'default' => env('ORG_NAME'),
            'form_type' => 'text', //input, textarea, checkbox (1||0), select
            'form_label' => 'Org. Name',
            'form_placeholder' => env('APP_NAME'),
            'form_options' => [],
            'required' => true,
            'validation_rules' => 'required|max:64',
            'cardinality' => 1,
        ]);

        Setting::create([
            'group' => '1_organization_info',
            'key' => Setting::KEY_ORG_TAGLINE,
            'value' => env('ORG_DESCRIPTION'),
            'default' => env('ORG_DESCRIPTION'),
            'form_type' => 'text', //input, textarea, checkbox (1||0), select
            'form_label' => 'Org. Tagline',
            'form_placeholder' => '...',
            'form_options' => [],
            'required' => true,
            'validation_rules' => 'required|max:255',
            'cardinality' => 2,
        ]);

        Setting::create([
            'group' => '1_organization_info',
            'key' => Setting::KEY_ORG_DESCRIPTION,
            'value' => env('ORG_DESCRIPTION'),
            'default' => env('ORG_DESCRIPTION'),
            'form_type' => 'textarea', //input, textarea, checkbox (1||0), select
            'form_label' => 'Org. Description',
            'form_placeholder' => '...',
            'form_options' => [],
            'required' => true,
            'validation_rules' => 'required|max:2048',
            'cardinality' => 3,
        ]);


        /**
         * @group Website Logos.
         */
        Setting::create([
            'group' => '0_Website_Logos',
            'key' => $attr = Setting::KEY_SITE_LOGO_1,
            'value' => null,
            'default' => null,
            'form_type' => 'image',
            'form_options' => [
                'width' => $w = 324,
                'height' => $h = 128,
            ],
            'form_label' => $attr . ' (' . $w . 'x' . $h . ' px)',
            'form_placeholder' => '',
            'required' => true,
            'validation_rules' => '',
            'cardinality' => 1,
        ]);

        Setting::create([
            'group' => '0_Website_Logos',
            'key' => $attr = Setting::KEY_SITE_LOGO_2,
            'value' => null,
            'default' => null,
            'form_type' => 'image',
            'form_options' => [
                'width' => $w = 324,
                'height' => $h = 324,
            ],
            'form_label' => $attr . ' (' . $w . 'x' . $h . ' px)',
            'form_placeholder' => '',
            'required' => true,
            'validation_rules' => '',
            'cardinality' => 2,
        ]);

        /**
         * @group Company's Contact Info.
         */
        Setting::create([
            'group' => '2_contact_info',
            'key' => Setting::KEY_CONTACT_ADDRESS,
            'value' => 'Lagos, Nigeria',
            'default' => 'Lagos, Nigeria',
            'form_type' => 'text',
            //input, textarea, checkbox (1||0), select
            'form_label' => 'Contact Address',
            'form_placeholder' => 'Lagos, Nigeria',
            'form_options' => [],
            'required' => true,
            'validation_rules' => 'required|max:255',
            'cardinality' => 1,
        ]);

        Setting::create([
            'group' => '2_contact_info',
            'key' => Setting::KEY_CONTACT_EMAIL,
            'value' => 'support@' . $app_domain,
            'default' => 'support@' . $app_domain,
            'form_type' => 'text', //input, textarea, checkbox (1||0), select
            'form_label' => 'Contact Email',
            'form_placeholder' => 'support@' . $app_domain,
            'form_options' => [],
            'required' => true,
            'validation_rules' => 'required|max:255|email',
            'cardinality' => 2,
        ]);

        Setting::create([
            'group' => '2_contact_info',
            'key' => Setting::KEY_CONTACT_PHONE,
            'value' => '+234##########',
            'default' => '+234##########',
            'form_type' => 'tel',
            'form_label' => 'Contact Phone',
            'form_placeholder' => '+234##########',
            'form_options' => [],
            'required' => true,
            'validation_rules' => 'required|string',
            'cardinality' => 3,
        ]);

        Setting::create([
            'group' => '2_contact_info',
            'key' => Setting::KEY_FINANCE_EMAIL,
            'value' => 'accounts@' . $app_domain,
            'default' => 'accounts@' . $app_domain,
            'form_type' => 'text', //input, textarea, checkbox (1||0), select
            'form_label' => 'Finance Email',
            'form_placeholder' => 'accounts@' . $app_domain,
            'form_options' => [],
            'description' => 'Email address for receiving notifications on financial activities.',
            'required' => true,
            'validation_rules' => 'required|max:255|email',
            'cardinality' => 4,
        ]);

        Setting::create([
            'group' => '2_contact_info',
            'key' => Setting::KEY_GOOGLE_MAPS_LINK,
            'value' => '',
            'default' => '',
            'form_type' => 'text', //input, textarea, checkbox (1||0), select
            'form_label' => 'Google Maps Embed Link',
            'form_placeholder' => 'nil',
            'form_options' => [],
            'required' => false,
            'validation_rules' => 'nullable|max:1024',
            'cardinality' => 5,
        ]);


        /**
         * Social Media Links
         */
        Setting::create([
            'group' => '3_social_media',
            'key' => Setting::KEY_HANDLE_WHATSAPP,
            'value' => '',
            'default' => '',
            'form_type' => 'text',
            'form_label' => 'WhatsApp Business Number',
            'form_placeholder' => '234##########',
            'form_options' => [],
            'required' => false,
            'validation_rules' => 'nullable|string',
            'cardinality' => 1,
        ]);

        Setting::create([
            'group' => '3_social_media',
            'key' => Setting::KEY_HANDLE_FACEBOOK,
            'value' => '',
            'default' => '',
            'form_type' => 'text',
            'form_label' => 'Facebook Page URL',
            'form_placeholder' => 'https://facebook.com/' . $app_domain,
            'form_options' => [],
            'required' => false,
            'validation_rules' => 'nullable|string',
            'cardinality' => 2,
        ]);

        Setting::create([
            'group' => '3_social_media',
            'key' => Setting::KEY_HANDLE_TWITTER,
            'value' => '',
            'default' => '',
            'form_type' => 'text',
            'form_label' => 'Twitter Account URL',
            'form_placeholder' => 'https://twitter.com/' . $app_domain,
            'form_options' => [],
            'required' => false,
            'validation_rules' => 'nullable|string',
            'cardinality' => 3,
        ]);

        Setting::create([
            'group' => '3_social_media',
            'key' => Setting::KEY_HANDLE_INSTAGRAM,
            'value' => '',
            'default' => '',
            'form_type' => 'text',
            'form_label' => 'Instagram Page URL',
            'form_placeholder' => 'https://instagram.com/' . $app_domain,
            'form_options' => [],
            'required' => false,
            'validation_rules' => 'nullable|string',
            'cardinality' => 4,
        ]);

        Setting::create([
            'group' => '3_social_media',
            'key' => Setting::KEY_HANDLE_LINKEDIN,
            'value' => '',
            'default' => '',
            'form_type' => 'text',
            'form_label' => 'LinkedIn Page URL',
            'form_placeholder' => 'https://linkedin.com/company/' . $app_domain,
            'form_options' => [],
            'required' => false,
            'validation_rules' => 'nullable|string',
            'cardinality' => 5,
        ]);

        Setting::create([
            'group' => '3_social_media',
            'key' => Setting::KEY_HANDLE_YOUTUBE,
            'value' => '',
            'default' => '',
            'form_type' => 'text',
            'form_label' => 'Youtube Channel URL',
            'form_placeholder' => 'https://youtube.com/' . $app_domain,
            'form_options' => [],
            'required' => false,
            'validation_rules' => 'nullable|string',
            'cardinality' => 6,
        ]);

        Setting::create([
            'group' => '3_social_media',
            'key' => Setting::KEY_HANDLE_TELEGRAM,
            'value' => '',
            'default' => '',
            'form_type' => 'text',
            'form_label' => 'Telegram Account URL',
            'form_placeholder' => 'https://t.me/' . $app_domain,
            'form_options' => [],
            'required' => false,
            'validation_rules' => 'nullable|string',
            'cardinality' => 7,
        ]);


        /**
         * @group App_Config
         */
        Setting::create([
            'group' => '4_application_config',
            'key' => Setting::KEY_DEFAULT_CURRENCY,
            'value' => Currency::DEFAULT,
            'default' => Currency::DEFAULT,
            'form_type' => 'select',
            //input, textarea, select
            'form_label' => 'Default Currency',
            'form_placeholder' => '',
            'form_options' => Currency::pluck('name', 'alpha_code')->all(),
            'required' => true,
            'validation_rules' => 'required|exists:etc_currencies,alpha_code',
            'cardinality' => 1,
        ]);

        Setting::create([
            'group' => '4_application_config',
            'key' => Setting::KEY_GOOGLE_ANALYTIC_ID,
            'value' => '',
            'default' => '',
            'form_type' => 'text',
            //input, textarea, select
            'form_label' => 'Google Analytics APP-ID',
            'form_placeholder' => 'UA-...',
            'form_options' => [],
            'required' => false,
            'validation_rules' => 'nullable|max:255',
            'cardinality' => 1,
        ]);

        Setting::create([
            'group' => '4_application_config',
            'key' => Setting::KEY_LIVECHAT_SERVICE,
            'value' => '',
            'default' => '',
            'form_type' => 'select',
            'form_label' => 'Livechat Service',
            'form_placeholder' => '',
            'form_options' => $services = [
                '' => 'None (disable livechat)',
                'jivochat' => 'jivochat.com (web and mobile app support)',
                'tawk-to' => 'Tawk.to (web and mobile app support)',
            ],
            'required' => false,
            'validation_rules' => 'nullable|in:' . implode(',', array_keys($services)),
            'cardinality' => 9,
        ]);

        Setting::create([
            'group' => '4_application_config',
            'key' => Setting::KEY_LIVECHAT_API_KEY,
            'value' => '',
            'default' => '',
            'form_type' => 'text',
            //input, textarea, select
            'form_label' => 'Livechat Widget ID',
            'form_placeholder' => '',
            'form_options' => [],
            'required' => false,
            'validation_rules' => 'nullable|max:255',
            'cardinality' => 10,
        ]);


        /**
         * @group Payment_Processors
         */
        Setting::create([
            'group' => '5_payment_processors',
            'key' => Setting::KEY_ENABLE_PAYSTACK,
            'value' => false,
            'default' => 1,
            'form_type' => 'boolean',
            'form_label' => 'Enable Paystack',
            'form_placeholder' => '',
            'form_options' => [
                false => 'No',
                true => 'Yes',
            ],
            'required' => true,
            'validation_rules' => 'required|in:0,1',
            'cardinality' => 1,
        ]);

        Setting::create([
            'group' => '5_payment_processors',
            'key' => Setting::KEY_PAYSTACK_SECRET,
            'value' => '',
            'default' => '',
            'form_type' => 'text',
            'form_label' => 'Paystack API Secret Key',
            'form_placeholder' => '',
            'form_options' => [],
            'required' => false,
            'validation_rules' => 'nullable|max:255',
            'cardinality' => 2,
        ]);

        Setting::create([
            'group' => '5_payment_processors',
            'key' => Setting::KEY_PAYSTACK_PUBLIC,
            'value' => '',
            'default' => '',
            'form_type' => 'text',
            'form_label' => 'Paystack API Public Key',
            'form_placeholder' => '',
            'form_options' => [],
            'required' => false,
            'validation_rules' => 'nullable|max:255',
            'cardinality' => 3,
        ]);


        /**
         * @group System_Config
         */
        Setting::create([
            'group' => '6_system_preferences',
            'key' => Setting::KEY_ENABLE_BROADCASTING,
            'value' => (int)!app()->isLocal(),
            'default' => 1,
            'form_type' => 'boolean',
            'form_label' => 'Enable Broadcasting',
            'form_placeholder' => '',
            'form_options' => [
                false => 'No',
                true => 'Yes',
            ],
            'required' => true,
            'validation_rules' => 'required|in:0,1',
            'cardinality' => 1,
        ]);

        Setting::create([
            'group' => '6_system_preferences',
            'key' => Setting::KEY_ENABLE_NOTIFICATIONS,
            'value' => (int)!app()->isLocal(),
            'default' => 1,
            'form_type' => 'boolean',
            'form_label' => 'Enable Notifications',
            'form_placeholder' => '',
            'form_options' => [
                false => 'No',
                true => 'Yes',
            ],
            'required' => true,
            'validation_rules' => 'required|in:0,1',
            'cardinality' => 2,
        ]);

        Setting::create([
            'group' => '6_system_preferences',
            'key' => Setting::KEY_ENABLE_TRANSLATION,
            'value' => (int)!app()->isLocal(),
            'default' => 1,
            'form_type' => 'boolean',
            'form_label' => 'Enable Translation',
            'form_placeholder' => '',
            'form_options' => [
                false => 'No',
                true => 'Yes',
            ],
            'required' => true,
            'validation_rules' => 'required|in:0,1',
            'cardinality' => 3,
        ]);


        foreach ($existing as $key => $value) {
            Setting::set($key, $value);
        }

        DB::commit();
    }
}
