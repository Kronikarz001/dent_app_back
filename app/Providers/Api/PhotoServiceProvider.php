<?php

namespace App\Providers\Api;

use App\Repositories\PhotoRepository;
use App\Repositories\PhotoRepositoryInterface;
use App\Services\PhotoService;
use App\Services\PhotoServiceInterface;
use Illuminate\Support\ServiceProvider;

/**
 * Registers Photo module bindings.
 */
class PhotoServiceProvider extends ServiceProvider
{
    /**
     * @var array<class-string, class-string>
     */
    public array $bindings = [
        PhotoRepositoryInterface::class => PhotoRepository::class,
        PhotoServiceInterface::class => PhotoService::class,
    ];
}
