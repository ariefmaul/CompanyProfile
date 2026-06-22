@php
    use Illuminate\Support\Str;

    $isImageField = fn(string $field) => Str::contains($field, [
        '_path',
        '_image',
        'logo',
        'favicon',
        'thumbnail',
        'photo',
        'og_image',
    ]) && $field !== 'gallery_images';
@endphp

@extends('layouts.admin')

@section('content')
    <div class="mb-6 flex items-center justify-between gap-4">
        <div>
            <h2 class="text-2xl font-semibold text-slate-900">{{ $config['label'] }}</h2>
            <p class="text-sm text-slate-500">{{ $mode === 'edit' ? 'Update existing record' : 'Create a new record' }}</p>
        </div>
        <a href="{{ route('admin.resources.index', $resource) }}"
            class="rounded-xl border border-slate-300 px-4 py-2 text-sm font-medium hover:border-sky-500 hover:text-sky-700">Back</a>
    </div>

    <form method="POST"
        action="{{ $mode === 'edit' ? route('admin.resources.update', [$resource, $item->id]) : route('admin.resources.store', $resource) }}"
        enctype="multipart/form-data" class="space-y-6 rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
        @csrf
        @if ($mode === 'edit')
            @method('PUT')
        @endif

        @if ($errors->any())
            <div class="mb-6 rounded-2xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-700">
                <div class="mb-2 font-semibold">Periksa input berikut:</div>
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="grid gap-5 md:grid-cols-2">
            @foreach ($config['fields'] as $field)
                @continue(in_array($field, ['gallery_images'], true))
                <div class="md:col-span-2">
                    <label class="mb-2 block text-sm font-medium text-slate-700">{{ Str::headline($field) }}</label>

                    @if ($errors->has($field))
                        <p class="mb-3 text-sm font-medium text-rose-600">{{ $errors->first($field) }}</p>
                    @endif

                    @if ($field === 'status')
                        <select name="status" class="w-full rounded-xl border-slate-300 px-4 py-2">
                            <option value="1" @selected((bool) old($field, $item->{$field} ?? true))>Published</option>
                            <option value="0" @selected(!(bool) old($field, $item->{$field} ?? true))>Draft</option>
                        </select>
                    @elseif ($field === 'social_media')
                        <textarea name="{{ $field }}" rows="4" class="w-full rounded-xl border-slate-300 px-4 py-3"
                            placeholder="Instagram|https://...">{{ old($field, is_array($item->{$field} ?? null) ? json_encode($item->{$field}, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) : $item->{$field} ?? '') }}</textarea>
                    @elseif ($field === 'page_key')
                        <input type="text" name="{{ $field }}"
                            value="{{ old($field, $item->{$field} ?? $config['route']) }}"
                            class="w-full rounded-xl border-slate-300 px-4 py-2" readonly>
                    @elseif ($isImageField($field))
                        <input type="file" name="{{ $field }}"
                            class="w-full rounded-xl border border-slate-300 px-4 py-2">
                        @if ($item->{$field} ?? null)
                            <div class="mt-3">
                                <img src="{{ app(\App\Services\CmsService::class)->url($item->{$field}) }}"
                                    class="h-28 rounded-2xl object-cover" alt="{{ $field }}">
                            </div>
                        @endif
                    @elseif (in_array(
                            $field,
                            [
                                'short_description',
                                'full_description',
                                'description',
                                'about_company',
                                'bio',
                                'review',
                                'mission',
                                'vision',
                                'google_maps',
                                'google_maps_embed',
                                'footer_text',
                            ],
                            true))
                        <textarea name="{{ $field }}" rows="5" class="w-full rounded-xl border-slate-300 px-4 py-3">{{ old($field, $item->{$field} ?? '') }}</textarea>
                    @elseif (in_array($field, ['gallery_images'], true))
                        <input type="file" name="{{ $field }}[]" multiple
                            class="w-full rounded-xl border border-slate-300 px-4 py-2">
                        <p class="mt-2 text-xs text-slate-500">Upload one or more images. New uploads will be appended.</p>
                    @elseif (in_array($field, ['features'], true))
                        <textarea name="{{ $field }}" rows="5" class="w-full rounded-xl border-slate-300 px-4 py-3"
                            placeholder="One feature per line">{{ old($field, $item->exists ? $item->features->pluck('feature')->implode("\n") : '') }}</textarea>
                    @elseif (in_array($field, ['sort_order', 'rating'], true))
                        <input type="number" name="{{ $field }}" value="{{ old($field, $item->{$field} ?? 0) }}"
                            class="w-full rounded-xl border-slate-300 px-4 py-2">
                    @elseif ($field === 'slug')
                        <input type="text" name="slug" value="{{ old('slug', $item->slug ?? '') }}"
                            class="w-full rounded-xl border-slate-300 px-4 py-2">
                    @else
                        <input type="text" name="{{ $field }}"
                            value="{{ old($field, data_get($item, $field)) }}"
                            class="w-full rounded-xl border-slate-300 px-4 py-2">
                    @endif
                </div>
            @endforeach
        </div>

        <div class="flex flex-wrap gap-3">
            <button class="rounded-xl bg-sky-600 px-5 py-2.5 font-medium text-white hover:bg-sky-700">Save</button>
            <a href="{{ route('admin.resources.index', $resource) }}"
                class="rounded-xl border border-slate-300 px-5 py-2.5 font-medium text-slate-700 hover:border-slate-400">Cancel</a>
        </div>
    </form>
@endsection
