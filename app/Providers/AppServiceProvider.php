<?php

namespace App\Providers;

use App\Models\User;
use App\Notifications\Channels\DatabaseChannel;
use App\Observers\UserObserver;
use Carbon\CarbonInterface;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Notifications\ChannelManager;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\ServiceProvider;
use PhpOffice\PhpSpreadsheet\Shared\File as SpreadsheetFile;

/**
 * Summary of AppServiceProvider
 */
class AppServiceProvider extends ServiceProvider
{
    /**
     * @return void
     */
    public function boot(): void
    {
        JsonResource::withoutWrapping();
        Date::serializeUsing(fn (CarbonInterface $date) => $date->format('Y-m-d\TH:i:s.u'));
        $this->loadJsonTranslationsFrom(__DIR__.'/../lang');
        ini_set('upload_tmp_dir', storage_path('temp'));
        SpreadsheetFile::setUseUploadTempDirectory(true);

        $this->callAfterResolving(ChannelManager::class, function (ChannelManager $manager) {
            $manager->extend('database', fn () => new DatabaseChannel);
        });

        User::observe(UserObserver::class);
    }
}
