<?php

namespace App\Providers\Api;

use App\Repositories\MedicineRepository;
use App\Repositories\MedicineRepositoryInterface;
use App\Services\MedicineService;
use App\Services\MedicineServiceInterface;
use Illuminate\Support\ServiceProvider;

/**
 * Registers Medicine module bindings.
 */
class MedicineServiceProvider extends ServiceProvider
{
    /**
     * @var array<class-string, class-string>
     */
    public array $bindings = [
        MedicineRepositoryInterface::class => MedicineRepository::class,
        MedicineServiceInterface::class => MedicineService::class,
    ];
}
