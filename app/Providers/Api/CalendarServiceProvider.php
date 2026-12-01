<?php

namespace App\Providers\Api;

use App\Repositories\CalendarRepository;
use App\Repositories\CalendarRepositoryInterface;
use App\Services\CalendarService;
use App\Services\CalendarServiceInterface;
use Illuminate\Support\ServiceProvider;

/**
 * Registers Calendar module bindings.
 */
class CalendarServiceProvider extends ServiceProvider
{
    /**
     * @var array<class-string, class-string>
     */
    public array $bindings = [
        CalendarRepositoryInterface::class => CalendarRepository::class,
        CalendarServiceInterface::class => CalendarService::class,
    ];
}
