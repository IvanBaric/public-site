<?php

declare(strict_types=1);

namespace IvanBaric\PublicSite\Events;

use Illuminate\Contracts\Events\ShouldDispatchAfterCommit;
use Illuminate\Foundation\Events\Dispatchable;
use IvanBaric\Corexis\Contracts\Events\DomainEvent;

final readonly class PasswordChanged implements DomainEvent, ShouldDispatchAfterCommit
{
    use Dispatchable;

    public function __construct(public int|string $userKey) {}
}
