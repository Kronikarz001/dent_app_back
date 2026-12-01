<?php

namespace App\Providers\Api;

use App\Repositories\PermissionGroupRepository;
use App\Repositories\PermissionGroupRepositoryInterface;
use App\Services\PermissionGroupService;
use App\Services\PermissionGroupServiceInterface;
use Illuminate\Support\ServiceProvider;

/**
 * Registers PermissionGroup module bindings.
 */
class PermissionGroupServiceProvider extends ServiceProvider
{
    /**
     * @var array<class-string, class-string>
     */
    public array $bindings = [
        PermissionGroupRepositoryInterface::class => PermissionGroupRepository::class,
        PermissionGroupServiceInterface::class => PermissionGroupService::class,
    ];
}
