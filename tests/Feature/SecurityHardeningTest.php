<?php

namespace Tests\Feature;

use App\Http\Middleware\ConfigurePortalSessionCookie;
use App\Models\User;
use App\Models\SiteSetting;
use App\Services\RecaptchaService;
use App\Support\Totp;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use App\Services\Payments\PaymentGatewayManager;
use RuntimeException;
use Tests\TestCase;

class SecurityHardeningTest extends TestCase
{
    use RefreshDatabase;

    protected $seed = true;

    public function test_totp_matches_known_vector(): void
    {
        $this->assertTrue(Totp::verify('GEZDGNBVGY3TQOJQGEZDGNBVGY3TQOJQ', '287082', 59));
        $this->assertFalse(Totp::verify('GEZDGNBVGY3TQOJQGEZDGNBVGY3TQOJQ', '000000', 59));
    }

    public function test_production_admin_access_requires_mfa_setup(): void
    {
        config()->set('security.admin_mfa_required', true);
        $admin = User::factory()->create(['is_admin' => true]);

        $this->actingAs($admin)->get(route('admin.dashboard'))->assertRedirect(route('admin.mfa.setup'));
        $this->actingAs($admin)->get(route('admin.mfa.setup'))
            ->assertOk()
            ->assertSee('Protect the admin desk.')
            ->assertSee('Show setup details')
            ->assertSee('admin-mfa-manual-setup')
            ->assertSee('Provisioning URI');
    }

    public function test_enabled_admin_must_complete_challenge_and_recovery_code_is_one_time(): void
    {
        $secret = 'GEZDGNBVGY3TQOJQGEZDGNBVGY3TQOJQ';
        $admin = User::factory()->create([
            'is_admin' => true,
            'admin_mfa_enabled' => true,
            'admin_mfa_secret' => $secret,
            'admin_mfa_recovery_codes' => [Hash::make('ABCD-1234')],
        ]);

        $this->actingAs($admin)->get(route('admin.dashboard'))->assertRedirect(route('admin.mfa.challenge'));
        $this->post(route('admin.mfa.challenge.verify'), ['code' => 'ABCD-1234'])->assertRedirect(route('admin.dashboard'));
        $this->assertSame(0, count((array) $admin->fresh()->admin_mfa_recovery_codes));
        $this->post(route('admin.mfa.challenge.verify'), ['code' => 'ABCD-1234'])->assertSessionHasErrors('code');
    }

    public function test_login_failure_message_does_not_disclose_account_existence(): void
    {
        $customer = User::factory()->create(['email' => 'known@example.com', 'is_admin' => false]);

        $known = $this->from(route('login'))->post(route('login.store'), ['email' => $customer->email, 'password' => 'wrong-password']);
        $unknown = $this->from(route('login'))->post(route('login.store'), ['email' => 'unknown@example.com', 'password' => 'wrong-password']);

        $known->assertRedirect(route('login'))->assertSessionHasErrors(['email' => 'The email or password is incorrect.']);
        $unknown->assertRedirect(route('login'))->assertSessionHasErrors(['email' => 'The email or password is incorrect.']);
    }

    public function test_admin_redirect_validation_rejects_external_protocol_relative_targets(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $this->actingAs($admin)->post(route('admin.redirects.store'), [
            'source_path' => '/safe-path',
            'destination_path' => '//evil.example/login',
            'status_code' => 302,
        ])->assertStatus(422);
        $this->actingAs($admin)->post(route('admin.redirects.store'), [
            'source_path' => '/safe-script',
            'destination_path' => 'javascript:alert(1)',
            'status_code' => 302,
        ])->assertStatus(422);
    }

