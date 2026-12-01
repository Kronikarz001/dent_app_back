<?php

namespace App\Providers\Api;

use App\Repositories\MessageGroupRepository;
use App\Repositories\MessageGroupRepositoryInterface;
use App\Services\MessageGroupService;
use App\Services\MessageGroupServiceInterface;
use Illuminate\Support\ServiceProvider;

/**
 * Registers MessageGroup module bindings.
 */
class MessageGroupServiceProvider extends ServiceProvider
{
    /**
     * @var array<class-string, class-string>
     */
    public array $bindings = [
        MessageGroupRepositoryInterface::class => MessageGroupRepository::class,
        MessageGroupServiceInterface::class => MessageGroupService::class,
    ];
}
