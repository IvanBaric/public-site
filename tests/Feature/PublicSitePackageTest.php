<?php

use Illuminate\Auth\Authenticatable;
use Illuminate\Auth\Passwords\CanResetPassword;
use Illuminate\Contracts\Auth\Authenticatable as AuthenticatableContract;
use Illuminate\Contracts\Auth\CanResetPassword as CanResetPasswordContract;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;
use IvanBaric\PublicSite\Actions\UpdateCurrentUserPasswordAction;
use IvanBaric\PublicSite\Events\PasswordChanged;
use IvanBaric\PublicSite\PublicSiteServiceProvider;
use IvanBaric\PublicSite\Support\AdminContext;
use IvanBaric\PublicSite\Support\PublicSiteMenuRegistry;

final class PublicSiteTestUser extends Model implements AuthenticatableContract, CanResetPasswordContract
{
    use Authenticatable, CanResetPassword, Notifiable;

    protected $table = 'users';

    protected $guarded = [];
}

final class PublicSiteTenantRecord extends Model
{
    protected $table = 'tenant_records';

    protected $guarded = [];
}

beforeEach(function (): void {
    Schema::create('users', function (Blueprint $table): void {
        $table->id();
        $table->string('name');
        $table->string('email')->unique();
        $table->string('password');
        $table->unsignedBigInteger('current_team_id')->nullable();
        $table->timestamps();
    });

    Schema::create('tenant_records', function (Blueprint $table): void {
        $table->id();
        $table->unsignedBigInteger('team_id');
        $table->string('slug')->nullable();
        $table->timestamps();
    });

    Schema::create('password_reset_tokens', function (Blueprint $table): void {
        $table->string('email')->primary();
        $table->string('token');
        $table->timestamp('created_at')->nullable();
    });

    config()->set('auth.providers.users.model', PublicSiteTestUser::class);
});

it('registers premium authentication cookie and legal routes', function (): void {
    expect(Route::has('login'))->toBeTrue()
        ->and(Route::has('login.store'))->toBeTrue()
        ->and(Route::has('password.request'))->toBeTrue()
        ->and(Route::has('password.email'))->toBeTrue()
        ->and(Route::has('password.reset'))->toBeTrue()
        ->and(Route::has('cookie-consent.store'))->toBeTrue()
        ->and(Route::has('legal.privacy'))->toBeTrue()
        ->and(Route::has('legal.cookies'))->toBeTrue()
        ->and(Route::has('legal.terms'))->toBeTrue()
        ->and(Route::has('legal.provider'))->toBeTrue();
});

it('protects the administration dashboard with authentication', function (): void {
    expect(Route::has('public-site.admin.dashboard'))->toBeTrue();

    $this->get(route('public-site.admin.dashboard'))
        ->assertRedirect(route('login'));
});

it('rejects an unsafe administration route prefix', function (): void {
    config()->set('public-site.admin.prefix', '../admin');

    expect(fn () => (new PublicSiteServiceProvider(app()))->register())
        ->toThrow(InvalidArgumentException::class);
});

it('counts dashboard content only for the current team', function (): void {
    config()->set('pages.models.page', PublicSiteTenantRecord::class);
    config()->set('pages.models.section', PublicSiteTenantRecord::class);
    config()->set('blog.models.post', PublicSiteTenantRecord::class);
    config()->set('gallery.models.gallery', PublicSiteTenantRecord::class);

    PublicSiteTenantRecord::query()->create(['team_id' => 7, 'slug' => 'mine']);
    PublicSiteTenantRecord::query()->create(['team_id' => 8, 'slug' => 'other']);
    $user = PublicSiteTestUser::query()->create([
        'name' => 'Admin',
        'email' => 'tenant@example.com',
        'password' => Hash::make('password'),
        'current_team_id' => 7,
    ]);

    $metrics = app(AdminContext::class)->metrics($user);

    expect(array_column($metrics, 'value'))->toBe([1, 1, 1, 1]);
});

it('renders authentication and legal pages', function (): void {
    $this->get(route('login'))->assertOk()->assertSee('Sign in');
    $this->get(route('password.request'))->assertOk()->assertSee('Forgot your password?');
    $this->get(route('legal.privacy'))->assertOk()->assertSee('Privacy policy');
    $this->get(route('legal.cookies'))->assertOk()->assertSee('Cookie policy');
    $this->get(route('legal.terms'))->assertOk()->assertSee('Terms of use');
    $this->get(route('legal.provider'))->assertOk()->assertSee('Provider information');
});

it('authenticates through Fortify and redirects to the configured public site', function (): void {
    config()->set('fortify.home', '/demo/my-farm');
    config()->set('fortify.redirects.login', '/demo/my-farm');

    PublicSiteTestUser::query()->create([
        'name' => 'Admin',
        'email' => 'admin@example.com',
        'password' => Hash::make('correct-password'),
    ]);

    $this->post(route('login.store'), [
        'email' => 'admin@example.com',
        'password' => 'correct-password',
    ])->assertRedirect('/demo/my-farm');

    $this->assertAuthenticated();
});

