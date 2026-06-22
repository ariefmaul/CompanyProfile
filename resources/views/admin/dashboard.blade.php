@extends('layouts.admin')

@section('content')
    <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-5">
        @foreach ($stats as $stat)
            <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="text-sm text-slate-500">{{ $stat['label'] }}</div>
                <div class="mt-2 text-3xl font-semibold text-slate-900">{{ $stat['value'] }}</div>
            </div>
        @endforeach
    </div>

    <div class="mt-6 grid gap-6 xl:grid-cols-2">
        <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="text-lg font-semibold">Quick Actions</h2>
            <div class="mt-4 grid gap-3 sm:grid-cols-2">
                @foreach (config('cms.resources') as $key => $resource)
                    <a href="{{ route('admin.resources.index', $key) }}"
                        class="rounded-2xl border border-slate-200 px-4 py-3 text-sm hover:border-sky-400 hover:text-sky-700">
                        {{ $resource['label'] }}
                    </a>
                @endforeach
            </div>
        </div>

        <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="text-lg font-semibold">CMS Status</h2>
            <p class="mt-3 text-sm text-slate-600">
                All company content is pulled from the database and managed from this panel. Replace text, images,
                products, services, and profile data here.
            </p>
        </div>
    </div>
@endsection
