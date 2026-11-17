@extends('layouts.app')

@section('title', $project->title)

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4 mb-12"
     x-data="{
         editorModal: false,
         participantModal: false,
         showDirectory: JSON.parse(localStorage.getItem('project_directory_visible') ?? 'true'),
         toggleDirectory() {
             this.showDirectory = !this.showDirectory;
             localStorage.setItem('project_directory_visible', JSON.stringify(this.showDirectory));
         }
     }">

    {{-- System Flash Messages (Pure Tailwind) --}}
    @if (session('error'))
        <div x-data="{ show: true }" x-show="show"
             class="mb-3 px-4 py-3 rounded-lg bg-rose-50 text-rose-700 text-sm font-medium border border-rose-200 shadow-sm flex items-center justify-between gap-3">
            <span>{{ session('error') }}</span>
            <button type="button" @click="show = false" class="text-rose-400 hover:text-rose-600 text-xs font-bold">✕</button>
        </div>
    @endif
    @if(session('success'))
        <div x-data="{ show: true }" x-show="show"
             class="mb-3 px-4 py-3 rounded-lg bg-emerald-50 text-emerald-700 text-sm font-medium border border-emerald-200 shadow-sm flex items-center justify-between gap-3">
            <span>{{ session('success') }}</span>
            <button type="button" @click="show = false" class="text-emerald-500 hover:text-emerald-700 text-xs font-bold">✕</button>
        </div>
    @endif

    {{-- Top Navigation & Action Bar --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2.5 mb-3.5">
        <a href="{{ route('projects') }}" class="inline-flex items-center text-xs font-semibold text-gray-500 hover:text-gray-800 transition-colors">
            ← Back to Blueprints Repository
        </a>

        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('projects.vacancies', $project->id) }}"
               class="h-8 inline-flex items-center gap-1.5 px-3 text-xs font-semibold text-indigo-700 bg-indigo-50 border border-indigo-200 rounded-lg hover:bg-indigo-100 transition-colors shadow-sm">
                💼 Explore Vacancies ({{ $project->hirePositions()->where('is_open', true)->count() }})
            </a>

            @if($project->comment_id)
                <a href="{{ route('projects.contributions', $project->id) }}"
                   class="h-8 inline-flex items-center gap-1.5 px-3 bg-indigo-50 border border-indigo-200 text-indigo-700 text-xs font-semibold rounded-lg hover:bg-indigo-100 transition-colors shadow-sm">
                    💬 Contributions & Thread Tree →
                </a>
            @endif

            {{-- Fork Project Button for Authenticated Users --}}
            @auth
                @if($project->is_approved)
                    <form action="{{ route('projects.fork', $project->id) }}" method="POST" class="m-0 inline-flex items-center">
                        @csrf
                        <button type="submit"
                                onclick="return confirm('Create a personal workspace copy (fork) of this project?');"
                                class="h-8 inline-flex items-center gap-1.5 px-3 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold rounded-lg shadow-sm transition-colors">
                            🍴 Fork Project
                        </button>
                    </form>
                @endif
            @endauth

            @auth
                @if($project->owners->contains(Auth::id()) || auth()->user()->isAdmin())
                    <a href="{{ route('projects.invite.create', $project->id) }}"
                       class="h-8 inline-flex items-center gap-1.5 px-3 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold rounded-lg shadow-sm transition-colors">
                        ✉️ Invite Team Member
                    </a>
                @endif
            @endauth
        </div>
    </div>

    {{-- Parent Project Attribution Banner (if this project is a fork) --}}
    @if($project->parentProject)
        <div class="mb-3.5 px-3.5 py-2.5 bg-indigo-50 border border-indigo-200 rounded-xl text-xs text-indigo-900 flex flex-wrap items-center justify-between gap-2 shadow-sm">
            <div class="flex items-center gap-2">
                <span class="font-bold">🌿 Forked Workspace:</span>
                <span>Derived from original project</span>
                <a href="{{ route('projects.view', $project->parentProject->id) }}" class="font-bold underline hover:text-indigo-700">
                    {{ $project->parentProject->title }}
                </a>
            </div>
            <span class="text-[10px] uppercase font-bold tracking-wider px-2 py-0.5 bg-indigo-100 text-indigo-700 rounded-md">
                Parent #{{ $project->parentProject->id }}
            </span>
        </div>
    @endif

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">

        {{-- Control Toolbar Row for Workspace Owners --}}
        @auth
            @if($project->owners->contains(Auth::id()))
                <div class="bg-gray-50 border-b border-gray-200 px-5 py-2 flex items-center justify-end gap-2">
                    <a href="{{ route('projects.edit', $project->id) }}"
                       class="h-7 inline-flex items-center gap-1 px-2.5 border border-amber-300 bg-white text-amber-700 hover:bg-amber-50 rounded-md text-xs font-semibold transition-colors no-underline">
                        <span>✏️</span>
                        <span>Edit Properties</span>
                    </a>
                    <form action="{{ route('projects.delete', $project->id) }}"
                          method="POST"
                          class="m-0 inline-flex items-center"
                          onsubmit="return confirm('Purge workspace node permanently?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                class="h-7 inline-flex items-center gap-1 px-2.5 border border-red-300 bg-white text-red-600 hover:bg-red-50 rounded-md text-xs font-semibold transition-colors">
                            <span>🗑️</span>
                            <span>Delete</span>
                        </button>
                    </form>
                </div>
            @endif
        @endauth

        {{-- Header Core Banner --}}
        <div class="p-5 border-b border-gray-200 bg-white flex flex-col sm:flex-row items-center gap-4 text-center sm:text-left">
            <div class="shrink-0">
                @if($project->icon_big)
                    <img src="{{ asset('storage/' . $project->icon_big) }}" alt="{{ $project->title }}" class="w-16 h-16 sm:w-20 sm:h-20 rounded-xl shadow-sm border border-gray-200 object-cover">
                @else
                    <div class="w-16 h-16 sm:w-20 sm:h-20 rounded-xl shadow-sm border border-gray-200 bg-indigo-50 flex items-center justify-center text-indigo-600 text-3xl">
                        📦
                    </div>
                @endif
            </div>

            <div class="grow min-w-0">
                <div class="flex flex-wrap items-center justify-center sm:justify-start gap-2 mb-1.5">
                    <h2 class="text-xl font-bold text-gray-900 truncate">{{ $project->title }}</h2>

                    <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $project->is_public ? 'bg-emerald-100 text-emerald-800' : 'bg-rose-100 text-rose-800' }}">
                        {{ $project->is_public ? 'Public' : 'Private' }}
                    </span>

                    @if($project->is_approved)
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-blue-100 text-blue-800">
                            ✓ Approved
                        </span>
                    @else
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-amber-100 text-amber-800">
                            ⏳ In Review
                        </span>
                    @endif

                    @if($project->forks->count() > 0)
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-purple-100 text-purple-800">
                            🍴 {{ $project->forks->count() }} {{ Str::plural('Fork', $project->forks->count()) }}
                        </span>
                    @endif
                </div>

                {{-- Anchored Metadata Line --}}
                <div class="flex flex-wrap items-center justify-center sm:justify-start gap-2 text-xs text-gray-500">
                    <span class="font-mono text-[11px] font-medium bg-gray-100 text-gray-600 px-2 py-0.5 rounded">
                        Node #{{ $project->id }}
                    </span>
                    <span class="text-gray-300">•</span>
                    <span>Created {{ $project->created_at->format('M d, Y') }}</span>
                    @if($project->updated_at && $project->updated_at->ne($project->created_at))
                        <span class="text-gray-300">•</span>
                        <span>Updated {{ $project->updated_at->diffForHumans() }}</span>
                    @endif
                </div>
            </div>
        </div>

        {{-- Split Operational Grid (75% Briefing / 25% Collapsible Directory) --}}
        <div class="p-5 sm:p-6 grid grid-cols-1 gap-6"
             :class="showDirectory ? 'lg:grid-cols-12' : 'lg:grid-cols-1'">

            {{-- Left Side: Briefing Text + Mechanics --}}
            <div class="space-y-6 min-w-0"
                 :class="showDirectory ? 'lg:col-span-9 lg:border-r lg:border-gray-100 lg:pr-6' : 'lg:col-span-1'">
                <div>
                    <div class="flex items-center justify-between gap-2 mb-3">
                        <h5 class="font-bold text-sm text-gray-900 flex items-center gap-2">
                            📄 Operational Briefing
                        </h5>

                        {{-- Compact Re-open Trigger (Visible only when Directory is hidden) --}}
                        <button type="button"
                                x-show="!showDirectory"
                                x-cloak
                                @click="toggleDirectory()"
                                class="px-2 py-0.5 rounded border border-indigo-200 bg-indigo-50/70 hover:bg-indigo-100 text-indigo-600 text-[11px] font-medium transition-colors shrink-0">
                            Show info
                        </button>
                    </div>

                    <div class="text-gray-700 text-sm leading-relaxed space-y-3 prose max-w-none [&>ul]:list-disc [&>ul]:pl-5 [&>ol]:list-decimal [&>ol]:pl-5 [&>h1]:text-lg [&>h1]:font-bold [&>h2]:text-base [&>h2]:font-bold [&>h3]:text-sm [&>h3]:font-bold [&>code]:bg-gray-100 [&>code]:px-1.5 [&>code]:py-0.5 [&>code]:rounded [&>pre]:bg-gray-900 [&>pre]:text-gray-100 [&>pre]:p-3 [&>pre]:rounded-lg [&>pre]:overflow-x-auto">
                        {!! Parsedown::instance()->text($project->content) !!}
                    </div>
                </div>

                <div class="pt-5 border-t border-gray-100">
                    <h5 class="font-bold text-sm text-gray-900 mb-3 flex items-center gap-2">
                        ⚙️ Project Mechanics
                    </h5>
                    @if($project->mechanics && $project->mechanics->count() > 0)
                        <div class="flex flex-wrap gap-2">
                            @foreach($project->mechanics as $mechanic)
                                <span class="inline-flex items-center px-3 py-1 rounded-md text-xs font-medium bg-cyan-50 text-cyan-800 border border-cyan-200">
                                    ⚙️ {{ $mechanic->title ?? $mechanic->name }}
                                </span>
                            @endforeach
                        </div>
                    @else
                        <p class="text-xs text-gray-400 italic">No game mechanics linked to this project yet.</p>
                    @endif
                </div>
            </div>

            {{-- Right Side: Compact Collapsible Access Directory (25% width) --}}
            <div x-show="showDirectory"
                 x-transition:enter="transition ease-out duration-150"
                 x-transition:enter-start="opacity-0"
                 x-transition:enter-end="opacity-100"
                 class="lg:col-span-3 space-y-4 pt-5 lg:pt-0 border-t lg:border-t-0 border-gray-100 min-w-0">

                <div class="border-b border-gray-100 pb-2 flex items-center justify-between gap-2">
                    <h5 class="font-bold text-xs uppercase tracking-wider text-gray-700 truncate">🛡️ Access Directory</h5>
                    <button type="button"
                            @click="toggleDirectory()"
                            class="px-2 py-0.5 rounded border border-gray-200 bg-gray-50 hover:bg-gray-100 text-gray-500 hover:text-gray-800 text-[11px] font-medium transition-colors shrink-0">
                        Hide
                    </button>
                </div>

                {{-- Workspace Owners --}}
                <div>
                    <h6 class="text-[11px] font-bold uppercase tracking-wider text-gray-400 mb-1.5">Leads / Owners</h6>
                    <div class="space-y-1.5">
                        @foreach($project->owners as $owner)
                            <div class="text-xs font-semibold text-gray-800 flex items-center gap-1.5 truncate" title="{{ $owner->name }}">
                                <span class="text-amber-500 shrink-0">👑</span>
                                <span class="truncate">{{ $owner->name }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- Workspace Editors --}}
                <div>
                    <div class="flex justify-between items-center mb-1.5 gap-2">
                        <h6 class="text-[11px] font-bold uppercase tracking-wider text-gray-400">Editors</h6>
                        @if(Auth::check() && $project->owners->contains(Auth::id()))
                            <button type="button" @click="editorModal = true" class="px-2 py-0.5 rounded-full border border-indigo-200 text-indigo-600 text-[10px] font-semibold hover:bg-indigo-50 transition-colors shrink-0">
                                ⚙️ Manage
                            </button>
                        @endif
                    </div>
                    <div class="space-y-1">
                        @forelse($project->editors as $editor)
                            <div class="text-xs text-gray-700 flex items-center gap-1.5 truncate" title="{{ $editor->name }}">
                                <span class="text-sky-500 shrink-0">✏️</span>
                                <span class="truncate">{{ $editor->name }}</span>
                            </div>
                        @empty
                            <div class="text-xs text-gray-400 italic">No assigned editors.</div>
                        @endforelse
                    </div>
                </div>

                {{-- Workspace Participants --}}
                <div>
                    <div class="flex justify-between items-center mb-1.5 gap-2">
                        <h6 class="text-[11px] font-bold uppercase tracking-wider text-gray-400">Participants ({{ $project->participants->count() }})</h6>
                        @if(Auth::check() && $project->owners->contains(Auth::id()))
                            <button type="button" @click="participantModal = true" class="px-2 py-0.5 rounded-full border border-indigo-200 text-indigo-600 text-[10px] font-semibold hover:bg-indigo-50 transition-colors shrink-0">
                                ⚙️ Manage
                            </button>
                        @endif
                    </div>
                    <div class="space-y-1 max-h-48 overflow-y-auto">
                        @forelse($project->participants as $participant)
                            <div class="text-xs text-gray-600 flex items-center gap-1.5 truncate" title="{{ $participant->name }}">
                                <span class="text-gray-400 shrink-0">👤</span>
                                <span class="truncate">{{ $participant->name }}</span>
                            </div>
                        @empty
                            <div class="text-xs text-gray-400 italic">No participants yet.</div>
                        @endforelse
                    </div>
                </div>

                {{-- Derived Forks Directory (if child forks exist) --}}
                @if($project->forks->count() > 0)
                    <div class="pt-3 border-t border-gray-100">
                        <h6 class="text-[11px] font-bold uppercase tracking-wider text-gray-400 mb-1.5">
                            🍴 Derived Forks ({{ $project->forks->count() }})
                        </h6>
                        <div class="space-y-1.5 max-h-40 overflow-y-auto">
                            @foreach($project->forks as $fork)
                                <a href="{{ route('projects.view', $fork->id) }}" class="block p-2 bg-gray-50 rounded-lg hover:bg-indigo-50 border border-gray-100 hover:border-indigo-200 transition-colors">
                                    <span class="text-xs font-bold text-gray-800 block truncate">{{ $fork->title }}</span>
                                    <span class="text-[10px] text-gray-400 block truncate">Owner: {{ $fork->owners->pluck('name')->join(', ') }}</span>
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif

            </div>
        </div>
    </div>

    {{-- ========================================================= --}}
    {{-- PROJECT POSTS & DEVLOGS SECTION                           --}}
    {{-- ========================================================= --}}
    @if($project->is_approved)
    <section id="project-posts" class="mt-5 bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="px-5 py-3.5 bg-gray-50 border-b border-gray-200 flex items-center justify-between gap-3">
            <div class="flex items-center gap-2">
                <h3 class="font-bold text-sm text-gray-900">📰 Project Posts & Updates</h3>
                <span class="px-2 py-0.5 rounded-full text-[11px] font-semibold bg-gray-200/70 text-gray-700">
                    {{ $projectBlogs->total() }}
                </span>
            </div>

            @if(Auth::check() && $project->canManagePosts(Auth::user()))
                <a href="{{ route('blog.create', ['project_id' => $project->id]) }}"
                   class="h-7 inline-flex items-center gap-1 px-3 text-xs font-semibold text-white bg-emerald-600 rounded-lg hover:bg-emerald-700 transition-colors shadow-sm shrink-0 no-underline">
                    + New Post
                </a>
            @endif
        </div>

        <div class="divide-y divide-gray-100">
            @forelse($projectBlogs as $blog)
                <article class="group relative p-4 sm:px-5 hover:bg-gray-50/80 transition-colors">
                    <div class="flex items-start justify-between gap-3 mb-1">
                        <h4 class="font-bold text-sm sm:text-base text-gray-900 group-hover:text-indigo-600 transition-colors">
                            <a href="{{ route('blog.view', $blog->id) }}"
                               class="no-underline text-inherit after:absolute after:inset-0">
                                {{ $blog->title }}
                            </a>
                        </h4>

                        <span class="hidden sm:inline-flex items-center text-xs font-semibold text-indigo-600 group-hover:translate-x-0.5 transition-transform shrink-0 mt-0.5">
                            Read Post →
                        </span>
                    </div>

                    <div class="blog-content text-xs sm:text-sm text-gray-600 line-clamp-2 leading-snug [&>p]:mb-1 [&>p:last-child]:mb-0 [&>ul]:list-disc [&>ul]:pl-5 [&>ol]:list-decimal [&>ol]:pl-5 [&>strong]:font-semibold [&>strong]:text-gray-800 [&>code]:bg-gray-100 [&>code]:px-1 [&>code]:rounded">
                        {!! \Illuminate\Support\Str::markdown(\Illuminate\Support\Str::limit($blog->content, 260), [
                            'html_input' => 'strip',
                            'allow_unsafe_links' => false,
                        ]) !!}
                    </div>

                    <div class="mt-2 flex flex-wrap items-center gap-2 text-xs text-gray-400">
                        <span>
                            By
                            <a href="{{ route('profile.view', ['id' => $blog->user->id]) }}"
                               class="relative z-10 font-semibold text-gray-600 hover:text-indigo-600 hover:underline">
                                {{ $blog->user->name }}
                            </a>
                        </span>
                        <span>•</span>
                        <span>{{ $blog->created_at->diffForHumans() }}</span>
                    </div>
                </article>
            @empty
                <div class="p-8 text-center">
                    <p class="text-xs sm:text-sm text-gray-500">No project updates have been published yet.</p>
                </div>
            @endforelse
        </div>

        @if($projectBlogs->hasPages())
            <div class="px-5 py-3 bg-gray-50 border-t border-gray-100">
                {{ $projectBlogs->fragment('project-posts')->withQueryString()->links() }}
            </div>
        @endif
    </section>
    @endif

    {{-- MANAGE EDITORS MODAL --}}
    @if(Auth::check() && $project->owners->contains(Auth::id()))
    <div x-show="editorModal" class="fixed inset-0 z-50 overflow-y-auto bg-black/40 flex items-center justify-center p-4" x-cloak>
        <div @click.away="editorModal = false" class="bg-white rounded-xl shadow-xl max-w-md w-full p-5 space-y-3">
            <div class="flex justify-between items-center border-b border-gray-100 pb-2.5">
                <h3 class="font-bold text-gray-900 text-sm">✏️ Manage Project Editors</h3>
                <button type="button" @click="editorModal = false" class="text-gray-400 hover:text-gray-600 text-sm">✕</button>
            </div>

            <input type="text" id="editorSearchInput" placeholder="Filter users..."
                   class="w-full rounded-lg border border-gray-300 px-3 py-1.5 text-xs text-gray-900 focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">

            <div class="space-y-2 max-h-80 overflow-y-auto">
                @foreach($allUsers as $user)
                    @php $hasRole = $project->editors->contains($user->id); @endphp
                    <div class="editor-item-row flex items-center justify-between p-2 bg-gray-50 rounded-lg" data-name="{{ strtolower($user->name . ' ' . $user->email) }}">
                        <div class="min-w-0 pr-2">
                            <span class="text-xs font-bold text-gray-800 block truncate">{{ $user->name }}</span>
                            <span class="text-[10px] text-gray-400 block truncate">{{ $user->email }}</span>
                        </div>
                        @if($hasRole)
                            <form action="{{ route('projects.editors.detach', ['project' => $project->id, 'user' => $user->id]) }}" method="POST" class="m-0 shrink-0">
                                @csrf @method('DELETE')
                                <button type="submit" class="px-2.5 py-1 bg-red-600 text-white rounded-full text-xs font-semibold hover:bg-red-700 transition-colors">Remove</button>
                            </form>
                        @else
                            <form action="{{ route('projects.editors.attach', $project->id) }}" method="POST" class="m-0 shrink-0">
                                @csrf
                                <input type="hidden" name="user_id" value="{{ $user->id }}">
                                <button type="submit" class="px-2.5 py-1 border border-emerald-600 text-emerald-600 rounded-full text-xs font-semibold hover:bg-emerald-50 transition-colors">Add</button>
                            </form>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- MANAGE PARTICIPANTS MODAL --}}
    <div x-show="participantModal" class="fixed inset-0 z-50 overflow-y-auto bg-black/40 flex items-center justify-center p-4" x-cloak>
        <div @click.away="participantModal = false" class="bg-white rounded-xl shadow-xl max-w-md w-full p-5 space-y-3">
            <div class="flex justify-between items-center border-b border-gray-100 pb-2.5">
                <h3 class="font-bold text-gray-900 text-sm">👥 Manage Project Participants</h3>
                <button type="button" @click="participantModal = false" class="text-gray-400 hover:text-gray-600 text-sm">✕</button>
            </div>

            <input type="text" id="participantSearchInput" placeholder="Filter users..."
                   class="w-full rounded-lg border border-gray-300 px-3 py-1.5 text-xs text-gray-900 focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500">

            <div class="space-y-2 max-h-80 overflow-y-auto">
                @foreach($allUsers as $user)
                    @php $hasRole = $project->participants->contains($user->id); @endphp
                    <div class="participant-item-row flex items-center justify-between p-2 bg-gray-50 rounded-lg" data-name="{{ strtolower($user->name . ' ' . $user->email) }}">
                        <div class="min-w-0 pr-2">
                            <span class="text-xs font-bold text-gray-800 block truncate">{{ $user->name }}</span>
                            <span class="text-[10px] text-gray-400 block truncate">{{ $user->email }}</span>
                        </div>
                        @if($hasRole)
                            <form action="{{ route('projects.participants.detach', ['project' => $project->id, 'user' => $user->id]) }}" method="POST" class="m-0 shrink-0">
                                @csrf @method('DELETE')
                                <button type="submit" class="px-2.5 py-1 bg-red-600 text-white rounded-full text-xs font-semibold hover:bg-red-700 transition-colors">Remove</button>
                            </form>
                        @else
                            <form action="{{ route('projects.participants.attach', $project->id) }}" method="POST" class="m-0 shrink-0">
                                @csrf
                                <input type="hidden" name="user_id" value="{{ $user->id }}">
                                <button type="submit" class="px-2.5 py-1 border border-emerald-600 text-emerald-600 rounded-full text-xs font-semibold hover:bg-emerald-50 transition-colors">Add</button>
                            </form>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    </div>
    @endif
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const editorSearch = document.getElementById('editorSearchInput');
    const editorRows = document.querySelectorAll('.editor-item-row');

    editorSearch?.addEventListener('input', function() {
        const query = this.value.toLowerCase().trim();
        editorRows.forEach(row => {
            const name = row.getAttribute('data-name');
            row.style.setProperty('display', (!query || name.includes(query)) ? '' : 'none', 'important');
        });
    });

    const participantSearch = document.getElementById('participantSearchInput');
    const participantRows = document.querySelectorAll('.participant-item-row');

    participantSearch?.addEventListener('input', function() {
        const query = this.value.toLowerCase().trim();
        participantRows.forEach(row => {
            const name = row.getAttribute('data-name');
            row.style.setProperty('display', (!query || name.includes(query)) ? '' : 'none', 'important');
        });
    });
});
</script>
@endsection
