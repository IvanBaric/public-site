<?php

declare(strict_types=1);

namespace IvanBaric\PublicSite\Support;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

final class PasswordResetRateLimits
{
    /** @return list<Limit> */
    public static function forRequest(Request $request): array
    {
        $email = $request->input('email');
        $email = is_string($email) ? Str::lower(trim($email)) : '';
        $identity = hash('sha256', $email.'|'.$request->ip());
        $ip = hash('sha256', (string) $request->ip());

        return [
            Limit::perMinute(max(1, (int) config('public-site.auth.password_reset.burst_attempts', 5)))->by('burst:'.$identity),
            Limit::perHour(max(1, (int) config('public-site.auth.password_reset.hourly_attempts', 10)))->by('hour:'.$identity),
            Limit::perHour(max(1, (int) config('public-site.auth.password_reset.ip_hourly_attempts', 30)))->by('ip-hour:'.$ip),
        ];
    }
}
