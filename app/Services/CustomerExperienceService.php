<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Http\Request;

class CustomerExperienceService
{
    public function notify(User $user, string $type, string $title, string $message, ?string $actionUrl = null): void
    {
        $user->customerNotifications()->create([
            'type' => $type,
            'title' => $title,
            'message' => $message,
            'action_url' => $actionUrl,
        ]);
    }

    public function activity(User $user, Request $request, string $type, string $description): void
    {
        $user->accountActivities()->create([
            'type' => $type,
            'description' => $description,
            'ip_address' => $request->ip(),
            'user_agent' => str($request->userAgent())->limit(500)->toString(),
        ]);
    }
}
