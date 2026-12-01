<?php

namespace App\Providers\Api;

use App\Repositories\MaterialRepository;
use App\Repositories\MaterialRepositoryInterface;
use App\Services\MaterialService;
use App\Services\MaterialServiceInterface;
use Illuminate\Support\ServiceProvider;

/**
 * Registers Material module bindings.
 */
class MaterialServiceProvider extends ServiceProvider
{
    /**
     * @var array<class-string, class-string>
     */
    public array $bindings = [
        MaterialRepositoryInterface::class => MaterialRepository::class,
        MaterialServiceInterface::class => MaterialService::class,
    ];
}
