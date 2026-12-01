<?php

namespace App\Providers\Api;

use App\Repositories\RoleRepository;
use App\Repositories\RoleRepositoryInterface;
use App\Services\RoleService;
use App\Services\RoleServiceInterface;
use Illuminate\Support\ServiceProvider;

/**
 * Registers Role module bindings.
 */
class RoleServiceProvider extends ServiceProvider
{
    /**
     * @var array<class-string, class-string>
     */
    public array $bindings = [
        RoleRepositoryInterface::class => RoleRepository::class,
        RoleServiceInterface::class => RoleService::class,
    ];
}
