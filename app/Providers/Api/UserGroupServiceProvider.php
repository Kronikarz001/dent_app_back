<?php

namespace App\Providers\Api;

use App\Repositories\UserGroupRepository;
use App\Repositories\UserGroupRepositoryInterface;
use App\Services\UserGroupService;
use App\Services\UserGroupServiceInterface;
use Illuminate\Support\ServiceProvider;

/**
 * Registers UserGroup module bindings.
 */
class UserGroupServiceProvider extends ServiceProvider
{
    /**
     * @var array<class-string, class-string>
     */
    public array $bindings = [
        UserGroupRepositoryInterface::class => UserGroupRepository::class,
        UserGroupServiceInterface::class => UserGroupService::class,
    ];
}
