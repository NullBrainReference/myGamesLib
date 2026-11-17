@extends('layouts.app')

@section('title', !empty($project) ? 'New Post • ' . $project->title : 'Create Blog Post')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 mt-4 mb-12">

    {{-- Top Navigation --}}
    <div class="flex items-center justify-between gap-2 mb-3.5">
        @if(!empty($project))
            <a href="{{ route('projects.view', $project->id) }}"
               class="inline-flex items-center text-xs font-semibold text-gray-500 hover:text-gray-800 transition-colors">
                ← Back to {{ $project->title }}
            </a>
        @else
            <a href="{{ route('blog.index') }}"
               class="inline-flex items-center text-xs font-semibold text-gray-500 hover:text-gray-800 transition-colors">
                ← Back to All Posts
            </a>
        @endif
    </div>

    {{-- Validation Errors --}}
    @if ($errors->any())
        <div class="mb-4 p-3.5 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-xs space-y-1 shadow-sm">
            <div class="font-bold">Please fix the following errors:</div>
            <ul class="list-disc pl-4 space-y-0.5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Image Upload Card --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden mb-4">
        <div class="px-5 py-3 bg-gray-50 border-b border-gray-200 flex items-center justify-between">
            <h5 class="font-bold text-sm text-gray-900">🖼️ Upload Images</h5>
            <span class="text-xs text-gray-500">Max 2MB • Inserts as Markdown</span>
        </div>

        <div class="p-5">
            <form id="tempImageUploadForm" action="{{ route('image.upload-temp') }}" method="POST" enctype="multipart/form-data" class="flex flex-col sm:flex-row sm:items-center gap-2.5">
                @csrf
                <input type="hidden" name="title" value="{{ old('title') }}">
                <input type="hidden" name="content" value="{{ old('content') }}">
                <input type="hidden" name="project_id" value="{{ $project->id ?? old('project_id') }}">

                <input type="file"
                       id="image"
                       name="image"
                       accept="image/*"
                       required
                       class="block w-full text-xs text-gray-600 file:mr-3 file:py-2 file:px-3.5 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 border border-gray-300 rounded-lg bg-white shadow-sm cursor-pointer focus:outline-none focus:border-indigo-500">

                <button type="submit"
                        class="h-9 inline-flex items-center justify-center px-4 text-xs font-semibold text-white bg-indigo-600 rounded-lg hover:bg-indigo-700 transition-colors shadow-sm shrink-0">
                    Upload Image
                </button>
            </form>

            {{-- Staged Pending Images --}}
            @if(session('pending_images'))
                <div class="mt-4 pt-4 border-t border-gray-100">
                    <div class="flex items-center justify-between mb-2.5">
                        <h6 class="text-xs font-bold uppercase tracking-wider text-gray-500">
                            Uploaded Images ({{ count(session('pending_images')) }})
                        </h6>
                        <form action="{{ route('image.clear-temp') }}" method="POST" class="m-0">
                            @csrf
                            <button type="submit" class="text-xs font-semibold text-rose-600 hover:text-rose-800 transition-colors">
                                Clear All
                            </button>
                        </form>
                    </div>

                    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-3">
                        @foreach(session('pending_images') as $index => $imgPath)
                            @php $imgUrl = asset('storage/' . $imgPath); @endphp
                            <div class="bg-gray-50 border border-gray-200 rounded-lg overflow-hidden flex flex-col justify-between p-1.5 shadow-sm">
                                <div class="aspect-video w-full bg-white rounded border border-gray-100 overflow-hidden mb-1.5">
                                    <img src="{{ $imgUrl }}" alt="Preview" class="w-full h-full object-cover">
                                </div>

                                <div class="flex flex-col gap-1">
                                    <button type="button"
                                            onclick="insertMarkdown('![Image]({{ $imgUrl }})')"
                                            class="w-full py-1 px-2 rounded bg-indigo-600 hover:bg-indigo-700 text-white text-[11px] font-semibold transition-colors">
                                        + Insert
                                    </button>

                                    <div class="flex items-center gap-1">
                                        <button type="button"
                                                onclick="copyMarkdown('![Image]({{ $imgUrl }})', this)"
                                                class="flex-1 py-1 px-2 rounded bg-white hover:bg-gray-100 border border-gray-200 text-gray-700 text-[11px] font-medium transition-colors">
                                            Copy
                                        </button>

                                        <form action="{{ route('image.delete-temp', $index) }}" method="POST" class="m-0">
                                            @csrf
                                            <button type="submit"
                                                    title="Remove image"
                                                    class="py-1 px-2 rounded bg-white hover:bg-rose-50 border border-rose-200 text-rose-600 text-[11px] font-medium transition-colors">
                                                ✕
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </div>

    {{-- Main Blog Post Form Card --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="px-5 py-3.5 bg-gray-50 border-b border-gray-200 flex flex-wrap items-center justify-between gap-2">
            <h3 class="font-bold text-base text-gray-900">
                {{ !empty($project) ? '📰 Publish Project Update' : '✍️ Create Blog Post' }}
            </h3>

            @if(!empty($project))
                <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-indigo-50 text-indigo-700 border border-indigo-200">
                    📦 {{ $project->title }}
                </span>
            @endif
        </div>

        <form action="{{ route('blog.store') }}" method="POST" class="p-5 sm:p-6 space-y-4">
            @csrf
            <input type="hidden" name="project_id" value="{{ $project->id ?? old('project_id') }}">

            <div>
                <label for="title" class="block text-xs font-bold uppercase tracking-wider text-gray-600 mb-1.5">
                    Post Title
                </label>
                <input type="text"
                       id="title"
                       name="title"
                       value="{{ old('title') }}"
                       placeholder="Enter an engaging headline..."
                       required
                       class="h-10 w-full rounded-lg border border-gray-300 bg-white px-3.5 text-sm text-gray-900 placeholder-gray-400 shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">
            </div>

            <div>
                <div class="flex items-center justify-between mb-1.5">
                    <label for="content" class="block text-xs font-bold uppercase tracking-wider text-gray-600">
                        Content
                    </label>
                    <span class="text-[11px] text-gray-400">Markdown formatting supported</span>
                </div>
                <textarea id="content"
                          name="content"
                          rows="14"
                          placeholder="Write your content here using Markdown..."
                          required
                          class="w-full rounded-lg border border-gray-300 bg-white p-3.5 text-sm text-gray-900 placeholder-gray-400 shadow-sm leading-relaxed focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">{{ old('content') }}</textarea>
            </div>

            <div class="pt-3 border-t border-gray-100 flex items-center justify-end gap-2.5">
                <a href="{{ !empty($project) ? route('projects.view', $project->id) : route('blog.index') }}"
                   class="h-9 inline-flex items-center justify-center px-4 text-xs font-semibold text-gray-600 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors">
                    Cancel
                </a>
                <button type="submit"
                        class="h-9 inline-flex items-center justify-center px-5 text-xs font-semibold text-white bg-emerald-600 rounded-lg hover:bg-emerald-700 transition-colors shadow-sm">
                    Publish Post
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    // Preserve typed title & content when uploading an image
    document.getElementById('tempImageUploadForm')?.addEventListener('submit', function () {
        const titleVal = document.getElementById('title')?.value ?? '';
        const contentVal = document.getElementById('content')?.value ?? '';
        this.querySelector('input[name="title"]').value = titleVal;
        this.querySelector('input[name="content"]').value = contentVal;
    });

    function copyMarkdown(syntax, btn) {
        navigator.clipboard.writeText(syntax).then(() => {
            const original = btn.textContent;
            btn.textContent = 'Copied!';
            setTimeout(() => btn.textContent = original, 1500);
        });
    }

    function insertMarkdown(syntax) {
        const textarea = document.getElementById('content');
        if (!textarea) return;
        const start = textarea.selectionStart;
        const end = textarea.selectionEnd;
        const text = textarea.value;
        const insertion = (start > 0 && text[start - 1] !== '\n' ? '\n\n' : '') + syntax + '\n';
        textarea.value = text.substring(0, start) + insertion + text.substring(end);
        textarea.focus();
        textarea.selectionStart = textarea.selectionEnd = start + insertion.length;
    }
</script>
@endsection
