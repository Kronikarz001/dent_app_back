<?php

namespace App\Providers\Api;

use App\Repositories\JobPositionRepository;
use App\Repositories\JobPositionRepositoryInterface;
use App\Services\JobPositionService;
use App\Services\JobPositionServiceInterface;
use Illuminate\Support\ServiceProvider;

/**
 * Registers JobPosition module bindings.
 */
class JobPositionServiceProvider extends ServiceProvider
{
    /**
     * @var array<class-string, class-string>
     */
    public array $bindings = [
        JobPositionRepositoryInterface::class => JobPositionRepository::class,
        JobPositionServiceInterface::class => JobPositionService::class,
    ];
}
