<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Portfolio;
use App\Models\PortfolioImage;
use App\Models\Product;
use App\Models\ProductImage;
use App\Services\ImageService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ResourceController extends Controller
{
    public function __construct(protected ImageService $images) {}

    public function index(Request $request, string $resource): View
    {
        $config = $this->config($resource);
        $this->authorizeResourceAccess($config);
        $modelClass = $config['model'];

        $query = $modelClass::query();

        if ($search = trim((string) $request->string('search'))) {
            $query->where(function ($nested) use ($search, $config): void {
                foreach ($config['search'] as $column) {
                    $nested->orWhere($column, 'like', "%{$search}%");
                }
            });
        }

        if ($request->filled('status') && in_array('status', $config['fields'], true)) {
            $query->where('status', $request->boolean('status'));
        }

        if (in_array('sort_order', $config['fields'], true)) {
            $query->orderBy('sort_order')->orderByDesc('id');
        } else {
            $query->latest('id');
        }

        $items = $query->paginate(15)->withQueryString();

        return view('admin.resources.index', [
            'resource' => $resource,
            'config' => $config,
            'items' => $items,
            'search' => $request->string('search')->toString(),
        ]);
    }

    public function create(string $resource): View
    {
        $config = $this->config($resource);
        $this->authorizeResourceAccess($config);

        return view('admin.resources.form', [
            'resource' => $resource,
            'config' => $config,
            'item' => $this->makeModel($config),
            'mode' => 'create',
        ]);
    }

    public function store(Request $request, string $resource): RedirectResponse
    {
        $config = $this->config($resource);
        $this->authorizeResourceAccess($config);
        $item = $this->makeModel($config);

        $this->validatedData($request, $config, $item);
        $this->fillModel($item, $request, $config, true);

        return redirect()->route('admin.resources.index', $resource)->with('success', 'Saved successfully.');
    }

    public function edit(string $resource, int $id): View
    {
        $config = $this->config($resource);
        $this->authorizeResourceAccess($config);
        $item = $this->findModel($config, $id);

        return view('admin.resources.form', [
            'resource' => $resource,
            'config' => $config,
            'item' => $item,
            'mode' => 'edit',
        ]);
    }

    public function update(Request $request, string $resource, int $id): RedirectResponse
    {
        $config = $this->config($resource);
        $this->authorizeResourceAccess($config);
        $item = $this->findModel($config, $id);

        $this->validatedData($request, $config, $item);
        $this->fillModel($item, $request, $config, false);

        return redirect()->route('admin.resources.index', $resource)->with('success', 'Updated successfully.');
    }

    public function destroy(string $resource, int $id): RedirectResponse
    {
        $config = $this->config($resource);
        $this->authorizeResourceAccess($config);
        $item = $this->findModel($config, $id);

        $this->deleteUploads($item, $config);
        $item->delete();

        return back()->with('success', 'Deleted successfully.');
    }

    protected function fillModel(Model $item, Request $request, array $config, bool $creating): void
    {
        $validated = $this->validatedData($request, $config, $item);

        foreach ($config['fields'] as $field) {
            if ($this->isVirtualField($field) || $this->isMultipleFileField($field)) {
                continue;
            }

            if ($this->isSingleFileField($field)) {
                $item->{$field} = $this->images->store($request->file($field), 'cms', $creating ? null : $item->{$field});

                continue;
            }

            if ($field === 'status') {
                $item->{$field} = $request->boolean($field);

                continue;
            }

            if ($field === 'social_media') {
                $item->{$field} = $this->normalizeSocialLinks($validated[$field] ?? $request->input($field));

                continue;
            }

            if ($field === 'page_key' && ! $request->filled('page_key')) {
                $item->{$field} = $config['route'];

                continue;
            }

            if ($field === 'slug' && ! $request->filled('slug')) {
                $source = $request->input('name') ?: $request->input('project_name') ?: $request->input('title');
                if ($source) {
                    $item->{$field} = Str::slug((string) $source);

                    continue;
                }
            }

            if (array_key_exists($field, $validated)) {
                $item->{$field} = $validated[$field];
            }
        }

        if ($item::class === 'App\\Models\\Setting') {
            $item->key = $config['route'];
        }

        if (in_array('sort_order', $config['fields'], true) && ! $request->filled('sort_order')) {
            $item->sort_order = $item->sort_order ?? 0;
        }

        $item->save();

        $this->syncChildren($item, $request, $config);
    }

    protected function validatedData(Request $request, array $config, ?Model $item = null): array
    {
        return $request->validate($this->rulesFor($config, $item));
    }

    protected function rulesFor(array $config, ?Model $item = null): array
    {
        $rules = $config['rules'] ?? [];

        if (($config['route'] ?? null) === 'products') {
            $rules['slug'] = [
                'nullable',
                'string',
                'max:200',
                Rule::unique('products', 'slug')->ignore($item?->getKey()),
            ];
        }

        if (($config['route'] ?? null) === 'portfolios') {
            $rules['slug'] = [
                'nullable',
                'string',
                'max:200',
                Rule::unique('portfolios', 'slug')->ignore($item?->getKey()),
            ];
        }

        if (in_array('gallery_images', $config['fields'], true)) {
            $rules['gallery_images'] = ['nullable', 'array'];
            $rules['gallery_images.*'] = ['image', 'mimes:jpg,jpeg,png,webp,gif', 'max:5120'];
        }

        return $rules;
    }

    protected function syncChildren(Model $item, Request $request, array $config): void
    {
        if ($item instanceof Product) {
            $this->syncFeatures($item, $request->input('features'));
            $this->syncImages($item, $request->file('gallery_images', []), ProductImage::class, 'product_id');
        }

        if ($item instanceof Portfolio) {
            $this->syncImages($item, $request->file('gallery_images', []), PortfolioImage::class, 'portfolio_id');
        }
    }

    protected function syncFeatures(Product $product, mixed $features): void
    {
        $items = is_array($features) ? $features : preg_split('/\r\n|\r|\n/', (string) $features);
        $items = array_values(array_filter(array_map('trim', $items)));

        $product->features()->delete();

        foreach ($items as $index => $feature) {
            $product->features()->create([
                'feature' => $feature,
                'sort_order' => $index,
            ]);
        }
    }

    protected function syncImages(Model $model, array $files, string $relatedClass, string $foreignKey): void
    {
        if (! $files) {
            return;
        }

        $relation = $model->images();
        $relation->delete();

        foreach (array_values($files) as $index => $file) {
            $path = $this->images->store($file, 'cms');
            $relatedClass::create([
                $foreignKey => $model->getKey(),
                'image_path' => $path,
                'sort_order' => $index,
            ]);
        }
    }

    protected function deleteUploads(Model $item, array $config): void
    {
        foreach ($config['fields'] as $field) {
            if ($this->isSingleFileField($field) && $item->{$field}) {
                $this->images->delete($item->{$field});
            }
        }

        if ($item instanceof Product) {
            $item->images->each(fn ($image) => $this->images->delete($image->image_path));
            $item->features()->delete();
            $item->images()->delete();
        }

        if ($item instanceof Portfolio) {
            $item->images->each(fn ($image) => $this->images->delete($image->image_path));
            $item->images()->delete();
        }
    }

    protected function normalizeSocialLinks(mixed $value): ?array
    {
        if (is_array($value)) {
            return $value;
        }

        $value = trim((string) $value);

        if ($value === '') {
            return null;
        }

        $decoded = json_decode($value, true);
        if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
            return $decoded;
        }

        $links = [];
        foreach (preg_split('/\r\n|\r|\n/', $value) as $line) {
            $line = trim($line);
            if ($line === '') {
                continue;
            }

            [$label, $url] = array_pad(array_map('trim', explode('|', $line, 2)), 2, null);
            if ($label && $url) {
                $links[$label] = $url;
            }
        }

        return $links ?: null;
    }

    protected function isSingleFileField(string $field): bool
    {
        return Str::contains($field, ['_path', '_image', 'logo', 'favicon', 'thumbnail', 'photo']) && $field !== 'gallery_images';
    }

    protected function isMultipleFileField(string $field): bool
    {
        return $field === 'gallery_images';
    }

    protected function isVirtualField(string $field): bool
    {
        return in_array($field, ['gallery_images', 'features'], true);
    }

    protected function config(string $resource): array
    {
        $config = config('cms.resources.'.$resource);

        abort_if(! $config, 404);

        return $config;
    }

    protected function authorizeResourceAccess(array $config): void
    {
        $permission = $config['permission'] ?? null;

        abort_if($permission && Gate::denies($permission), 403);
    }

    protected function makeModel(array $config): Model
    {
        $modelClass = $config['model'];
        $model = new $modelClass;

        if ($config['singleton'] ?? false) {
            $existing = $modelClass::query()->first();
            if ($existing) {
                return $existing;
            }
        }

        return $model;
    }

    protected function findModel(array $config, int $id): Model
    {
        $modelClass = $config['model'];

        return $modelClass::query()->findOrFail($id);
    }
}
