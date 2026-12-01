<?php

namespace App\Providers\Api;

use App\Services\NotificationService;
use App\Services\NotificationServiceInterface;
use Illuminate\Support\ServiceProvider;

/**
 * Registers Notification module bindings.
 */
class NotificationServiceProvider extends ServiceProvider
{
    /**
     * @var array<class-string, class-string>
     */
    public array $bindings = [
        NotificationServiceInterface::class => NotificationService::class,
    ];
}
