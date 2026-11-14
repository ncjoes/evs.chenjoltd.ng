<?php
declare(strict_types=1);

namespace App\Managers;

use App\Models\Auth\User;
use App\Models\Core\Setting;
use App\Notifications\ContactFormMessage;
use App\Notifications\MessageReceived;
use App\Notifications\VerifyEmail;
use Exception;
use Illuminate\Support\Facades\Notification;

/**
 * Class NotificationManager
 * @package App\Managers
 */
abstract class NotificationManager
{
    /**
     * @param User $user
     * @return array
     */
    public static function sendEmailVerificationRequest(User $user): array
    {
        try {
            $user->notifyNow(new VerifyEmail());

            return [
                'status' => true, 'message' => 'Message Sent Successfully!',
            ];
        } catch (Exception $exception) {
            report($exception);

            return [
                'status' => false, 'message' => $exception->getMessage(),
            ];
        }
    }

    /**
     * @param $input
     * @return array
     */
    public static function sendMessageReceivedNotice($input): array
    {
        try {
            if (Setting::get(Setting::KEY_ENABLE_NOTIFICATIONS)) {
                Notification::route('mail', $input['email'])->notify(new MessageReceived($input));

                return [
                    'status' => true, 'message' => 'Message Sent Successfully!',
                ];
            }
            throw new Exception("Notifications are currently disabled by System Administrator.");
        } catch (Exception $exception) {
            report($exception);

            return [
                'status' => false, 'message' => $exception->getMessage(),
            ];
        }
    }

    /**
     * @param $input
     * @return array
     */
    public static function sendContactFormMessage($input): array
    {
        try {
            if (Setting::get(Setting::KEY_ENABLE_NOTIFICATIONS)) {
                $to_address = Setting::get(Setting::KEY_CONTACT_EMAIL);
                Notification::route('mail', $to_address)->notify(new ContactFormMessage($input));

                return [
                    'status' => true, 'message' => 'Message Sent Successfully!',
                ];
            }
            throw new Exception("Notifications are currently disabled by System Administrator.");
        } catch (Exception $exception) {
            report($exception);

            return [
                'status' => false, 'message' => $exception->getMessage(),
            ];
        }
    }
}
