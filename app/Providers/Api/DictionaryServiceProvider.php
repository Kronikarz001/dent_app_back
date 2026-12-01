<?php

namespace App\Providers\Api;

use App\Services\DictionaryService;
use App\Services\DictionaryServiceInterface;
use Illuminate\Support\ServiceProvider;

/**
 * Registers Dictionary module bindings.
 */
class DictionaryServiceProvider extends ServiceProvider
{
    /**
     * @var array<class-string, class-string>
     */
    public array $bindings = [
        DictionaryServiceInterface::class => DictionaryService::class,
    ];
}
