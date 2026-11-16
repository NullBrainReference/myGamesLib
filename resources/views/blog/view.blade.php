@extends('layouts.app')

@section('title', $blog->title)

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 mt-4 mb-12">

    <x-callback-message />

    {{-- Top Navigation & Owner Action Bar --}}
    <div class="flex flex-wrap items-center justify-between gap-2.5 mb-3.5">
        <a href="{{ route('blog.index') }}"
           class="inline-flex items-center text-xs font-semibold text-gray-500 hover:text-gray-800 transition-colors">
            ← Back to All Posts
        </a>

        @if(auth()->check() && (auth()->id() === $blog->user_id || auth()->user()->isAdmin()))
            <div class="flex items-center gap-2">
                <a href="{{ route('blog.edit', $blog->id) }}"
                   class="h-7 inline-flex items-center gap-1 px-2.5 border border-amber-300 bg-white text-amber-700 hover:bg-amber-50 rounded-md text-xs font-semibold transition-colors no-underline">
                    <span>✏️</span>
                    <span>Edit</span>
                </a>
                <a href="{{ route('blog.confirm-delete', $blog->id) }}"
                   class="h-7 inline-flex items-center gap-1 px-2.5 border border-red-300 bg-white text-red-600 hover:bg-red-50 rounded-md text-xs font-semibold transition-colors no-underline">
                    <span>🗑️</span>
                    <span>Delete</span>
                </a>
            </div>
        @endif
    </div>

    {{-- Main Post Card --}}
    <article class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">

        {{-- Post Header --}}
        <header class="p-5 sm:p-6 border-b border-gray-200 bg-white">
            <h1 class="text-xl sm:text-2xl font-bold text-gray-900 mb-2 leading-snug">
                {{ $blog->title }}
            </h1>

            <div class="flex flex-wrap items-center gap-2 text-xs text-gray-500">
                <span>
                    By
                    <a href="{{ route('profile.view', ['id' => $blog->user->id]) }}"
                       class="font-semibold text-gray-800 hover:text-indigo-600 hover:underline">
                        {{ $blog->user->name }}
                    </a>
                </span>
                <span class="text-gray-300">•</span>
                <span>Posted {{ $blog->created_at->diffForHumans() }}</span>
                @if($blog->updated_at && $blog->updated_at->ne($blog->created_at))
                    <span class="text-gray-300">•</span>
                    <span>Updated {{ $blog->updated_at->diffForHumans() }}</span>
                @endif
            </div>
        </header>

        {{-- Markdown Body --}}
        <div class="p-5 sm:p-6">
            <div class="blog-content text-sm sm:text-base text-gray-700 leading-relaxed space-y-3.5 max-w-none
                        [&>h1]:text-xl [&>h1]:font-bold [&>h1]:text-gray-900 [&>h1]:mt-5 [&>h1]:mb-2
                        [&>h2]:text-lg [&>h2]:font-bold [&>h2]:text-gray-900 [&>h2]:mt-4 [&>h2]:mb-2
                        [&>h3]:text-base [&>h3]:font-bold [&>h3]:text-gray-900 [&>h3]:mt-3 [&>h3]:mb-1.5
                        [&>ul]:list-disc [&>ul]:pl-5 [&>ul]:space-y-1
                        [&>ol]:list-decimal [&>ol]:pl-5 [&>ol]:space-y-1
                        [&>blockquote]:border-l-4 [&>blockquote]:border-indigo-200 [&>blockquote]:pl-4 [&>blockquote]:italic [&>blockquote]:text-gray-600
                        [&_a]:text-indigo-600 [&_a]:underline hover:[&_a]:text-indigo-800
                        [&>code]:bg-gray-100 [&>code]:text-gray-800 [&>code]:px-1.5 [&>code]:py-0.5 [&>code]:rounded [&>code]:text-xs
                        [&>pre]:bg-gray-900 [&>pre]:text-gray-100 [&>pre]:p-3.5 [&>pre]:rounded-lg [&>pre]:overflow-x-auto [&>pre]:text-xs
                        [&_img]:max-w-full [&_img]:h-auto [&_img]:block [&_img]:my-4 [&_img]:mx-auto [&_img]:rounded-lg [&_img]:shadow-sm">
                {!! \Illuminate\Support\Str::markdown($blog->content) !!}
            </div>
        </div>
    </article>

    {{-- Comments Section --}}
    <div class="mt-5">
        <x-comment-section
            :object="$blog"
            type="blog"
            :comments="$comments"
            :can-create-project="$canCreateProject" />
    </div>

</div>
@endsection