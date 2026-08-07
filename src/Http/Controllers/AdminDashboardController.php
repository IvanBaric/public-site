<?php

declare(strict_types=1);

namespace IvanBaric\PublicSite\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use IvanBaric\PublicSite\Support\AdminContext;

final class AdminDashboardController
{
    public function __invoke(Request $request, AdminContext $context): View
    {
        return view('public-site::admin.dashboard', [
            'metrics' => $context->metrics($request->user()),
            'modules' => $context->modules($request->user()),
            'publicUrl' => $context->publicUrl($request->user()),
        ]);
    }
}
