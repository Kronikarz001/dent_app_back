<?php

namespace App\Providers\Api;

use App\Repositories\ScheduleRuleRepository;
use App\Repositories\ScheduleRuleRepositoryInterface;
use App\Services\ScheduleRuleService;
use App\Services\ScheduleRuleServiceInterface;
use Illuminate\Support\ServiceProvider;

/**
 * Registers ScheduleRule module bindings.
 */
class ScheduleRuleServiceProvider extends ServiceProvider
{
    /**
     * @var array<class-string, class-string>
     */
    public array $bindings = [
        ScheduleRuleRepositoryInterface::class => ScheduleRuleRepository::class,
        ScheduleRuleServiceInterface::class => ScheduleRuleService::class,
    ];
}
