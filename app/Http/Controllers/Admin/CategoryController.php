<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SaveCategoryRequest;
use App\Models\Category;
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

class CategoryController extends Controller
{
    private const CATEGORY_IMAGE_ROOT = 'assets/images/kategori';

    private const CATEGORY_UPLOAD_DIRECTORY = 'assets/images/kategori/uploads';

    public function index(Request $request): View
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', Rule::in(['active', 'inactive'])],
        ]);
        $search = trim($filters['search'] ?? '');

        $query = Category::query()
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
            ->orderBy('sort_order')
            ->orderBy('name');

        $categories = $query->paginate(12)->withQueryString();
        $categories->through(function (Category $category): Category {
            $category->setAttribute(
                'admin_image_url',
                $this->safeCategoryImageUrl($category->image_path),
            );

            return $category;
        });

        return view('pages.admin.categories.index', compact('categories'));
    }

    public function create(): View
    {
        return view('pages.admin.categories.create', [
            'category' => new Category([
                'sort_order' => 0,
                'is_active' => true,
            ]),
            'imageUrl' => null,
        ]);
    }

    public function store(SaveCategoryRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $image = $data['image'] ?? null;
        unset($data['image']);

        $imagePath = $image instanceof UploadedFile ? $this->storeCategoryImage($image) : null;
        $data['image_path'] = $imagePath;

        try {
            $category = Category::query()->create($data);
        } catch (QueryException $exception) {
            $this->deleteManagedCategoryImage($imagePath);

            throw $exception;
        }

        return redirect()
            ->route('admin.categories.index')
            ->with('status', "Kategori {$category->name} berhasil ditambahkan.");
    }

    public function edit(Category $category): View
    {
        return view('pages.admin.categories.edit', [
            'category' => $category,
            'imageUrl' => $this->safeCategoryImageUrl($category->image_path),
        ]);
    }

    public function update(SaveCategoryRequest $request, Category $category): RedirectResponse
    {
        $data = $request->validated();
        $image = $data['image'] ?? null;
        unset($data['image']);

        $previousImagePath = $category->image_path;
        $newImagePath = $image instanceof UploadedFile
            ? $this->storeCategoryImage($image)
            : null;

        if ($newImagePath !== null) {
            $data['image_path'] = $newImagePath;
        }

        try {
            $category->update($data);
        } catch (QueryException $exception) {
            $this->deleteManagedCategoryImage($newImagePath);

            throw $exception;
        }

        $message = "Kategori {$category->name} berhasil diperbarui.";

        if (
            $newImagePath !== null
            && $previousImagePath !== $newImagePath
            && ! $this->deleteManagedCategoryImage($previousImagePath)
        ) {
            Log::warning('Unable to remove replaced category image.', [
                'category_id' => $category->getKey(),
                'image_path' => $previousImagePath,
            ]);
            $message .= ' Gambar lama belum dapat dibersihkan.';
        }

        return redirect()
            ->route('admin.categories.index')
            ->with('status', $message);
    }

    public function toggleStatus(Category $category): RedirectResponse
    {
        $category->update(['is_active' => ! $category->is_active]);

        $status = $category->is_active ? 'diaktifkan' : 'dinonaktifkan';

        return redirect()
            ->route('admin.categories.index')
            ->with('status', "Kategori {$category->name} berhasil {$status}.");
    }

    public function destroy(Category $category): RedirectResponse
    {
        $deletedCategory = DB::transaction(function () use ($category): ?Category {
            $lockedCategory = Category::query()
                ->whereKey($category->getKey())
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedCategory->products()->exists()) {
                return null;
            }

            $lockedCategory->delete();

            return $lockedCategory;
        });

        if ($deletedCategory === null) {
            return back()->withErrors([
                'category' => 'Kategori masih digunakan oleh produk. Nonaktifkan kategori jika tidak ingin menampilkannya.',
            ]);
        }

        $imageCleanupSucceeded = $this->deleteManagedCategoryImage($deletedCategory->image_path);
        $message = "Kategori {$deletedCategory->name} berhasil dihapus.";

        if (! $imageCleanupSucceeded) {
            Log::warning('Unable to remove deleted category image.', [
                'category_id' => $deletedCategory->getKey(),
                'image_path' => $deletedCategory->image_path,
            ]);
            $message .= ' Gambar lama belum dapat dibersihkan.';
        }

        return redirect()
            ->route('admin.categories.index')
            ->with('status', $message);
    }

    private function storeCategoryImage(UploadedFile $image): string
    {
        $extension = $image->guessExtension();

        if (! in_array($extension, ['jpg', 'jpeg', 'png', 'webp'], true)) {
            throw ValidationException::withMessages([
                'image' => 'Gambar harus berformat JPG, JPEG, PNG, atau WebP.',
            ]);
        }

        $directory = public_path(self::CATEGORY_UPLOAD_DIRECTORY);
        File::ensureDirectoryExists($directory);

        $filename = Str::uuid().'.'.$extension;
        $image->move($directory, $filename);

        return self::CATEGORY_UPLOAD_DIRECTORY.'/'.$filename;
    }

    private function safeCategoryImageUrl(?string $path): ?string
    {
        if (
            $path === null
            || ! Str::startsWith($path, self::CATEGORY_IMAGE_ROOT.'/')
            || str_contains($path, "\0")
        ) {
            return null;
        }

        $imageRoot = realpath(public_path(self::CATEGORY_IMAGE_ROOT));
        $imagePath = realpath(public_path($path));

        if ($imageRoot === false || $imagePath === false || ! is_file($imagePath)) {
            return null;
        }

        $imageRoot = rtrim($imageRoot, DIRECTORY_SEPARATOR).DIRECTORY_SEPARATOR;

        return Str::startsWith($imagePath, $imageRoot) ? asset($path) : null;
    }

    private function deleteManagedCategoryImage(?string $path): bool
    {
        if (
            $path === null
            || ! Str::startsWith($path, self::CATEGORY_UPLOAD_DIRECTORY.'/')
            || Category::query()->where('image_path', $path)->exists()
        ) {
            return true;
        }

        $uploadRoot = realpath(public_path(self::CATEGORY_UPLOAD_DIRECTORY));
        $imagePath = realpath(public_path($path));

        if ($uploadRoot === false || $imagePath === false || ! is_file($imagePath)) {
            return true;
        }

        $uploadRoot = rtrim($uploadRoot, DIRECTORY_SEPARATOR).DIRECTORY_SEPARATOR;

        if (! Str::startsWith($imagePath, $uploadRoot)) {
            return true;
        }

        return File::delete($imagePath);
    }
}
