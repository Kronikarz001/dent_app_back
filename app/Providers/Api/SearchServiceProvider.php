<?php

namespace App\Providers\Api;

use App\Repositories\SearchRepository;
use App\Repositories\SearchRepositoryInterface;
use App\Services\SearchService;
use App\Services\SearchServiceInterface;
use Illuminate\Support\ServiceProvider;

/**
 * Registers Search module bindings.
 */
class SearchServiceProvider extends ServiceProvider
{
    /**
     * @var array<class-string, class-string>
     */
    public array $bindings = [
        SearchRepositoryInterface::class => SearchRepository::class,
        SearchServiceInterface::class => SearchService::class,
    ];
}
