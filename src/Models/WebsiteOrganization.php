<?php

declare(strict_types=1);

namespace IvanBaric\PublicSite\Models;

use IvanBaric\Gallery\Concerns\HasGalleries;
use IvanBaric\Gallery\Support\MediaCrop;
use IvanBaric\Velora\Models\Organization as BaseOrganization;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class WebsiteOrganization extends BaseOrganization
{
    use HasGalleries;

    public const MORPH_ALIAS = 'website_organization';

    protected $table = 'organizations';

    public const WEBSITE_LOGO_COLLECTION = 'website_logo';
    public const WEBSITE_HEADER_IMAGE_COLLECTION = 'website_header_image';
    public const WEBSITE_MOBILE_HEADER_IMAGE_COLLECTION = 'website_mobile_header_image';
    public const WEBSITE_MINI_HEADER_IMAGE_COLLECTION = 'website_header_mini_image';

    public function websiteLogoUrl(string $conversion = 'medium'): ?string
    {
        return $this->galleryImageUrl(self::WEBSITE_LOGO_COLLECTION, $conversion);
    }

    public function websiteHeaderImageUrl(string $conversion = 'hero'): ?string
    {
        return $this->galleryImageUrl(self::WEBSITE_HEADER_IMAGE_COLLECTION, $conversion);
    }

    /** @return array<string, string> */
    public function websiteHeaderImageSources(string $conversion = 'hero'): array
    {
        return $this->galleryImageSources(self::WEBSITE_HEADER_IMAGE_COLLECTION, $conversion);
    }

    /** @return array<string, string> */
    public function websiteMobileHeaderImageSources(string $conversion = 'hero'): array
    {
        return $this->galleryImageSources(self::WEBSITE_MOBILE_HEADER_IMAGE_COLLECTION, $conversion);
    }

    public function websiteMiniHeaderImageUrl(string $variant, string $target = 'desktop'): ?string
    {
        return $this->websiteMiniHeaderImageSources($variant, $target)['fallback'] ?? null;
    }

    /** @return array<string, string> */
    public function websiteMiniHeaderImageSources(string $variant, string $target = 'desktop'): array
    {
        return $this->galleryImageSources(
            self::WEBSITE_MINI_HEADER_IMAGE_COLLECTION,
            MediaCrop::conversionName('header_mini', $variant, $target),
        );
    }

    /** @return array<string, string> */
    private function galleryImageSources(string $collection, string $conversion): array
    {
        $media = $this->galleryFeaturedMedia($collection);

        if (! $media instanceof Media) {
            return [];
        }

        $url = $conversion !== '' && $media->hasGeneratedConversion($conversion)
            ? $media->getUrl($conversion)
            : $media->getUrl();

        if ($url === '') {
            return [];
        }

        $sources = ['fallback' => $url];
        $extension = strtolower(pathinfo((string) parse_url($url, PHP_URL_PATH), PATHINFO_EXTENSION));

        if (in_array($extension, ['avif', 'webp'], true)) {
            $sources[$extension] = $url;
        }

        return $sources;
    }
}