    public function test_mfa_verification_is_rate_limited_and_disable_requires_reauthentication(): void
    {
        $admin = User::factory()->create([
            'is_admin' => true,
            'admin_mfa_enabled' => true,
            'admin_mfa_secret' => 'GEZDGNBVGY3TQOJQGEZDGNBVGY3TQOJQ',
        ]);

        for ($attempt = 0; $attempt < 5; $attempt++) {
            $this->actingAs($admin)->post(route('admin.mfa.challenge.verify'), ['code' => '000000'])->assertSessionHasErrors('code');
        }
        $this->actingAs($admin)->post(route('admin.mfa.challenge.verify'), ['code' => '000000'])->assertStatus(429);

        $secondAdmin = User::factory()->create([
            'is_admin' => true,
            'admin_mfa_enabled' => true,
            'admin_mfa_secret' => 'GEZDGNBVGY3TQOJQGEZDGNBVGY3TQOJQ',
        ]);
        $this->withSession(['admin_mfa_verified_user_id' => $secondAdmin->id])
            ->actingAs($secondAdmin)
            ->post(route('admin.profile.mfa.disable'), ['current_password' => 'wrong-password', 'code' => '000000'])
            ->assertSessionHasErrors('current_password');
        $this->assertTrue((bool) $secondAdmin->fresh()->admin_mfa_enabled);
    }

    public function test_security_headers_are_present_and_private_disk_is_not_served_by_framework_route(): void
    {
        $response = $this->get(route('health'));
        $response->assertOk()
            ->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin')
            ->assertHeader('Content-Security-Policy');

        $csp = (string) $response->headers->get('Content-Security-Policy');
        $this->assertStringContainsString("frame-src 'self' https://*.flutterwave.com https://*.tawk.to https://www.google.com/recaptcha/ https://www.gstatic.com/recaptcha/", $csp);
        $this->assertStringContainsString('connect-src', $csp);
        $this->assertStringContainsString('https://www.google.com/recaptcha/', $csp);
        $this->assertStringContainsString('https://www.recaptcha.net/recaptcha/', $csp);

        $this->get('/storage/commerce/private.pdf')->assertNotFound();
    }

    public function test_authenticated_surfaces_are_not_cached(): void
    {
        $customer = User::factory()->create(['email_verified_at' => now()]);

        $this->actingAs($customer)->get(route('account.dashboard'))
            ->assertOk()
            ->assertHeader('Pragma', 'no-cache')
            ->tap(function ($response): void {
                $this->assertStringContainsString('no-store', (string) $response->headers->get('Cache-Control'));
            });
    }

    public function test_portal_sessions_use_host_specific_cookies_and_auth_pages_are_not_cached(): void
    {
        config(['portals.enabled' => true]);

        $client = $this->get('https://client.mwanafunziinvestor.com/login');
        $admin = $this->get('https://admin.mwanafunziinvestor.com/login');
        $public = $this->get('https://mwanafunziinvestor.com/login');

        $this->assertTrue($client->isOk());
        $this->assertTrue($admin->isOk());
        $this->assertTrue($public->isRedirect());
        $this->assertStringContainsString('no-store', (string) $client->headers->get('Cache-Control'));
        $this->assertStringContainsString('no-store', (string) $admin->headers->get('Cache-Control'));

        $middleware = new ConfigurePortalSessionCookie;
        $next = fn () => response('', 204);
        $middleware->handle(Request::create('https://client.mwanafunziinvestor.com/login'), $next);
        $this->assertSame(config('session.portal_cookie_base').'-client', config('session.cookie'));
        $middleware->handle(Request::create('https://admin.mwanafunziinvestor.com/login'), $next);
        $this->assertSame(config('session.portal_cookie_base').'-admin', config('session.cookie'));
    }

    public function test_sandbox_gateway_is_disabled_when_configuration_marks_it_unsafe(): void
    {
        config()->set('commerce.sandbox_enabled', false);

        $this->expectException(RuntimeException::class);
        app(PaymentGatewayManager::class)->gateway('sandbox');
    }

