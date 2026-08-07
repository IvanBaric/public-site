<?php

declare(strict_types=1);

namespace IvanBaric\PublicSite\Support;

use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;
use Throwable;

final class AdminContext
{
    /** @return list<array<string, mixed>> */
    public function navigation(?Authenticatable $user = null): array
    {
        $items = [];

        foreach ((array) config('public-site.admin.navigation', []) as $item) {
            if (! is_array($item) || ! is_string($item['key'] ?? null)) {
                continue;
            }

            $route = $item['route'] ?? null;
            $usesPublicUrl = (bool) ($item['public_url'] ?? false);

            if (! $usesPublicUrl && (! is_string($route) || ! Route::has($route))) {
                continue;
            }

            $url = $usesPublicUrl ? $this->publicUrl($user) : route((string) $route);

            if ($url === '') {
                continue;
            }

            $items[] = array_replace($item, [
                'url' => $url,
                'label_text' => __((string) ($item['label'] ?? $item['key'])),
                'description_text' => __((string) ($item['description'] ?? '')),
            ]);
        }

        usort($items, static fn (array $left, array $right): int => ((int) ($left['sort_order'] ?? 0)) <=> ((int) ($right['sort_order'] ?? 0)));

        return $items;
    }

    public function publicUrl(?Authenticatable $user = null): string
    {
        $configured = config('public-site.admin.public_url');

        if (is_string($configured) && trim($configured) !== '') {
            return url($configured);
        }

        $routeName = (string) config('pages.public_site.route.name', 'pages.public.show');
        $subject = $this->publicSubject($user);

        if ($subject instanceof Model && Route::has($routeName)) {
            $slugColumn = (string) config('pages.public_site.subject.slug_column', 'slug');
            $subjectParameter = (string) config('pages.public_site.route.subject_parameter', 'subjectSlug');
            $slug = $subject->getAttribute($slugColumn);

            if (is_string($slug) && $slug !== '') {
                return route($routeName, [$subjectParameter => $slug]);
            }
        }

        return url((string) config('public-site.auth.redirect', '/'));
    }

    /** @return list<array{key: string, label: string, value: int|null, icon: string}> */
    public function metrics(?Authenticatable $user = null): array
    {
        $definitions = [
            ['key' => 'pages', 'label' => 'public-site::public-site.admin.metrics.pages', 'icon' => 'document-text', 'model' => config('pages.models.page')],
            ['key' => 'sections', 'label' => 'public-site::public-site.admin.metrics.sections', 'icon' => 'rectangle-stack', 'model' => config('pages.models.section')],
            ['key' => 'posts', 'label' => 'public-site::public-site.admin.metrics.posts', 'icon' => 'newspaper', 'model' => config('blog.models.post')],
            ['key' => 'galleries', 'label' => 'public-site::public-site.admin.metrics.galleries', 'icon' => 'photo', 'model' => config('gallery.models.gallery')],
        ];

        return array_map(fn (array $metric): array => [
            'key' => $metric['key'],
            'label' => __($metric['label']),
            'value' => $this->countForCurrentTeam($metric['model'], $user),
            'icon' => $metric['icon'],
        ], $definitions);
    }

    /** @return list<array<string, mixed>> */
    public function modules(?Authenticatable $user = null): array
    {
        $allowed = ['pages', 'modules', 'blog', 'galleries', 'team', 'archive', 'settings'];

        return array_values(array_filter(
            $this->navigation($user),
            static fn (array $item): bool => in_array($item['key'], $allowed, true),
        ));
    }

    private function publicSubject(?Authenticatable $user): ?Model
    {
        $model = config('pages.public_site.subject.model');
        $teamId = $user instanceof Model ? ($user->getAttributes()['current_team_id'] ?? null) : null;

        if (! is_string($model) || ! is_subclass_of($model, Model::class) || ! is_numeric($teamId)) {
            return null;
        }

        try {
            $instance = new $model;

            if (! Schema::hasTable($instance->getTable())) {
                return null;
            }

            $tenantColumn = (string) config('pages.public_site.subject.tenant_column', 'team_id');
            $query = $model::query()->withoutGlobalScopes()->where($tenantColumn, (int) $teamId);
            $activeColumn = config('pages.public_site.subject.active_column');

            if (is_string($activeColumn) && $activeColumn !== '' && Schema::hasColumn($instance->getTable(), $activeColumn)) {
                $query->where($activeColumn, config('pages.public_site.subject.active_value', true));
            }

            return $query->first();
        } catch (Throwable) {
            return null;
        }
    }

    private function countForCurrentTeam(mixed $model, ?Authenticatable $user): ?int
    {
        $teamId = $user instanceof Model ? ($user->getAttributes()['current_team_id'] ?? null) : null;

        if (! is_string($model) || ! is_subclass_of($model, Model::class) || ! is_numeric($teamId)) {
            return null;
        }

        try {
            $instance = new $model;
            $table = $instance->getTable();

            if (! Schema::hasTable($table) || ! Schema::hasColumn($table, 'team_id')) {
                return null;
            }

            $query = $model::query()->withoutGlobalScopes()->where('team_id', (int) $teamId);

            if (Schema::hasColumn($table, 'deleted_at')) {
                $query->whereNull('deleted_at');
            }

            return $query->count();
        } catch (Throwable) {
            return null;
        }
    }
}
