<?php

declare(strict_types=1);

namespace IvanBaric\PublicSite\Data;

final readonly class MenuItem
{
    public function __construct(
        public string $key,
        public string $label,
        public string $icon,
        public ?string $permission,
        public ?string $panel,
        public ?string $event,
        public ?string $route,
        public int $sortOrder,
    ) {}

    public function translatedLabel(): string
    {
        return __($this->label);
    }
}