    public function test_newsletter_rate_limit_never_redirects_to_an_external_referer(): void
    {
        for ($attempt = 0; $attempt < 5; $attempt++) {
            $this->withHeaders(['Referer' => 'https://evil.example/phishing'])
                ->post(route('newsletter.subscribe'), ['email' => 'rate-'.$attempt.'@example.test']);
        }

        $response = $this->withHeaders(['Referer' => 'https://evil.example/phishing'])
            ->post(route('newsletter.subscribe'), ['email' => 'rate-final@example.test'])
            ->assertRedirect();

        $this->assertStringNotContainsString('evil.example', (string) $response->headers->get('Location'));
    }

    public function test_health_checks_separate_liveness_and_database_readiness(): void
    {
        $this->get(route('health.live'))
            ->assertOk()
            ->assertJson(['status' => 'ok', 'check' => 'liveness'])
            ->assertHeader('X-Request-Id');

        $this->withHeaders(['X-Request-Id' => 'health-check-123'])
            ->get(route('health.ready'))
            ->assertOk()
            ->assertJsonPath('dependencies.database', 'ok')
            ->assertHeader('X-Request-Id', 'health-check-123');
    }

    public function test_invalid_request_ids_are_not_reflected_to_responses(): void
    {
        $response = $this->withHeaders(['X-Request-Id' => "bad id\nwith-control-character"])
            ->get(route('health.live'))
            ->assertOk()
            ->assertHeader('X-Request-Id');

        $this->assertNotSame("bad id\nwith-control-character", $response->headers->get('X-Request-Id'));
    }

    public function test_recaptcha_is_disabled_in_testing_and_does_not_call_google(): void
    {
        config()->set('recaptcha.enabled', true);
        Http::fake();

        $service = app(RecaptchaService::class);

        $this->assertFalse($service->isEnabled('login'));
        $this->assertTrue($service->verify(null, 'login', request()));
        Http::assertNothingSent();
    }

    public function test_enabled_recaptcha_verifies_action_score_and_hostname_server_side(): void
    {
        config()->set([
            'recaptcha.enforce_in_testing' => true,
            'recaptcha.enabled' => true,
            'recaptcha.site_key' => 'site-key',
            'recaptcha.secret_key' => 'secret-key',
            'recaptcha.min_score' => 0.7,
            'recaptcha.hostname' => 'example.test',
        ]);
        Http::fake(['https://www.google.com/recaptcha/api/siteverify' => Http::response(['success' => true, 'action' => 'login', 'score' => 0.9, 'hostname' => 'example.test'])]);

        $this->assertTrue(app(RecaptchaService::class)->verify('token', 'login', request()));
        Http::assertSent(fn ($request) => $request->url() === 'https://www.google.com/recaptcha/api/siteverify' && $request['secret'] === 'secret-key' && $request['response'] === 'token');
    }

    public function test_recaptcha_accepts_a_configured_base_url_and_its_first_party_subdomain(): void
    {
        config()->set([
            'recaptcha.enforce_in_testing' => true,
            'recaptcha.enabled' => true,
            'recaptcha.site_key' => 'site-key',
            'recaptcha.secret_key' => 'secret-key',
            'recaptcha.hostname' => 'https://example.test/',
        ]);
        Http::fake(['https://www.google.com/recaptcha/api/siteverify' => Http::response([
            'success' => true,
            'action' => 'password_reset',
            'score' => 0.9,
            'hostname' => 'client.example.test',
        ])]);

        $this->assertTrue(app(RecaptchaService::class)->verify('token', 'password_reset', request()));
    }

    public function test_recaptcha_rejects_a_lookalike_hostname(): void
    {
        config()->set([
            'recaptcha.enforce_in_testing' => true,
            'recaptcha.enabled' => true,
            'recaptcha.site_key' => 'site-key',
            'recaptcha.secret_key' => 'secret-key',
            'recaptcha.hostname' => 'example.test',
        ]);
        Http::fake(['https://www.google.com/recaptcha/api/siteverify' => Http::response([
            'success' => true,
            'action' => 'password_reset',
            'score' => 0.9,
            'hostname' => 'example.test.attacker.test',
        ])]);

        $this->assertFalse(app(RecaptchaService::class)->verify('token', 'password_reset', request()));
    }

