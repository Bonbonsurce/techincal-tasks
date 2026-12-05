<?php

namespace Src\Providers;

use Illuminate\Support\ServiceProvider;
use Src\Infrastructure\Repositories\Contracts\OrganizationRepositoryInterface;
use Src\Infrastructure\Repositories\Contracts\OrganizationSnapshotRepositoryInterface;
use Src\Infrastructure\Repositories\Contracts\ReviewRepositoryInterface;
use Src\Infrastructure\Repositories\Contracts\UserRepositoryInterface;
use Src\Infrastructure\Repositories\Eloquent\OrganizationRepository;
use Src\Infrastructure\Repositories\Eloquent\OrganizationSnapshotRepository;
use Src\Infrastructure\Repositories\Eloquent\ReviewRepository;
use Src\Infrastructure\Repositories\Eloquent\UserRepository;
use Src\Integrations\YandexMaps\Contracts\YandexMapsHttpClientInterface;
use Src\Integrations\YandexMaps\Contracts\YandexMapsParserInterface;
use Src\Integrations\YandexMaps\Http\LaravelYandexMapsHttpClient;
use Src\Integrations\YandexMaps\YandexMapsParser;

class DomainServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(UserRepositoryInterface::class, UserRepository::class);
        $this->app->bind(OrganizationRepositoryInterface::class, OrganizationRepository::class);
        $this->app->bind(ReviewRepositoryInterface::class, ReviewRepository::class);
        $this->app->bind(OrganizationSnapshotRepositoryInterface::class, OrganizationSnapshotRepository::class);
        $this->app->bind(YandexMapsHttpClientInterface::class, LaravelYandexMapsHttpClient::class);
        $this->app->bind(YandexMapsParserInterface::class, YandexMapsParser::class);
    }
}
