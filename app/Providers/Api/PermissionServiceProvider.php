<?php

namespace App\Providers\Api;

use App\Repositories\PermissionRepository;
use App\Repositories\PermissionRepositoryInterface;
use App\Services\PermissionService;
use App\Services\PermissionServiceInterface;
use Illuminate\Support\ServiceProvider;

/**
 * Registers Permission module bindings.
 */
class PermissionServiceProvider extends ServiceProvider
{
    /**
     * @var array<class-string, class-string>
     */
    public array $bindings = [
        PermissionRepositoryInterface::class => PermissionRepository::class,
        PermissionServiceInterface::class => PermissionService::class,
    ];
}
