@extends('layouts.app')

@section('title', 'Blog Posts')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-6">

    <div class="mt-4">
        <x-callback-message />
    </div>

    {{-- Search & Create Toolbar --}}
    <div class="mt-4 mb-3.5 flex flex-col sm:flex-row sm:items-center justify-between gap-2.5">
        <form method="GET" action="{{ route('blog.index') }}" class="flex items-center gap-2 flex-1 max-w-xl">
            <input type="text"
                   name="search"
                   value="{{ request('search') }}"
                   placeholder="Search blogs by title..."
                   class="h-9 w-full rounded-lg border border-gray-300 bg-white px-3.5 text-sm text-gray-900 placeholder-gray-400 shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">

            <button type="submit"
                    class="h-9 inline-flex items-center justify-center px-4 text-sm font-medium text-indigo-600 border border-indigo-600 rounded-lg hover:bg-indigo-600 hover:text-white transition-colors shrink-0">
                Search
            </button>
        </form>

        @auth
            <a href="{{ route('blog.create') }}"
               class="h-9 inline-flex items-center justify-center px-3.5 text-sm font-semibold text-white bg-emerald-600 rounded-lg hover:bg-emerald-700 transition-colors shadow-sm shrink-0">
                + Create Post
            </a>
        @endauth
    </div>

    {{-- Section Header --}}
    <div class="flex items-center justify-between mb-2.5">
        <h3 class="text-base font-bold text-gray-900">📚 All Posts</h3>
        @if(method_exists($blogs, 'total'))
            <span class="text-xs text-gray-500">{{ $blogs->total() }} {{ Str::plural('post', $blogs->total()) }}</span>
        @endif
    </div>

    {{-- Single-Column Post List --}}
    <div class="flex flex-col gap-2">
        @forelse($blogs as $blog)
            <article class="group relative bg-white rounded-xl border border-gray-200 shadow-sm p-4 hover:shadow-md hover:border-indigo-200 transition-all">
                <div class="flex items-start justify-between gap-3 mb-1">
                    <h4 class="font-bold text-base sm:text-lg text-gray-900 group-hover:text-indigo-600 transition-colors">
                        <a href="{{ route('blog.view', $blog->id) }}"
                           class="no-underline text-inherit after:absolute after:inset-0">
                            {{ $blog->title }}
                        </a>
                    </h4>

                    <span class="hidden sm:inline-flex items-center text-xs font-semibold text-indigo-600 group-hover:translate-x-0.5 transition-transform shrink-0 mt-1">
                        Read Post →
                    </span>
                </div>

                {{-- Markdown Excerpt --}}
                <div class="blog-content text-sm text-gray-600 line-clamp-3 leading-snug [&>p]:mb-1 [&>p:last-child]:mb-0 [&>ul]:list-disc [&>ul]:pl-5 [&>ol]:list-decimal [&>ol]:pl-5 [&>strong]:font-semibold [&>strong]:text-gray-800 [&>code]:bg-gray-100 [&>code]:px-1.5 [&>code]:py-0.5 [&>code]:rounded [&>code]:text-xs">
                    {!! \Illuminate\Support\Str::markdown(\Illuminate\Support\Str::limit($blog->content, 320), [
                        'html_input' => 'strip',
                        'allow_unsafe_links' => false,
                    ]) !!}
                </div>

                {{-- Author & Timestamp Footer --}}
                <div class="mt-2.5 pt-2 border-t border-gray-100 flex flex-wrap items-center gap-2 text-xs text-gray-500">
                    <span>
                        By
                        <a href="{{ route('profile.view', ['id' => $blog->user->id]) }}"
                           class="relative z-10 font-semibold text-gray-700 hover:text-indigo-600 hover:underline">
                            {{ $blog->user->name }}
                        </a>
                    </span>
                    <span class="text-gray-300">•</span>
                    <span>{{ $blog->created_at->diffForHumans() }}</span>
                </div>
            </article>
        @empty
            <div class="text-center py-10 bg-white rounded-xl border border-gray-200">
                <p class="text-sm font-semibold text-gray-700">No blog posts yet ✍️</p>
            </div>
        @endforelse
    </div>

    {{-- Tailwind Pagination --}}
    <div class="mt-4">
        {{ $blogs->withQueryString()->links() }}
    </div>
</div>
@endsection