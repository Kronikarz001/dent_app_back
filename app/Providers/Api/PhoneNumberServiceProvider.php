<?php

namespace App\Providers\Api;

use App\Repositories\PhoneNumberRepository;
use App\Repositories\PhoneNumberRepositoryInterface;
use App\Services\PhoneNumberService;
use App\Services\PhoneNumberServiceInterface;
use Illuminate\Support\ServiceProvider;

/**
 * Registers PhoneNumber module bindings.
 */
class PhoneNumberServiceProvider extends ServiceProvider
{
    /**
     * @var array<class-string, class-string>
     */
    public array $bindings = [
        PhoneNumberRepositoryInterface::class => PhoneNumberRepository::class,
        PhoneNumberServiceInterface::class => PhoneNumberService::class,
    ];
}
