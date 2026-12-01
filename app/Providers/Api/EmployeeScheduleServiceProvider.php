<?php

namespace App\Providers\Api;

use App\Repositories\EmployeeScheduleRepository;
use App\Repositories\EmployeeScheduleRepositoryInterface;
use App\Services\EmployeeScheduleService;
use App\Services\EmployeeScheduleServiceInterface;
use Illuminate\Support\ServiceProvider;

/**
 * Registers EmployeeSchedule module bindings.
 */
class EmployeeScheduleServiceProvider extends ServiceProvider
{
    /**
     * @var array<class-string, class-string>
     */
    public array $bindings = [
        EmployeeScheduleRepositoryInterface::class => EmployeeScheduleRepository::class,
        EmployeeScheduleServiceInterface::class => EmployeeScheduleService::class,
    ];
}
