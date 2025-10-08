<?php

use Illuminate\Support\Facades\Broadcast;

Broadcast::channel('familyChat.{userId}', function ($user, $userId) {
    return (int) $user->id === (int) $userId;
});

Broadcast::channel('user.{userId}', function ($user, $userId) {
    return (int) $user->id === (int) $userId;
});

Broadcast::channel('online-status', function ($user) {
    return $user !== null;
});
