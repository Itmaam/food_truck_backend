<?php

namespace App\Services;

use Kreait\Firebase\Factory;
use Kreait\Firebase\Messaging\CloudMessage;
use Kreait\Firebase\Messaging\Notification;
use App\Models\User;

class NotificationService
{
    protected $messaging;

    public function __construct()
    {
        $firebase = (new Factory)->withServiceAccount(config('services.firebase.credentials'));
        $this->messaging = $firebase->createMessaging();
    }

    public function sendNotificationToUser(User $user, string $title, string $body, array $data = [])
    {
        $tokens = $user->fcmTokens()->pluck('token')->toArray();

        if (empty($tokens)) {
            // Log or handle no tokens found
            return false;
        }

        $notification = Notification::create($title, $body);

        // You can send to multiple tokens at once if the user has multiple devices
        // For simplicity, let's send to one token here, or loop if needed.
        // Or use $this->messaging->sendMulticast($message, $tokens); for multiple tokens.

        $message = CloudMessage::new(); // Base message

        // If you want to send to a single device token
        // $message = CloudMessage::withTarget('token', $tokens[0])
        //     ->withNotification($notification)
        //     ->withData($data);
        // $this->messaging->send($message);

        // To send to multiple tokens (more efficient)
        if (count($tokens) > 0) {
            $message = CloudMessage::new()
                ->withNotification($notification)
                ->withData($data); // Custom data payload

            try {
                $report = $this->messaging->sendMulticast($message, $tokens);
                // Log success/failure: $report->successes()->count(), $report->failures()->count()
                // You might want to remove invalid tokens based on the report
                // foreach ($report->getItems() as $item) {
                //     if ($item->isFailure()) {
                //         // $item->target()->value() gives the token
                //         // $item->error()->getMessage()
                //     }
                // }
                return $report->successes()->count() > 0;
            } catch (\Kreait\Firebase\Exception\MessagingException $e) {
                // Log error
                report($e);
                return false;
            } catch (\Exception $e) {
                report($e);
                return false;
            }
        }
        return false;
    }
}
