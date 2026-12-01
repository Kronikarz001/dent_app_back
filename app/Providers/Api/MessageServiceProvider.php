<?php

namespace App\Providers\Api;

use App\Repositories\MessageRepository;
use App\Repositories\MessageRepositoryInterface;
use App\Services\MessageService;
use App\Services\MessageServiceInterface;
use Illuminate\Support\ServiceProvider;

/**
 * Registers Message module bindings.
 */
class MessageServiceProvider extends ServiceProvider
{
    /**
     * @var array<class-string, class-string>
     */
    public array $bindings = [
        MessageRepositoryInterface::class => MessageRepository::class,
        MessageServiceInterface::class => MessageService::class,
    ];
}
