<?php

namespace App\Providers\Api;

use App\Repositories\DentalExaminationRepository;
use App\Repositories\DentalExaminationRepositoryInterface;
use App\Services\DentalExaminationService;
use App\Services\DentalExaminationServiceInterface;
use Illuminate\Support\ServiceProvider;

/**
 * Registers DentalExamination module bindings.
 */
class DentalExaminationServiceProvider extends ServiceProvider
{
    /**
     * @var array<class-string, class-string>
     */
    public array $bindings = [
        DentalExaminationRepositoryInterface::class => DentalExaminationRepository::class,
        DentalExaminationServiceInterface::class => DentalExaminationService::class,
    ];
}
