<?php

namespace App\Providers\Api;

use App\Services\PermissionGrantService;
use App\Services\PermissionGrantServiceInterface;
use Illuminate\Support\ServiceProvider;

/**
 * Registers PermissionGrant module bindings.
 */
class PermissionGrantServiceProvider extends ServiceProvider
{
    /**
     * @var array<class-string, class-string>
     */
    public array $bindings = [
        PermissionGrantServiceInterface::class => PermissionGrantService::class,
    ];
}
