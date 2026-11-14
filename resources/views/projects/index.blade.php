@extends('layouts.app')

@section('title', 'Projects Blueprint')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-6">

    {{-- Search, Filter & View Switcher Toolbar --}}
    <div class="mt-4 mb-4 flex flex-col sm:flex-row sm:items-end lg:items-center justify-between gap-2.5">
        <form method="GET" action="{{ route('projects') }}" id="projectFilterForm" class="flex flex-wrap lg:flex-nowrap items-center gap-2 flex-1">
            <input type="text"
                   name="search"
                   value="{{ request('search') }}"
                   placeholder="Search projects by title or tech..."
                   class="h-9 w-full lg:w-72 xl:w-80 rounded-lg border border-gray-300 bg-white px-3.5 text-sm text-gray-900 placeholder-gray-400 shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">

            <select name="sort"
                    onchange="document.getElementById('projectFilterForm').submit();"
                    class="h-9 rounded-lg border border-gray-300 bg-white px-3 text-sm text-gray-700 shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                <option value="latest" {{ request('sort') == 'latest' ? 'selected' : '' }}>Newest</option>
                <option value="alpha" {{ request('sort') == 'alpha' ? 'selected' : '' }}>A–Z</option>
                <option value="oldest" {{ request('sort') == 'oldest' ? 'selected' : '' }}>Oldest</option>
            </select>

            <button type="submit"
                    class="h-9 inline-flex items-center justify-center px-4 text-sm font-medium text-indigo-600 border border-indigo-600 rounded-lg hover:bg-indigo-600 hover:text-white transition-colors shrink-0">
                Filter
            </button>
        </form>

        <div class="flex items-center justify-between sm:justify-end gap-2 shrink-0">
            {{-- View Mode Switcher (Detailed List vs. 8-Column Compact Grid) --}}
            <div class="h-9 inline-flex items-center rounded-lg border border-gray-300 bg-gray-100 p-0.5 shadow-sm" role="group" aria-label="View Switcher">
                <button type="button"
                        id="btn-view-list"
                        onclick="setProjectsView('list')"
                        title="Detailed List View"
                        class="h-full inline-flex items-center gap-1.5 px-2.5 rounded-md text-xs font-medium transition-all bg-white text-indigo-600 shadow-sm">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                    <span>List</span>
                </button>

                <button type="button"
                        id="btn-view-grid"
                        onclick="setProjectsView('grid')"
                        title="Compact 8-Column Grid View"
                        class="h-full inline-flex items-center gap-1.5 px-2.5 rounded-md text-xs font-medium transition-all text-gray-600 hover:text-gray-900">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                    </svg>
                    <span>Cards</span>
                </button>
            </div>

            @auth
                @if (auth()->user()->isAdmin())
                    <a href="{{ route('projects.create') }}"
                       class="h-9 inline-flex items-center justify-center px-3.5 text-sm font-semibold text-white bg-emerald-600 rounded-lg hover:bg-emerald-700 transition-colors shadow-sm shrink-0">
                        + Launch Project Node
                    </a>
                @endif
            @endauth
        </div>
    </div>

    {{-- ========================================================= --}}
    {{-- VIEW 1: SINGLE-COLUMN DETAILED SHOWCASE LIST              --}}
    {{-- ========================================================= --}}
    <div id="projects-view-list" class="flex flex-col gap-2">
        @forelse($projects as $project)
            <a href="{{ route('projects.view', $project->id) }}"
               class="group flex flex-col md:flex-row bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden hover:shadow-md hover:border-indigo-200 transition-all no-underline text-gray-900">

                {{-- Wide Showcase Thumbnail --}}
                <div class="w-full md:w-68 lg:w-72 h-44 md:h-40 shrink-0 bg-gray-100 border-b md:border-b-0 md:border-r border-gray-100 overflow-hidden">
                    @if($project->icon_small)
                        <img src="{{ asset('storage/' . $project->icon_small) }}"
                             alt="{{ $project->title }}"
                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                    @else
                        <div class="w-full h-full flex flex-col items-center justify-center text-gray-400 bg-gray-50">
                            <svg class="w-8 h-8 mb-1 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            <span class="text-xs">No Image</span>
                        </div>
                    @endif
                </div>

                {{-- Markdown Summary & Metadata --}}
                <div class="p-3.5 flex flex-col justify-between flex-1 min-w-0">
                    <div>
                        <div class="flex items-center justify-between gap-3 mb-1">
                            <div class="flex items-center gap-2 min-w-0">
                                <h3 class="font-bold text-base text-gray-900 group-hover:text-indigo-600 transition-colors truncate">
                                    {{ $project->title }}
                                </h3>
                                <span class="shrink-0 px-2 py-0.5 rounded-full text-[11px] font-semibold {{ $project->is_public ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-rose-50 text-rose-700 border border-rose-200' }}">
                                    {{ $project->is_public ? 'Public' : 'Private' }}
                                </span>
                            </div>

                            <span class="hidden sm:inline-flex items-center text-xs font-semibold text-indigo-600 group-hover:translate-x-0.5 transition-transform shrink-0">
                                Open Blueprint →
                            </span>
                        </div>

                        <div class="blog-content text-sm text-gray-600 line-clamp-3 leading-snug [&>p]:mb-1 [&>p:last-child]:mb-0 [&>ul]:list-disc [&>ul]:pl-5 [&>ol]:list-decimal [&>ol]:pl-5 [&>strong]:font-semibold [&>strong]:text-gray-800 [&>code]:bg-gray-100 [&>code]:px-1.5 [&>code]:py-0.5 [&>code]:rounded [&>code]:text-xs">
                            {!! \Illuminate\Support\Str::markdown(\Illuminate\Support\Str::limit($project->content, 340), [
                                'html_input' => 'strip',
                                'allow_unsafe_links' => false,
                            ]) !!}
                        </div>
                    </div>

                    <div class="mt-2.5 pt-2 border-t border-gray-100 flex flex-wrap items-center gap-2.5 text-xs text-gray-500">
                        <span>Lead: <strong class="font-semibold text-gray-700">{{ $project->owners->first()->name ?? 'System' }}</strong></span>
                        <span class="text-gray-300">•</span>
                        <span>{{ $project->participants->count() }} {{ Str::plural('member', $project->participants->count()) }}</span>
                        @if($project->updated_at)
                            <span class="text-gray-300">•</span>
                            <span>Updated {{ $project->updated_at->diffForHumans() }}</span>
                        @endif
                    </div>
                </div>
            </a>
        @empty
            <div class="text-center py-8 bg-white rounded-xl border border-gray-200">
                <p class="text-sm font-semibold text-gray-700">No projects discovered matching filters.</p>
            </div>
        @endforelse
    </div>

    {{-- ========================================================= --}}
    {{-- VIEW 2: 8-COLUMN COMPACT VISUAL CARD GRID                 --}}
    {{-- ========================================================= --}}
    <div id="projects-view-grid" class="hidden grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 xl:grid-cols-8 gap-2">
        @forelse($projects as $project)
            <a href="{{ route('projects.view', $project->id) }}"
               title="{{ $project->title }}"
               class="group flex flex-col h-full bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden hover:shadow-md hover:border-indigo-300 transition text-gray-900 no-underline">

                {{-- Compact Cover Image --}}
                <div class="relative w-full h-28 bg-gray-100 overflow-hidden border-b border-gray-100">
                    @if($project->icon_small)
                        <img src="{{ asset('storage/' . $project->icon_small) }}"
                             alt="{{ $project->title }}"
                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                    @else
                        <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-gray-50 to-gray-100 text-gray-300">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                        </div>
                    @endif

                    {{-- Subtle Corner Visibility Indicator --}}
                    <span class="absolute top-1.5 right-1.5 w-2 h-2 rounded-full ring-2 ring-white {{ $project->is_public ? 'bg-emerald-500' : 'bg-rose-500' }}"
                          title="{{ $project->is_public ? 'Public' : 'Private' }}"></span>
                </div>

                {{-- Compact Title & Micro-Meta --}}
                <div class="p-2 flex flex-col justify-between flex-grow">
                    <h6 class="text-xs font-semibold truncate text-gray-900 group-hover:text-indigo-600 transition mb-0.5">
                        {{ $project->title }}
                    </h6>

                    <div class="flex items-center justify-between text-[11px] text-gray-400">
                        <span class="truncate max-w-[70%]">{{ $project->owners->first()->name ?? 'System' }}</span>
                        <span class="shrink-0 font-medium text-gray-500">👥 {{ $project->participants->count() }}</span>
                    </div>
                </div>
            </a>
        @empty
            <div class="col-span-full text-center py-8 bg-white rounded-xl border border-gray-200">
                <p class="text-sm font-semibold text-gray-700">No projects discovered matching filters.</p>
            </div>
        @endforelse
    </div>

    {{-- Pagination --}}
    <div class="mt-4">
        {{ $projects->withQueryString()->links() }}
    </div>