    public function test_enabled_recaptcha_rejects_missing_token_before_login_attempt(): void
    {
        config()->set(['recaptcha.enforce_in_testing' => true, 'recaptcha.enabled' => true, 'recaptcha.site_key' => 'site-key', 'recaptcha.secret_key' => 'secret-key']);
        Http::fake();

        $this->from(route('login'))->post(route('login.store'), ['email' => 'unknown@example.com', 'password' => 'wrong-password'])
            ->assertRedirect(route('login'))->assertSessionHasErrors('recaptcha_token');
        Http::assertNothingSent();
    }

    public function test_enabled_recaptcha_token_is_not_used_as_an_authentication_column(): void
    {
        config()->set([
            'recaptcha.enforce_in_testing' => true,
            'recaptcha.enabled' => true,
            'recaptcha.site_key' => 'site-key',
            'recaptcha.secret_key' => 'secret-key',
        ]);
        Http::fake(['https://www.google.com/recaptcha/api/siteverify' => Http::response([
            'success' => true,
            'action' => 'login',
            'score' => 0.9,
        ])]);

        $customer = User::factory()->create(['email' => 'recaptcha-login@example.com', 'password' => 'correct-password']);

        $this->post(route('login.store'), [
            'email' => $customer->email,
            'password' => 'correct-password',
            'recaptcha_token' => 'valid-token',
        ])->assertRedirect(route('account.dashboard'));

        $this->assertAuthenticatedAs($customer);
    }

    public function test_enabled_recaptcha_token_is_not_used_as_an_admin_authentication_column(): void
    {
        config()->set([
            'security.admin_mfa_required' => false,
            'recaptcha.enforce_in_testing' => true,
            'recaptcha.enabled' => true,
            'recaptcha.site_key' => 'site-key',
            'recaptcha.secret_key' => 'secret-key',
        ]);
        Http::fake(['https://www.google.com/recaptcha/api/siteverify' => Http::response([
            'success' => true,
            'action' => 'admin_login',
            'score' => 0.9,
        ])]);

        $admin = User::factory()->create(['email' => 'recaptcha-admin@example.com', 'password' => 'correct-password', 'is_admin' => true]);

        $this->post(route('admin.login.store'), [
            'email' => $admin->email,
            'password' => 'correct-password',
            'recaptcha_token' => 'valid-token',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($admin);
    }

    public function test_admin_security_panel_encrypts_recaptcha_secret_and_is_admin_only(): void
    {
        config()->set('security.admin_mfa_required', false);
        $customer = User::factory()->create(['is_admin' => false]);
        $this->actingAs($customer)->get(route('admin.settings.security'))->assertForbidden();

        $admin = User::factory()->create(['is_admin' => true]);
        $this->actingAs($admin)->put(route('admin.settings.security.update'), [
            'recaptcha_enabled' => '1',
            'recaptcha_site_key' => 'site-key',
            'recaptcha_secret_key' => 'secret-key',
            'recaptcha_min_score' => '0.65',
            'recaptcha_forms' => ['login' => '1', 'contact' => '1'],
        ])->assertRedirect();

        $setting = SiteSetting::where('key', 'security.recaptcha.secret_key')->firstOrFail();
        $this->assertSame('encrypted', $setting->type);
        $this->assertNotSame('secret-key', $setting->value);
        $this->assertSame('secret-key', Crypt::decryptString($setting->value));
    }

    public function test_admin_security_panel_uses_compact_responsive_layout(): void
    {
        config()->set('security.admin_mfa_required', false);
        $admin = User::factory()->create(['is_admin' => true]);

        $this->actingAs($admin)
            ->get(route('admin.settings.security'))
            ->assertOk()
            ->assertSee('admin-security-layout', false)
            ->assertSee('admin-security-status-card', false)
            ->assertSee('admin-security-config-card', false);
    }
}
