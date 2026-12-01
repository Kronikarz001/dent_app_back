<?php

namespace App\Providers\Api;

use App\Repositories\FileRepository;
use App\Repositories\FileRepositoryInterface;
use App\Services\FileService;
use App\Services\FileServiceInterface;
use Illuminate\Support\ServiceProvider;

/**
 * Registers File module bindings.
 */
class FileServiceProvider extends ServiceProvider
{
    /**
     * @var array<class-string, class-string>
     */
    public array $bindings = [
        FileRepositoryInterface::class => FileRepository::class,
        FileServiceInterface::class => FileService::class,
    ];
}
