<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class ApiAuthenticationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config(['jwt.secret' => str_repeat('a', 64)]);

        Route::middleware('api')->get('/api/test-api-exception', function () {
            throw new \RuntimeException('private exception detail');
        });
    }

    public function test_login_returns_jwt_and_logout_invalidates_it(): void
    {
        $user = User::factory()->create([
            'business_name' => 'Example Restaurant',
            'email' => 'owner@example.test',
            'password' => 'correct-password',
        ]);

        $login = $this->postJson('/api/login', [
            'email' => $user->email,
            'password' => 'correct-password',
        ]);

        $login->assertOk()
            ->assertJsonPath('data.token_type', 'Bearer')
            ->assertJsonPath('data.user.email', $user->email)
            ->assertJsonMissingPath('data.user.password');

        $token = $login->json('data.access_token');

        $this->withToken($token)->getJson('/api/me')
            ->assertOk()
            ->assertJsonPath('data.business_name', 'Example Restaurant');

        $this->withToken($token)->postJson('/api/logout')->assertOk();

        $this->withToken($token)->getJson('/api/me')->assertUnauthorized();
    }

    public function test_registration_creates_a_user_and_returns_a_jwt(): void
    {
        $response = $this->postJson('/api/register', [
            'business_name' => 'New Restaurant',
            'email' => 'new@example.test',
            'password' => 'StrongPassword123',
            'password_confirmation' => 'StrongPassword123',
        ]);

        $response->assertCreated()
            ->assertJsonPath('data.token_type', 'Bearer')
            ->assertJsonPath('data.user.business_name', 'New Restaurant')
            ->assertJsonPath('data.user.email', 'new@example.test')
            ->assertJsonMissingPath('data.user.password');

        $this->assertDatabaseHas('users', [
            'email' => 'new@example.test',
            'business_name' => 'New Restaurant',
        ]);

        $this->withToken($response->json('data.access_token'))
            ->getJson('/api/me')
            ->assertOk()
            ->assertJsonPath('data.email', 'new@example.test');
    }

    public function test_registration_rejects_duplicate_emails_and_weak_passwords(): void
    {
        User::factory()->create(['email' => 'existing@example.test']);

        $this->postJson('/api/register', [
            'business_name' => 'Another Restaurant',
            'email' => 'existing@example.test',
            'password' => 'weak',
            'password_confirmation' => 'weak',
        ])->assertUnprocessable()
            ->assertJsonValidationErrors(['email', 'password']);
    }

    public function test_invalid_credentials_are_rejected(): void
    {
        User::factory()->create([
            'email' => 'owner@example.test',
            'password' => 'correct-password',
        ]);

        $this->postJson('/api/login', [
            'email' => 'owner@example.test',
            'password' => 'incorrect-password',
        ])->assertUnauthorized();
    }

    public function test_login_is_rate_limited(): void
    {
        for ($attempt = 0; $attempt < 5; $attempt++) {
            $this->postJson('/api/login', [
                'email' => 'owner@example.test',
                'password' => 'incorrect-password',
            ])->assertUnauthorized();
        }

        $this->postJson('/api/login', [
            'email' => 'owner@example.test',
            'password' => 'incorrect-password',
        ])->assertTooManyRequests();
    }

    public function test_customer_endpoints_require_a_valid_jwt(): void
    {
        $this->getJson('/api/customers')->assertUnauthorized();
    }

    public function test_customer_api_uses_validated_input_and_resources(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user, 'api');

        $created = $this->postJson('/api/customers', [
            'name' => 'Taylor Customer',
            'phone' => '5551234567',
        ])->assertCreated()
            ->assertJsonPath('data.name', 'Taylor Customer')
            ->assertJsonMissingPath('data.deleted_at');

        $this->getJson('/api/customers')
            ->assertOk()
            ->assertJsonPath('data.0.phone', '5551234567');

        $customerId = $created->json('data.id');

        $this->putJson("/api/customers/{$customerId}", [
            'name' => 'Updated Customer',
        ])->assertOk()
            ->assertJsonPath('data.name', 'Updated Customer');

        $this->deleteJson("/api/customers/{$customerId}")->assertNoContent();
        $this->getJson("/api/customers/{$customerId}")->assertNotFound();
    }

    public function test_login_validation_errors_are_json(): void
    {
        $this->postJson('/api/login', [
            'email' => 'not-an-email',
            'password' => '',
        ])->assertUnprocessable()
            ->assertJsonValidationErrors(['email', 'password']);
    }

    public function test_unexpected_api_errors_do_not_expose_exception_details(): void
    {
        $this->getJson('/api/test-api-exception')
        ->assertStatus(500)
        ->assertExactJson(['code' => 500])
        ->assertDontSee('private exception detail')
        ->assertDontSee('"trace"');
    }
}
