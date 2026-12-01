<?php

namespace App\Providers\Api;

use App\Services\P1Service;
use App\Services\P1ServiceInterface;
use Illuminate\Support\ServiceProvider;

/**
 * Registers P1 module bindings.
 */
class P1ServiceProvider extends ServiceProvider
{
    /**
     * @var array<class-string, class-string>
     */
    public array $bindings = [
        P1ServiceInterface::class => P1Service::class,
    ];
}
