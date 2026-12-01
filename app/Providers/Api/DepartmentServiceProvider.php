<?php

namespace App\Providers\Api;

use App\Repositories\DepartmentRepository;
use App\Repositories\DepartmentRepositoryInterface;
use App\Services\DepartmentService;
use App\Services\DepartmentServiceInterface;
use Illuminate\Support\ServiceProvider;

/**
 * Registers Department module bindings.
 */
class DepartmentServiceProvider extends ServiceProvider
{
    /**
     * @var array<class-string, class-string>
     */
    public array $bindings = [
        DepartmentRepositoryInterface::class => DepartmentRepository::class,
        DepartmentServiceInterface::class => DepartmentService::class,
    ];
}
