<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\User;
use App\Support\Adminkit;
use Filament\Notifications\Notification;

class NotificationService
{
    public function sendWelcomeNotification(User $user): void
    {
        $this->sendToUser(
            user: $user,
            title: 'Welcome to '.Adminkit::name(),
            body: 'Your account has been created. Use the profile page to review your details.',
            level: 'success',
        );
    }

    public function sendToUser(User $user, string $title, string $body = '', string $level = 'info'): void
    {
        $notification = Notification::make()
            ->title($title)
            ->body($body);

        match ($level) {
            'success' => $notification->success(),
            'warning' => $notification->warning(),
            'danger' => $notification->danger(),
            default => $notification->info(),
        };

        // notifyNow() stores the notification immediately, independent of the queue worker.
        $user->notifyNow($notification->toDatabase());
    }
}
