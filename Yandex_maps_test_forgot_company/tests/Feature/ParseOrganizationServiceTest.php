<?php

namespace Tests\Feature;

use App\Models\Organization;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Src\Application\DTOs\Organization\ParseOrganizationData;
use Src\Application\Enums\ParseStatus;
use Src\Application\ValueObjects\YandexOrganizationUrl;
use Src\Integrations\YandexMaps\Contracts\YandexMapsParserInterface;
use Src\Integrations\YandexMaps\DTOs\ParsedOrganization;
use Src\Integrations\YandexMaps\DTOs\ParsedReview;
use Src\Services\Organization\ParseOrganizationService;
use Tests\TestCase;

class ParseOrganizationServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_upserts_reviews_and_writes_snapshot(): void
    {
        $user = User::factory()->create();
        $organization = Organization::factory()->create([
            'user_id' => $user->id,
            'source_url' => 'https://yandex.ru/maps/org/cafe/1124715036',
            'yandex_org_id' => '1124715036',
            'parse_status' => ParseStatus::Pending,
        ]);

        $this->app->instance(YandexMapsParserInterface::class, new class implements YandexMapsParserInterface
        {
            public function parse(YandexOrganizationUrl $url): ParsedOrganization
            {
                return new ParsedOrganization(
                    sourceUrl: $url->value,
                    yandexOrgId: '1124715036',
                    name: 'Кафе',
                    rating: '4.50',
                    ratingsCount: 10,
                    reviewsCount: 2,
                    reviews: [
                        new ParsedReview('rev-1', 'Анна', CarbonImmutable::parse('2026-01-01'), 'Хорошо', 5),
                        new ParsedReview('rev-2', 'Борис', CarbonImmutable::parse('2026-01-02'), 'Ок', 4),
                    ],
                );
            }
        });

        app(ParseOrganizationService::class)->handle(new ParseOrganizationData($organization->id));
        app(ParseOrganizationService::class)->handle(new ParseOrganizationData($organization->id));

        $this->assertDatabaseCount('reviews', 2);
        $this->assertDatabaseCount('organization_snapshots', 2);
        $this->assertDatabaseHas('organizations', [
            'id' => $organization->id,
            'name' => 'Кафе',
            'rating' => '4.50',
            'ratings_count' => 10,
            'reviews_count' => 2,
            'parse_status' => ParseStatus::Completed->value,
        ]);
    }
}
