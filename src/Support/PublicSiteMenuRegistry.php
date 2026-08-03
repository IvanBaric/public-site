<?php

declare(strict_types=1);

namespace IvanBaric\PublicSite\Support;

use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Route;
use InvalidArgumentException;
use IvanBaric\Pages\Support\PublicManagementRegistry;
use IvanBaric\PublicSite\Data\MenuItem;

final readonly class PublicSiteMenuRegistry
{
    public function __construct(private PublicManagementRegistry $panels) {}

    /** @return list<MenuItem> */
    public function available(): array
    {
        $items = config('public-site.menu.items', []);

        if (! is_array($items)) {
            return [];
        }

        $resolved = [];

        foreach ($items as $definition) {
            if (! is_array($definition)) {
                continue;
            }

            $item = $this->fromArray($definition);

            if ($this->isAvailable($item)) {
                $resolved[$item->key] = $item;
            }
        }

        uasort($resolved, static fn (MenuItem $left, MenuItem $right): int => [
            $left->sortOrder,
            $left->key,
        ] <=> [
            $right->sortOrder,
            $right->key,
        ]);

        return array_values($resolved);
    }

    /** @param array<string, mixed> $definition */
    public function fromArray(array $definition): MenuItem
    {
        $key = $this->requiredMachineKey($definition['key'] ?? null, 'key');
        $label = $this->requiredString($definition['label'] ?? null, 'label', $key);
        $icon = $this->requiredMachineKey($definition['icon'] ?? null, 'icon');
        $panel = $this->nullableMachineKey($definition['panel'] ?? null);
        $event = $this->nullableMachineKey($definition['event'] ?? null);
        $route = $this->nullableRouteName($definition['route'] ?? null);

        if (count(array_filter([$panel, $event, $route])) !== 1) {
            throw new InvalidArgumentException("Public site menu item [{$key}] must define exactly one panel, event or route.");
        }

        return new MenuItem(
            key: $key,
            label: $label,
            icon: $icon,
            permission: $this->nullablePermission($definition['permission'] ?? null),
            panel: $panel,
            event: $event,
            route: $route,
            sortOrder: $this->sortOrder($definition['sort_order'] ?? 0),
        );
    }

    private function isAvailable(MenuItem $item): bool
    {
        if ($item->permission !== null && ! $this->can($item->permission)) {
            return false;
        }

        if ($item->panel !== null) {
            return $this->panels->get($item->panel) !== null;
        }

        if ($item->route !== null) {
            return Route::has($item->route);
        }

        return $item->event !== null;
    }

    private function can(string $permission): bool
    {
        if (function_exists('corexis_can')) {
            return corexis_can($permission);
        }

        return Gate::allows($permission);
    }

    private function requiredMachineKey(mixed $value, string $field): string
    {
        $value = is_string($value) ? trim($value) : '';

        if (preg_match('/\A[a-z0-9][a-z0-9_-]{0,79}\z/iD', $value) !== 1) {
            throw new InvalidArgumentException("Public site menu [{$field}] is invalid.");
        }

        return $value;
    }

    private function nullableMachineKey(mixed $value): ?string
    {
        if ($value === null || $value === '') {
            return null;
        }

        return $this->requiredMachineKey($value, 'action');
    }

    private function requiredString(mixed $value, string $field, string $key): string
    {
        $value = is_string($value) ? trim($value) : '';

        if ($value === '' || mb_strlen($value) > 160) {
            throw new InvalidArgumentException("Public site menu item [{$key}] has an invalid [{$field}].");
        }

        return $value;
    }

    private function nullablePermission(mixed $value): ?string
    {
        if ($value === null || $value === '') {
            return null;
        }

        $value = is_string($value) ? trim($value) : '';

        if (preg_match('/\A[a-z0-9][a-z0-9._-]{0,119}\z/iD', $value) !== 1) {
            throw new InvalidArgumentException('Public site menu permission is invalid.');
        }

        return $value;
    }

    private function nullableRouteName(mixed $value): ?string
    {
        if ($value === null || $value === '') {
            return null;
        }

        $value = is_string($value) ? trim($value) : '';

        if (preg_match('/\A[a-z0-9][a-z0-9._-]{0,159}\z/iD', $value) !== 1) {
            throw new InvalidArgumentException('Public site menu route is invalid.');
        }

        return $value;
    }

    private function sortOrder(mixed $value): int
    {
        $value = filter_var($value, FILTER_VALIDATE_INT);

        return is_int($value) ? max(-10000, min(10000, $value)) : 0;
    }
}
