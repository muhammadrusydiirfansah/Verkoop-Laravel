<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use App\Models\Category;
use App\Models\HomeStatistic;
use App\Models\OrganizationMember;
use App\Models\Partner;
use App\Models\WebsiteInformation;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PublicHomeController extends Controller
{
    private const HOMEPAGE_INFORMATION = [
        'site-brand',
        'site-operating-hours',
        'site-location',
        'home-hero-badge-canteen',
        'home-hero-badge-program',
        'home-hero-background-label',
        'home-hero',
        'about-intro',
        'about-identity',
        'about-activities',
        'categories-intro',
        'organization-intro',
        'organization-join-cta',
        'partners-cta',
        'footer-description',
        'footer-copyright',
        'contact-youtube',
        'contact-tiktok',
        'contact-instagram',
        'contact-email',
        'contact-whatsapp',
    ];

    public function index(): View
    {
        $banners = Banner::query()
            ->select(['id', 'badge', 'title', 'description', 'image_path', 'image_alt', 'sort_order'])
            ->where('is_published', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();
        $banners->each(fn (Banner $banner) => $this->addPublicImagePath($banner, 'image_path'));

        $categories = Category::query()
            ->select(['id', 'name', 'slug', 'description', 'image_path', 'icon', 'sort_order'])
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();
        $categories->each(fn (Category $category) => $this->addPublicImagePath($category, 'image_path'));

        $organizationMembers = OrganizationMember::query()
            ->select([
                'id',
                'name',
                'position',
                'description',
                'photo_path',
                'sort_order',
                'is_coordinator',
            ])
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();
        $organizationMembers->each(fn (OrganizationMember $member) => $this->addPublicImagePath($member, 'photo_path'));

        $partners = Partner::query()
            ->select(['id', 'name', 'logo_path'])
            ->where('is_active', true)
            // The partners table has no sort_order column.
            ->orderBy('id')
            ->get();
        $partners->each(fn (Partner $partner) => $this->addPublicImagePath($partner, 'logo_path'));

        $statistics = HomeStatistic::query()
            ->select(['id', 'label', 'value', 'source_type', 'icon', 'sort_order'])
            ->where('is_published', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();
        $statistics->each(
            fn (HomeStatistic $statistic) => $statistic->setAttribute(
                'homepage_display_value',
                $statistic->display_value,
            ),
        );

        $homeInformation = WebsiteInformation::query()
            ->select(['id', 'slug', 'section', 'label', 'title', 'content', 'icon', 'url', 'sort_order'])
            ->where('is_published', true)
            ->whereIn('slug', self::HOMEPAGE_INFORMATION)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get()
            ->keyBy('slug');
        $homeInformation->each(
            fn (WebsiteInformation $information) => $information->setAttribute(
                'public_url',
                $this->safeExternalUrl($information->url),
            ),
        );

        $homepageContacts = $homeInformation
            ->filter(fn (WebsiteInformation $information) => Str::startsWith($information->slug, 'contact-'))
            ->filter(fn (WebsiteInformation $information) => $information->public_url !== null)
            ->sortBy('sort_order')
            ->values();
        $heroBadges = $homeInformation
            ->filter(fn (WebsiteInformation $information) => Str::startsWith($information->slug, 'home-hero-badge-'))
            ->sortBy('sort_order')
            ->values();

        $coordinator = $organizationMembers->firstWhere('is_coordinator', true);
        $coordinatorId = $coordinator?->id;
        $members = $organizationMembers
            ->reject(fn (OrganizationMember $member) => $member->id === $coordinatorId)
            ->values();

        $heroTitle = $homeInformation->get('home-hero')?->title ?? 'Kantin Verkoop, Solusi Rasa Laparmu!';
        $heroTitleLines = explode(', ', $heroTitle, 2);

        return view('pages.home', [
            'banners' => $banners,
            'categories' => $categories,
            'coordinator' => $coordinator,
            'members' => $members,
            'partners' => $partners,
            'statistics' => $statistics,
            'homeInformation' => $homeInformation,
            'homepageContacts' => $homepageContacts,
            'heroBadges' => $heroBadges,
            'heroTitleFirstLine' => count($heroTitleLines) > 1 ? $heroTitleLines[0].',' : $heroTitleLines[0],
            'heroTitleSecondLine' => $heroTitleLines[1] ?? null,
        ]);
    }

    private function addPublicImagePath(Model $model, string $attribute): void
    {
        $model->setAttribute('public_image_path', $this->safePublicImagePath($model->{$attribute}));
    }

    private function safePublicImagePath(?string $path): ?string
    {
        if ($path === null || !Str::startsWith($path, 'assets/images/') || str_contains($path, "\0")) {
            return null;
        }

        $imageRoot = realpath(public_path('assets/images'));
        $imagePath = realpath(public_path($path));

        if ($imageRoot === false || $imagePath === false || !is_file($imagePath)) {
            return null;
        }

        $imageRoot = rtrim($imageRoot, DIRECTORY_SEPARATOR).DIRECTORY_SEPARATOR;

        return Str::startsWith($imagePath, $imageRoot) ? $path : null;
    }

    private function safeExternalUrl(?string $url): ?string
    {
        if ($url === null || trim($url) === '') {
            return null;
        }

        $parts = parse_url(trim($url));

        if (!is_array($parts)) {
            return null;
        }

        $scheme = strtolower($parts['scheme'] ?? '');

        if ($scheme === 'https' && !empty($parts['host'])) {
            return trim($url);
        }

        if (in_array($scheme, ['mailto', 'tel'], true) && !empty($parts['path'])) {
            return trim($url);
        }

        return null;
    }
}
