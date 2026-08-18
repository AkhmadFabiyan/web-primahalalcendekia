<?php

use App\Enums\UserStatus;
use App\Models\User;
use Illuminate\Support\Facades\Broadcast;

Broadcast::channel('navigation-badges', function (User $user): bool {
    return $user->status === UserStatus::ACTIVE;
});
