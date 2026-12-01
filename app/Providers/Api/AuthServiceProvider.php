<?php

namespace App\Providers\Api;

use App\Services\AuthService;
use App\Services\AuthServiceInterface;
use Illuminate\Support\ServiceProvider;

/**
 * Registers Auth module bindings.
 */
class AuthServiceProvider extends ServiceProvider
{
    /**
     * @var array<class-string, class-string>
     */
    public array $bindings = [
        AuthServiceInterface::class => AuthService::class,
    ];
}
