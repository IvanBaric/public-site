<?php

use Illuminate\Auth\Authenticatable;
use Illuminate\Contracts\Auth\Authenticatable as AuthenticatableContract;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;
use IvanBaric\PublicSite\Actions\UpdateCurrentUserPasswordAction;
use IvanBaric\PublicSite\Events\PasswordChanged;
use IvanBaric\PublicSite\Support\PublicSiteMenuRegistry;

final class PublicSiteTestUser extends Model implements AuthenticatableContract
{
    use Authenticatable;

    protected $table = 'users';

    protected $guarded = [];
}

beforeEach(function (): void {
    Schema::create('users', function (Blueprint $table): void {
        $table->id();
        $table->string('name');
        $table->string('email')->unique();
        $table->string('password');
        $table->timestamps();
    });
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

it('provides the public user menu alias expected by reusable templates', function (): void {
    expect(Blade::getClassComponentAliases()['public-user-menu'] ?? null)
        ->toBe('public-site::components.user-menu');
});

it('preserves a host configured public subject model', function (): void {
    config()->set('pages.public_site.subject.model', PublicSiteTestUser::class);

    (new \IvanBaric\PublicSite\PublicSiteServiceProvider(app()))->boot();

    expect(config('pages.public_site.subject.model'))->toBe(PublicSiteTestUser::class);
});

it('configures an optional safe public route prefix', function (): void {
    config()->set('public-site.pages.route_prefix', 'demo');

    (new \IvanBaric\PublicSite\PublicSiteServiceProvider(app()))->register();

    expect(config('pages.public_site.route.uri'))->toBe('/demo/{subjectSlug}/{pageSlug?}')
        ->and(config('pages.public_site.content_route.uri'))->toBe('/demo/{subjectSlug}/{pageSlug}/{contentSlug}');
});

it('rejects an unsafe public route prefix', function (): void {
    config()->set('public-site.pages.route_prefix', '{unsafe}');

    expect(fn () => (new \IvanBaric\PublicSite\PublicSiteServiceProvider(app()))->register())
        ->toThrow(\InvalidArgumentException::class);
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
    ]))->toThrow(\InvalidArgumentException::class);
});

it('changes the current user password through an action and event', function (): void {
    Event::fake([PasswordChanged::class]);

    $user = PublicSiteTestUser::query()->create([
        'name' => 'Test User',
        'email' => 'test@example.com',
        'password' => Hash::make('old-password'),
    ]);

    $result = app(UpdateCurrentUserPasswordAction::class)->handle(
        $user,
        'old-password',
        'new-password',
    );

    expect($result->success)->toBeTrue()
        ->and(Hash::check('new-password', $user->refresh()->password))->toBeTrue();

    Event::assertDispatched(PasswordChanged::class);
});
