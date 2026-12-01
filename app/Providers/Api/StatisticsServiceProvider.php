<?php

namespace App\Providers\Api;

use App\Services\StatisticsService;
use App\Services\StatisticsServiceInterface;
use Illuminate\Support\ServiceProvider;

/**
 * Registers Statistics module bindings.
 */
class StatisticsServiceProvider extends ServiceProvider
{
    /**
     * @var array<class-string, class-string>
     */
    public array $bindings = [
        StatisticsServiceInterface::class => StatisticsService::class,
    ];
}
