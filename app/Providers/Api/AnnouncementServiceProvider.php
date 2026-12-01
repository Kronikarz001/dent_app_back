<?php

namespace App\Providers\Api;

use App\Repositories\AnnouncementRepository;
use App\Repositories\AnnouncementRepositoryInterface;
use App\Services\AnnouncementService;
use App\Services\AnnouncementServiceInterface;
use Illuminate\Support\ServiceProvider;

/**
 * Registers Announcement module bindings.
 */
class AnnouncementServiceProvider extends ServiceProvider
{
    /**
     * @var array<class-string, class-string>
     */
    public array $bindings = [
        AnnouncementRepositoryInterface::class => AnnouncementRepository::class,
        AnnouncementServiceInterface::class => AnnouncementService::class,
    ];
}
