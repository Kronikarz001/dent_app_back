<?php

namespace App\Providers\Api;

use App\Repositories\PatientRepository;
use App\Repositories\PatientRepositoryInterface;
use App\Services\PatientService;
use App\Services\PatientServiceInterface;
use Illuminate\Support\ServiceProvider;

/**
 * Registers Patient module bindings.
 */
class PatientServiceProvider extends ServiceProvider
{
    /**
     * @var array<class-string, class-string>
     */
    public array $bindings = [
        PatientRepositoryInterface::class => PatientRepository::class,
        PatientServiceInterface::class => PatientService::class,
    ];
}
