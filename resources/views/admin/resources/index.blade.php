@php
    use Illuminate\Support\Str;
@endphp

@extends('layouts.admin')

@section('content')
    <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h2 class="text-2xl font-semibold text-slate-900">{{ $config['label'] }}</h2>
            <p class="text-sm text-slate-500">Manage records, media, and ordering from the admin panel.</p>
        </div>
        <a href="{{ route('admin.resources.create', $resource) }}"
            class="inline-flex items-center rounded-xl bg-sky-600 px-4 py-2 font-medium text-white hover:bg-sky-700">Add
            New</a>
    </div>

    <form method="GET" class="mb-6 grid gap-3 rounded-3xl border border-slate-200 bg-white p-4 shadow-sm sm:grid-cols-3">
        <input type="text" name="search" value="{{ $search }}" placeholder="Search..."
            class="rounded-xl border-slate-300 px-4 py-2">
        @if (in_array('status', $config['fields'], true))
            <select name="status" class="rounded-xl border-slate-300 px-4 py-2">
                <option value="">All Status</option>
                <option value="1" @selected(request('status') === '1')>Published</option>
                <option value="0" @selected(request('status') === '0')>Draft</option>
            </select>
        @endif
        <button class="rounded-xl bg-slate-900 px-4 py-2 font-medium text-white">Filter</button>
    </form>

    <div class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
        <table class="min-w-full divide-y divide-slate-200" data-datatable>
            <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">
                <tr>
                    <th class="px-4 py-3">#</th>
                    @foreach ($config['fields'] as $field)
                        @continue(in_array($field, ['sort_order', 'gallery_images', 'features'], true))
                        <th class="px-4 py-3">{{ Str::headline($field) }}</th>
                    @endforeach
                    <th class="px-4 py-3">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 bg-white text-sm">
                @forelse ($items as $item)
                    <tr>
                        <td class="px-4 py-3 text-slate-500">{{ $item->id }}</td>
                        @foreach ($config['fields'] as $field)
                            @continue(in_array($field, ['sort_order', 'gallery_images', 'features'], true))
                            <td class="px-4 py-3">
                                @if (Str::contains($field, ['image', 'logo', 'photo', 'thumbnail', 'favicon', 'og_image']))
                                    @if ($item->{$field})
                                        <img src="{{ asset('storage/' . ltrim($item->{$field}, '/')) }}"
                                            class="h-12 w-12 rounded-xl object-cover" alt="{{ $field }}">
                                    @else
                                        <span class="text-slate-400">—</span>
                                    @endif
                                @elseif ($field === 'status')
                                    <span
                                        class="rounded-full px-3 py-1 text-xs font-medium {{ $item->{$field} ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }}">{{ $item->{$field} ? 'Published' : 'Draft' }}</span>
                                @elseif (is_array($item->{$field} ?? null))
                                    {{ json_encode($item->{$field}) }}
                                @else
                                    {{ Str::limit((string) data_get($item, $field), 90) ?: '—' }}
                                @endif
                            </td>
                        @endforeach
                        <td class="px-4 py-3">
                            <div class="flex flex-wrap gap-2">
                                <a href="{{ route('admin.resources.edit', [$resource, $item->id]) }}"
                                    class="rounded-lg border border-slate-300 px-3 py-1.5 text-xs font-medium hover:border-sky-500 hover:text-sky-700">Edit</a>
                                <form method="POST"
                                    action="{{ route('admin.resources.destroy', [$resource, $item->id]) }}"
                                    data-confirm-delete>
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="rounded-lg border border-rose-300 px-3 py-1.5 text-xs font-medium text-rose-700 hover:bg-rose-50">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="99" class="px-4 py-10 text-center text-slate-500">No records found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">
        {{ $items->links() }}
    </div>
@endsection
