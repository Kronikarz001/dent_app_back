<?php

namespace App\Providers\Api;

use App\Repositories\CompanyRepository;
use App\Repositories\CompanyRepositoryInterface;
use App\Services\CompanyService;
use App\Services\CompanyServiceInterface;
use Illuminate\Support\ServiceProvider;

/**
 * Registers Company module bindings.
 */
class CompanyServiceProvider extends ServiceProvider
{
    /**
     * @var array<class-string, class-string>
     */
    public array $bindings = [
        CompanyRepositoryInterface::class => CompanyRepository::class,
        CompanyServiceInterface::class => CompanyService::class,
    ];
}