</div>

<script>
    function setProjectsView(mode) {
        const listEl = document.getElementById('projects-view-list');
        const gridEl = document.getElementById('projects-view-grid');
        const btnList = document.getElementById('btn-view-list');
        const btnGrid = document.getElementById('btn-view-grid');

        const activeClasses = ['bg-white', 'text-indigo-600', 'shadow-sm'];
        const inactiveClasses = ['text-gray-600', 'hover:text-gray-900'];

        if (mode === 'grid') {
            listEl.classList.add('hidden');
            listEl.classList.remove('flex');

            gridEl.classList.remove('hidden');
            gridEl.classList.add('grid');

            btnGrid.classList.add(...activeClasses);
            btnGrid.classList.remove(...inactiveClasses);
            btnList.classList.remove(...activeClasses);
            btnList.classList.add(...inactiveClasses);
        } else {
            gridEl.classList.add('hidden');
            gridEl.classList.remove('grid');

            listEl.classList.remove('hidden');
            listEl.classList.add('flex');

            btnList.classList.add(...activeClasses);
            btnList.classList.remove(...inactiveClasses);
            btnGrid.classList.remove(...activeClasses);
            btnGrid.classList.add(...inactiveClasses);
        }

        try {
            localStorage.setItem('projects_view_mode', mode);
        } catch (e) {}
    }

    (function () {
        try {
            const saved = localStorage.getItem('projects_view_mode');
            if (saved === 'grid') {
                setProjectsView('grid');
            }
        } catch (e) {}
    })();
</script>
@endsection