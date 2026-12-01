<?php

namespace App\Providers\Api;

use App\Repositories\DentistRepository;
use App\Repositories\DentistRepositoryInterface;
use App\Services\DentistService;
use App\Services\DentistServiceInterface;
use Illuminate\Support\ServiceProvider;

/**
 * Registers Dentist module bindings.
 */
class DentistServiceProvider extends ServiceProvider
{
    /**
     * @var array<class-string, class-string>
     */
    public array $bindings = [
        DentistRepositoryInterface::class => DentistRepository::class,
        DentistServiceInterface::class => DentistService::class,
    ];
}
