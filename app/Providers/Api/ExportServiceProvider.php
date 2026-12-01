<?php

namespace App\Providers\Api;

use App\Services\ExportService;
use App\Services\ExportServiceInterface;
use Illuminate\Support\ServiceProvider;

/**
 * Registers Export module bindings.
 */
class ExportServiceProvider extends ServiceProvider
{
    /**
     * @var array<class-string, class-string>
     */
    public array $bindings = [
        ExportServiceInterface::class => ExportService::class,
    ];
}