it('does not reveal whether a password reset account exists', function (): void {
    $response = $this->from(route('password.request'))->post(route('password.email'), [
        'email' => 'missing@example.com',
    ]);

    $response->assertRedirect(route('password.request'))
        ->assertSessionHas('status', __('public-site::public-site.auth.reset_link_generic'));
});

it('stores only an allowed cookie preference', function (): void {
    $this->postJson(route('cookie-consent.store'), ['preference' => 'analytics'])
        ->assertOk()
        ->assertJsonPath('preference', 'analytics')
        ->assertCookie((string) config('corexis.cookie_consent.cookie_name'));

    $this->postJson(route('cookie-consent.store'), ['preference' => 'marketing'])
        ->assertUnprocessable();
});

it('registers the reusable Pages management panels', function (): void {
    expect(config('pages.public_site.enabled'))->toBeTrue()
        ->and(config('pages.public_site.route.enabled'))->toBeTrue()
        ->and(Route::has('pages.public.show'))->toBeTrue()
        ->and(config('pages.public_management.enabled'))->toBeTrue()
        ->and(config('pages.public_management.panels.pages.event'))->toBe('pages-open-public-page-structure')
        ->and(config('pages.public_management.panels.archive.component'))->toBeString()
        ->and(config('pages.public_management.panels.account.component'))->toBeString();
});

it('connects reusable frontend assets to the Niva public layout', function (): void {
    config()->set('niva-template.layout.head_view', null);
    $pages = (array) config('public-site.pages', []);
    unset($pages['head_view']);
    config()->set('public-site.pages', $pages);

    (new PublicSiteServiceProvider(app()))->boot();

    expect(config('niva-template.layout.head_view'))
        ->toBe('public-site::partials.head');
});

it('provides the public user menu alias expected by reusable templates', function (): void {
    expect(Blade::getClassComponentAliases()['public-user-menu'] ?? null)
        ->toBe('public-site::components.user-menu');
});

it('compiles public user menu actions into valid browser expressions', function (): void {
    $user = PublicSiteTestUser::query()->create([
        'name' => 'Test User',
        'email' => 'menu@example.com',
        'password' => Hash::make('password'),
    ]);

    $this->actingAs($user);

    $html = Blade::render('<x-public-user-menu />');

    expect($html)
        ->not->toContain('@js(')
        ->toContain('Livewire.dispatch(')
        ->toContain('pages-open-public-management')
        ->toContain('Sign out')
        ->toContain(route('logout'));
});

it('preserves a host configured public subject model', function (): void {
    config()->set('pages.public_site.subject.model', PublicSiteTestUser::class);

    (new PublicSiteServiceProvider(app()))->boot();

    expect(config('pages.public_site.subject.model'))->toBe(PublicSiteTestUser::class);
});

it('configures an optional safe public route prefix', function (): void {
    config()->set('public-site.pages.route_prefix', 'demo');

    (new PublicSiteServiceProvider(app()))->register();

    expect(config('pages.public_site.route.uri'))->toBe('/demo/{subjectSlug}/{pageSlug?}')
        ->and(config('pages.public_site.content_route.uri'))->toBe('/demo/{subjectSlug}/{pageSlug}/{contentSlug}');
});

it('rejects an unsafe public route prefix', function (): void {
    config()->set('public-site.pages.route_prefix', '{unsafe}');

    expect(fn () => (new PublicSiteServiceProvider(app()))->register())
        ->toThrow(InvalidArgumentException::class);
});

it('resolves safe public menu items in configured order', function (): void {
    $items = app(PublicSiteMenuRegistry::class)->available();

    expect(array_map(static fn ($item): string => $item->key, $items))
        ->toBe(['pages', 'archive', 'account']);
});

it('rejects menu items with more than one action', function (): void {
    expect(fn () => app(PublicSiteMenuRegistry::class)->fromArray([
        'key' => 'invalid',
        'label' => 'Invalid',
        'icon' => 'x-mark',
        'panel' => 'pages',
        'event' => 'open-invalid',
    ]))->toThrow(InvalidArgumentException::class);
});

it('changes the current user password through an action and event', function (): void {
    Event::fake([PasswordChanged::class]);

    $user = PublicSiteTestUser::query()->create([
        'name' => 'Test User',
        'email' => 'test@example.com',
        'password' => Hash::make('old-password'),
    ]);

    $this->actingAs($user);
    $result = app(UpdateCurrentUserPasswordAction::class)->handle(
        $user,
        'old-password',
        'new-password',
    );

    expect($result->success)->toBeTrue()
        ->and(Hash::check('new-password', $user->refresh()->password))->toBeTrue();

    Event::assertDispatched(PasswordChanged::class);
});
