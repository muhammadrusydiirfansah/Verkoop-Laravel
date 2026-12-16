<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SavePartnerRequest;
use App\Models\Partner;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\File\UploadedFile;

class PartnerController extends Controller
{
    private const PARTNER_LOGO_ROOT = 'assets/images';

    private const PARTNER_UPLOAD_DIRECTORY = 'assets/images/mitra/uploads';

    public function index(Request $request): View
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', Rule::in(['active', 'inactive'])],
        ]);
        $search = trim($filters['search'] ?? '');

        $partners = Partner::query()
            ->withCount('products')
            ->when(
                $search !== '',
                fn ($query) => $query->where('name', 'like', '%'.$search.'%'),
            )
            ->when(
                ($filters['status'] ?? null) === 'active',
                fn ($query) => $query->where('is_active', true),
            )
            ->when(
                ($filters['status'] ?? null) === 'inactive',
                fn ($query) => $query->where('is_active', false),
            )
            ->orderBy('id')
            ->paginate(12)
            ->withQueryString();

        $partners->through(function (Partner $partner): Partner {
            $partner->setAttribute(
                'admin_logo_url',
                $this->safePartnerLogoUrl($partner->logo_path),
            );
            $partner->setAttribute(
                'admin_website_url',
                $this->safeWebsiteUrl($partner->url),
            );

            return $partner;
        });

        return view('pages.admin.partners.index', compact('partners'));
    }

    public function create(): View
    {
        return view('pages.admin.partners.create', [
            'partner' => new Partner(['is_active' => true]),
            'logoUrl' => null,
        ]);
    }

    public function store(SavePartnerRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $logo = $data['logo'] ?? null;
        unset($data['logo']);

        $logoPath = $logo instanceof UploadedFile ? $this->storePartnerLogo($logo) : null;
        $data['logo_path'] = $logoPath;

        try {
            $partner = Partner::query()->create($data);
        } catch (QueryException $exception) {
            $this->deleteManagedPartnerLogo($logoPath);

            throw $exception;
        }

        return redirect()
            ->route('admin.partners.index')
            ->with('status', "Mitra {$partner->name} berhasil ditambahkan.");
    }

    public function edit(Partner $partner): View
    {
        return view('pages.admin.partners.edit', [
            'partner' => $partner,
            'logoUrl' => $this->safePartnerLogoUrl($partner->logo_path),
        ]);
    }

    public function update(SavePartnerRequest $request, Partner $partner): RedirectResponse
    {
        $data = $request->validated();
        $logo = $data['logo'] ?? null;
        unset($data['logo']);

        $previousLogoPath = $partner->logo_path;
        $newLogoPath = $logo instanceof UploadedFile
            ? $this->storePartnerLogo($logo)
            : null;

        if ($newLogoPath !== null) {
            $data['logo_path'] = $newLogoPath;
        }

        try {
            $partner->update($data);
        } catch (QueryException $exception) {
            $this->deleteManagedPartnerLogo($newLogoPath);

            throw $exception;
        }

        $message = "Mitra {$partner->name} berhasil diperbarui.";

        if (
            $newLogoPath !== null
            && $previousLogoPath !== $newLogoPath
            && ! $this->deleteManagedPartnerLogo($previousLogoPath)
        ) {
            Log::warning('Unable to remove replaced partner logo.', [
                'partner_id' => $partner->getKey(),
                'logo_path' => $previousLogoPath,
            ]);
            $message .= ' Logo lama belum dapat dibersihkan.';
        }

        return redirect()
            ->route('admin.partners.index')
            ->with('status', $message);
    }

    public function toggleStatus(Partner $partner): RedirectResponse
    {
        $partner->update(['is_active' => ! $partner->is_active]);

        $status = $partner->is_active ? 'diaktifkan' : 'dinonaktifkan';

        return redirect()
            ->route('admin.partners.index')
            ->with('status', "Mitra {$partner->name} berhasil {$status}.");
    }

    public function destroy(Partner $partner): RedirectResponse
    {
        $deleted = DB::transaction(function () use ($partner): array {
            $lockedPartner = Partner::query()
                ->whereKey($partner->getKey())
                ->lockForUpdate()
                ->firstOrFail();
            $productCount = $lockedPartner->products()->count();
            $logoPath = $lockedPartner->logo_path;

            $lockedPartner->delete();

            return [
                'partner' => $lockedPartner,
                'product_count' => $productCount,
                'logo_path' => $logoPath,
            ];
        });

        $message = "Mitra {$deleted['partner']->name} berhasil dihapus.";

        if ($deleted['product_count'] > 0) {
            $message .= " {$deleted['product_count']} produk tetap tersedia dan relasi mitranya dilepas.";
        }

        if (! $this->deleteManagedPartnerLogo($deleted['logo_path'])) {
            Log::warning('Unable to remove deleted partner logo.', [
                'partner_id' => $deleted['partner']->getKey(),
                'logo_path' => $deleted['logo_path'],
            ]);
            $message .= ' Logo lama belum dapat dibersihkan.';
        }

        return redirect()
            ->route('admin.partners.index')
            ->with('status', $message);
    }

    private function storePartnerLogo(UploadedFile $logo): string
    {
        $extension = $logo->guessExtension();

        if (! in_array($extension, ['jpg', 'jpeg', 'png', 'webp'], true)) {
            throw ValidationException::withMessages([
                'logo' => 'Logo harus berformat JPG, JPEG, PNG, atau WebP.',
            ]);
        }

        $directory = public_path(self::PARTNER_UPLOAD_DIRECTORY);
        File::ensureDirectoryExists($directory);

        $filename = Str::uuid().'.'.$extension;
        $logo->move($directory, $filename);

        return self::PARTNER_UPLOAD_DIRECTORY.'/'.$filename;
    }

    private function safePartnerLogoUrl(?string $path): ?string
    {
        if (
            $path === null
            || ! Str::startsWith($path, self::PARTNER_LOGO_ROOT.'/')
            || str_contains($path, "\0")
        ) {
            return null;
        }

        $imageRoot = realpath(public_path(self::PARTNER_LOGO_ROOT));
        $imagePath = realpath(public_path($path));

        if ($imageRoot === false || $imagePath === false || ! is_file($imagePath)) {
            return null;
        }

        $imageRoot = rtrim($imageRoot, DIRECTORY_SEPARATOR).DIRECTORY_SEPARATOR;

        return Str::startsWith($imagePath, $imageRoot) ? asset($path) : null;
    }

    private function safeWebsiteUrl(?string $url): ?string
    {
        $url = trim($url ?? '');
        $parts = parse_url($url);

        if (
            $url === ''
            || ! is_array($parts)
            || ! in_array(strtolower($parts['scheme'] ?? ''), ['http', 'https'], true)
            || empty($parts['host'])
            || filter_var($url, FILTER_VALIDATE_URL) === false
        ) {
            return null;
        }

        return $url;
    }

    private function deleteManagedPartnerLogo(?string $path): bool
    {
        if (
            $path === null
            || ! Str::startsWith($path, self::PARTNER_UPLOAD_DIRECTORY.'/')
            || Partner::query()->where('logo_path', $path)->exists()
        ) {
            return true;
        }

        $uploadRoot = realpath(public_path(self::PARTNER_UPLOAD_DIRECTORY));
        $logoPath = realpath(public_path($path));

        if ($uploadRoot === false || $logoPath === false || ! is_file($logoPath)) {
            return true;
        }

        $uploadRoot = rtrim($uploadRoot, DIRECTORY_SEPARATOR).DIRECTORY_SEPARATOR;

        if (! Str::startsWith($logoPath, $uploadRoot)) {
            return true;
        }

        return File::delete($logoPath);
    }
}
