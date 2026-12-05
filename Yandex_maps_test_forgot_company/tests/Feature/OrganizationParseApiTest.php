<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class OrganizationParseApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_saving_link_parses_organization_through_queue(): void
    {
        Http::fake([
            'https://yandex.com/maps/org/*' => Http::response(
                file_get_contents(base_path('tests/Fixtures/yandex/reviews_page.html')),
            ),
        ]);

        $user = User::factory()->create();

        $this->actingAs($user)
            ->putJson(route('api.organization.update'), [
                'url' => 'https://yandex.ru/maps/org/cafe/1124715036',
            ])
            ->assertOk();

        $this->actingAs($user)
            ->getJson(route('api.organization.show'))
            ->assertOk()
            ->assertJsonPath('data.name', 'Тестовое Кафе')
            ->assertJsonPath('data.rating', '4.70')
            ->assertJsonPath('data.ratings_count', 1234)
            ->assertJsonPath('data.reviews_count', 567)
            ->assertJsonPath('data.parse_status', 'completed');

        $this->actingAs($user)
            ->getJson(route('api.organization.reviews'))
            ->assertOk()
            ->assertJsonPath('meta.total', 3)
            ->assertJsonPath('data.0.author', 'Иван П.');
    }
}
