<?php

namespace App\Providers\Api;

use App\Repositories\PrescriptionRepository;
use App\Repositories\PrescriptionRepositoryInterface;
use App\Services\PrescriptionService;
use App\Services\PrescriptionServiceInterface;
use Illuminate\Support\ServiceProvider;

/**
 * Registers Prescription module bindings.
 */
class PrescriptionServiceProvider extends ServiceProvider
{
    /**
     * @var array<class-string, class-string>
     */
    public array $bindings = [
        PrescriptionRepositoryInterface::class => PrescriptionRepository::class,
        PrescriptionServiceInterface::class => PrescriptionService::class,
    ];
}
