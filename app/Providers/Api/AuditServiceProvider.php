<?php

namespace App\Providers\Api;

use App\Repositories\AuditRepository;
use App\Repositories\AuditRepositoryInterface;
use App\Services\AuditService;
use App\Services\AuditServiceInterface;
use Illuminate\Support\ServiceProvider;

/**
 * Registers Audit module bindings.
 */
class AuditServiceProvider extends ServiceProvider
{
    /**
     * @var array<class-string, class-string>
     */
    public array $bindings = [
        AuditRepositoryInterface::class => AuditRepository::class,
        AuditServiceInterface::class => AuditService::class,
    ];
}
