<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class OrganizationApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_organization(): void
    {
        $this->getJson(route('api.organization.show'))->assertUnauthorized();
    }

    public function test_authenticated_user_gets_empty_organization(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->getJson(route('api.organization.show'))
            ->assertOk()
            ->assertJsonPath('data', null);
    }

    public function test_user_can_save_yandex_maps_link(): void
    {
        Queue::fake();

        $user = User::factory()->create();

        $this->actingAs($user)
            ->putJson(route('api.organization.update'), [
                'url' => 'https://yandex.ru/maps/org/shokoladnitsa/1124715036',
            ])
            ->assertOk()
            ->assertJsonPath('data.parse_status', 'pending')
            ->assertJsonPath('data.yandex_org_id', '1124715036');

        $this->assertDatabaseHas('organizations', [
            'user_id' => $user->id,
            'yandex_org_id' => '1124715036',
        ]);
    }

    public function test_invalid_url_is_rejected(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->putJson(route('api.organization.update'), [
                'url' => 'https://example.com/not-yandex',
            ])
            ->assertStatus(422)
            ->assertJsonPath('code', 'InvalidYandexUrlException');
    }
}
