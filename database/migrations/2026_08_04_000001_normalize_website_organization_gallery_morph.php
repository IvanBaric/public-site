<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use IvanBaric\PublicSite\Models\WebsiteOrganization;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('galleries')) {
            return;
        }

        DB::table('galleries')
            ->whereIn('galleryable_type', [
                'App\\Models\\Organization',
                'IvanBaric\\Velora\\Models\\Organization',
                WebsiteOrganization::class,
            ])
            ->update(['galleryable_type' => WebsiteOrganization::MORPH_ALIAS]);
    }

    public function down(): void
    {
        if (! Schema::hasTable('galleries')) {
            return;
        }

        DB::table('galleries')
            ->where('galleryable_type', WebsiteOrganization::MORPH_ALIAS)
            ->update(['galleryable_type' => WebsiteOrganization::class]);
    }
};
