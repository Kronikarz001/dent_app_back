<?php

namespace App\Providers\Api;

use App\Repositories\RoomRepository;
use App\Repositories\RoomRepositoryInterface;
use App\Services\RoomService;
use App\Services\RoomServiceInterface;
use Illuminate\Support\ServiceProvider;

/**
 * Registers Room module bindings.
 */
class RoomServiceProvider extends ServiceProvider
{
    /**
     * @var array<class-string, class-string>
     */
    public array $bindings = [
        RoomRepositoryInterface::class => RoomRepository::class,
        RoomServiceInterface::class => RoomService::class,
    ];
}
