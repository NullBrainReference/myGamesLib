@extends('layouts.app')

@section('title', 'MyGamesLib — Open Game Pre-Production')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-16">
    <x-callback-message />

    {{-- 1. Hero Section --}}
    <section class="relative overflow-hidden rounded-2xl border border-gray-200 bg-gradient-to-br from-white via-indigo-50/40 to-emerald-50/40 p-6 sm:p-10 lg:p-12 shadow-sm">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
            {{-- Left Column: Value Prop & CTAs --}}
            <div class="lg:col-span-7 space-y-5">
                <span class="inline-flex items-center gap-2 rounded-full bg-indigo-50 border border-indigo-100 px-3 py-1 text-xs font-semibold text-indigo-700">
                    Open Game Pre-Production & Indie Concepts
                </span>

                <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold tracking-tight text-gray-900 leading-tight">
                    Validate your game idea before coding and build a team around your concept
                </h1>

                <p class="text-base sm:text-lg text-gray-600 max-w-2xl leading-relaxed">
                    Collect reference games and mechanics, structure your project blueprint, gather community feedback, and recruit teammates for specific roles.
                </p>

                <div class="flex flex-wrap items-center gap-3 pt-2">
                    @auth
                        <a href="{{ route('projects.create') }}"
                           class="inline-flex items-center justify-center px-5 py-3 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold shadow-sm transition no-underline">
                            + Create Project
                        </a>
                    @else
                        <button type="button"
                                data-auth-modal="project"
                                class="inline-flex items-center justify-center px-5 py-3 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold shadow-sm transition cursor-pointer">
                            + Create Project
                        </button>
                    @endauth

                    <a href="#explore"
                       class="inline-flex items-center justify-center px-5 py-3 rounded-lg bg-white hover:bg-gray-50 text-gray-800 border border-gray-300 text-sm font-semibold transition no-underline">
                        Explore Projects & Catalog
                    </a>
                </div>

                <p class="text-xs text-gray-500">
                    Browse the catalog, mechanics, and discussions freely. You only need an account to claim project ownership or save your personal list.
                </p>
            </div>

            {{-- Right Column: Live Featured Concept --}}
            <div class="lg:col-span-5">
                <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-5 sm:p-6 space-y-4">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold uppercase tracking-wider text-indigo-600">
                            Live Concept
                        </span>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-emerald-50 text-emerald-700">
                            Open Pre-Production
                        </span>
                    </div>

                    @if(!empty($currentProject))
                        <div>
                            <h2 class="text-lg font-bold text-gray-900 mb-1.5">{{ $currentProject->title }}</h2>
                            <p class="text-sm text-gray-600 line-clamp-3">
                                {{ Str::limit(strip_tags($currentProject->content), 150) }}
                            </p>
                        </div>

                        <div class="pt-3 border-t border-gray-100 flex items-center justify-between gap-3">
                            <a href="{{ route('projects.view', $currentProject->id) }}"
                               class="text-xs font-semibold text-indigo-600 hover:text-indigo-800 transition no-underline">
                                View Blueprint →
                            </a>
                            <a href="{{ route('projects.vacancies', $currentProject->id) }}"
                               class="text-xs font-medium text-gray-500 hover:text-gray-800 transition no-underline">
                                Open Roles
                            </a>
                        </div>
                    @else
                        <div>
                            <h2 class="text-lg font-bold text-gray-900 mb-1.5">Your Next Blueprint</h2>
                            <p class="text-sm text-gray-600">
                                Outline your core loop, link reference mechanics, and open roles for programmers, artists, and designers.
                            </p>
                        </div>
                        <div class="pt-3 border-t border-gray-100 flex items-center justify-between text-xs text-gray-500">
                            <span>⚙️ Mechanics • 💬 Threads • 👥 Roles</span>
                            <a href="{{ route('projects') }}" class="font-semibold text-indigo-600 hover:underline no-underline">
                                All Projects →
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>

    {{-- 2. How It Works (3 Steps) --}}
    <section>
        <div class="mb-6">
            <h2 class="text-2xl font-bold text-gray-900">From idea and references to a live project and team</h2>
            <p class="text-sm text-gray-500 mt-1">Three clear steps to test your concept before committing to full production.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6">
                <span class="inline-flex items-center justify-center w-9 h-9 rounded-lg bg-indigo-50 text-indigo-700 font-bold text-sm mb-4">
                    01
                </span>
                <h3 class="text-base font-bold text-gray-900 mb-2">Build your reference & mechanics base</h3>
                <p class="text-sm text-gray-600 leading-relaxed">
                    Explore games in the catalog and the mechanics repository to ground your design in proven solutions instead of guesswork.
                </p>
            </div>

            <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6">
                <span class="inline-flex items-center justify-center w-9 h-9 rounded-lg bg-cyan-50 text-cyan-700 font-bold text-sm mb-4">
                    02
                </span>
                <h3 class="text-base font-bold text-gray-900 mb-2">Shape the concept & validate it</h3>
                <p class="text-sm text-gray-600 leading-relaxed">
                    Set up a project workspace, document your vision, gather feedback in forum threads, and pass community voting.
                </p>
            </div>

            <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6">
                <span class="inline-flex items-center justify-center w-9 h-9 rounded-lg bg-emerald-50 text-emerald-700 font-bold text-sm mb-4">
                    03
                </span>
                <h3 class="text-base font-bold text-gray-900 mb-2">Recruit your team by role</h3>
                <p class="text-sm text-gray-600 leading-relaxed">
                    Post vacancies with required skills and bring in contributors who genuinely connect with your concept.
                </p>
            </div>
        </div>
    </section>

    {{-- 3. Live Community Showcase --}}
    <div id="explore" class="space-y-12 scroll-mt-6">
        {{-- 3.1 Latest Games Grid --}}
        <section>
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-2 mb-4">
                <div>
                    <h2 class="text-xl font-bold text-gray-900">🎮 New & Updated Games</h2>
                    <p class="text-xs text-gray-500 mt-0.5">
                        Keep track of inspiration titles and build your personal reference library once you sign in.
                    </p>
                </div>
                <a href="{{ route('shop') }}" class="text-sm font-medium text-indigo-600 hover:text-indigo-800 transition no-underline shrink-0">
                    Game Catalog →
                </a>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 xl:grid-cols-8 gap-3">
                @forelse($latestGames as $game)
                    <a href="{{ route('game.view', $game->game_id) }}"
                       class="group flex flex-col h-full bg-white rounded-lg shadow-sm border border-gray-100 overflow-hidden hover:shadow-md transition text-gray-900 no-underline">
                        <img src="{{ $game->img_src ?? 'https://via.placeholder.com/200x120' }}"
                             class="w-full h-28 object-cover"
                             alt="{{ $game->title }}">
                        <div class="p-2.5 flex flex-col justify-between flex-grow">
                            <h3 class="text-xs font-semibold truncate text-gray-900 group-hover:text-indigo-600 transition mb-1" title="{{ $game->title }}">
                                {{ $game->title }}
                            </h3>
                            <div class="flex items-center gap-1 text-xs text-gray-400 mt-1">
                                <span>★</span>
                                <span class="font-medium text-gray-500">{{ $game->average_rating ?? '—' }}</span>
                            </div>
                        </div>
                    </a>
                @empty
                    <div class="col-span-full bg-white rounded-lg border border-gray-100 p-6 text-center text-sm text-gray-500">
                        No games available yet.
                    </div>
                @endforelse
            </div>
        </section>

        {{-- 3.2 Active Community Projects --}}
        <section>
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-xl font-bold text-gray-900">💡 Projects in Pre-Production</h2>
                <a href="{{ route('projects') }}" class="text-sm font-medium text-indigo-600 hover:text-indigo-800 transition no-underline">
                    All Projects →
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @forelse($projects as $project)
                    <div class="flex flex-col justify-between bg-white rounded-xl shadow-sm border border-gray-100 p-5 hover:shadow-md transition">
                        <div>
                            <h3 class="font-bold text-base text-gray-900 mb-2">{{ $project->title }}</h3>
                            <p class="text-xs text-gray-600 line-clamp-3 leading-relaxed">
                                {{ Str::limit(strip_tags($project->content), 120) }}
                            </p>
                        </div>
                        <div class="mt-4 pt-3 border-t border-gray-100 flex justify-between items-center gap-2">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded text-xs font-medium bg-cyan-50 text-cyan-700">
                                ⚙️ Mechanics: {{ $project->mechanics_count ?? 0 }}
                            </span>
                            <a href="{{ route('projects.view', $project->id) }}"
                               class="text-xs font-semibold px-3 py-1.5 bg-gray-100 text-gray-800 rounded-md hover:bg-gray-200 transition no-underline">
                                View Concept
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full bg-white rounded-xl border border-gray-100 p-6 text-center text-sm text-gray-500">
                        No public projects yet — yours could be the first.
                    </div>
                @endforelse
            </div>
        </section>

        {{-- 3.3 Discussions & News --}}
        <section class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            {{-- Trending Discussions (2/3) --}}
            <div class="lg:col-span-2 bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden flex flex-col">
                <div class="px-5 py-4 border-b border-gray-100 flex justify-between items-center gap-4">
                    <div>
                        <h2 class="font-bold text-gray-900 text-base">🔥 Trending Discussions</h2>
                        <p class="text-xs text-gray-500">Ideas sparked in forum threads can evolve directly into full projects.</p>
                    </div>
                    <a href="{{ route('forum') }}" class="text-xs font-medium text-indigo-600 hover:underline no-underline shrink-0">
                        All Threads →
                    </a>
                </div>

                <div class="divide-y divide-gray-100 flex-grow">
                    @forelse($popularThreads as $thread)
                        <a href="{{ route('forum.thread', $thread->id) }}"
                           class="flex items-center justify-between gap-4 p-4 hover:bg-gray-50 transition text-gray-900 no-underline">
                            <div class="min-w-0">
                                <div class="font-semibold text-sm text-gray-800 truncate">{{ $thread->title }}</div>
                                <span class="text-xs text-gray-500">By: {{ $thread->user?->name ?? 'Member' }}</span>
                            </div>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-600 shrink-0">
                                💬 {{ $thread->comments_count ?? 0 }}
                            </span>
                        </a>
                    @empty
                        <div class="p-5 text-sm text-gray-500">No discussions yet.</div>
                    @endforelse
                </div>
            </div>

            {{-- News & Blogs (1/3) --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden flex flex-col">
                <div class="px-5 py-4 border-b border-gray-100 flex justify-between items-center">
                    <h2 class="font-bold text-gray-900 text-base">📰 News & Updates</h2>
                    <a href="{{ route('blog.index') }}" class="text-xs font-medium text-indigo-600 hover:underline no-underline">
                        All Posts
                    </a>
                </div>

                <div class="p-4 space-y-3 flex-grow">
                    @forelse($latestBlogs as $blog)
                        <a href="{{ route('blog.view', $blog->id) }}"
                           class="block border border-gray-100 rounded-lg p-3.5 hover:border-indigo-200 hover:bg-gray-50/60 transition no-underline">
                            <h3 class="font-bold text-sm text-gray-900 truncate mb-1">{{ $blog->title }}</h3>
                            <p class="text-xs text-gray-500 line-clamp-2">{{ Str::limit(strip_tags($blog->content), 80) }}</p>
                            <span class="text-xs text-gray-400 mt-2 block">{{ $blog->created_at?->diffForHumans() }}</span>
                        </a>
                    @empty
                        <p class="text-sm text-gray-500 p-1">No news available yet.</p>
                    @endforelse
                </div>
            </div>
        </section>
    </div>

    {{-- 4. Dual Action Block: Build a List or Start a Project --}}
    <section>
        <div class="text-center max-w-2xl mx-auto mb-8">
            <h2 class="text-2xl font-bold text-gray-900">How would you like to start?</h2>
            <p class="text-sm text-gray-500 mt-1">
                Curate your personal list of game references or launch a workspace for your own concept.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            {{-- Card 1: Personal List --}}
            <div class="bg-white rounded-2xl border border-indigo-100 shadow-sm p-6 sm:p-8 flex flex-col justify-between">
                <div>
                    <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-semibold bg-indigo-50 text-indigo-700 mb-4">
                        Personal Collection
                    </span>
                    <h3 class="text-xl font-bold text-gray-900 mb-2">Build your list of references & mechanics</h3>
                    <p class="text-sm text-gray-600 leading-relaxed mb-4">
                        Bookmark games for inspiration, track mechanics that matter, and curate your personal library to stay focused during pre-production.
                    </p>
                    <p class="text-xs text-gray-500 bg-gray-50 border border-gray-100 rounded-lg p-3 mb-6">
                        Browsing the catalog is open to everyone. Sign in or create an account to save games to your personal library and keep your collection synced.
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-3">
                    @auth
                        <a href="{{ route('library') }}"
                           class="inline-flex items-center justify-center px-4 py-2.5 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold transition no-underline">
                            Open My Library
                        </a>
                    @else
                        <button type="button"
                                data-auth-modal="library"
                                class="inline-flex items-center justify-center px-4 py-2.5 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold transition cursor-pointer">
                            Build My List
                        </button>
                    @endauth

                    <a href="{{ route('shop') }}"
                       class="text-sm font-medium text-indigo-600 hover:text-indigo-800 transition no-underline">
                        Browse Catalog first →
                    </a>
                </div>
            </div>

            {{-- Card 2: Own Project --}}
            <div class="bg-white rounded-2xl border border-emerald-100 shadow-sm p-6 sm:p-8 flex flex-col justify-between">
                <div>
                    <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-semibold bg-emerald-50 text-emerald-700 mb-4">
                        Project Workspace
                    </span>
                    <h3 class="text-xl font-bold text-gray-900 mb-2">Launch a project from scratch or fork one</h3>
                    <p class="text-sm text-gray-600 leading-relaxed mb-4">
                        Write your blueprint, attach mechanics, and open team roles. Start fresh or fork an approved community project as your foundation.
                    </p>
                    <p class="text-xs text-gray-500 bg-gray-50 border border-gray-100 rounded-lg p-3 mb-6">
                        Creating projects and managing roles require an account so the platform can assign you Owner permissions.
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-3">
                    @auth
                        <a href="{{ route('projects.create') }}"
                           class="inline-flex items-center justify-center px-4 py-2.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold transition no-underline">
                            + Create Project
                        </a>
                    @else
                        <button type="button"
                                data-auth-modal="project"
                                class="inline-flex items-center justify-center px-4 py-2.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold transition cursor-pointer">
                            + Create Project
                        </button>
                    @endauth

                    <a href="{{ route('projects') }}"
                       class="text-sm font-medium text-emerald-700 hover:text-emerald-900 transition no-underline">
                        View Examples →
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- 5. Who It's For --}}
    <section class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="bg-gray-50 rounded-xl border border-gray-200 p-6">
            <h3 class="text-base font-bold text-gray-900 mb-2">For Indie Leads & Creators</h3>
            <p class="text-sm text-gray-600 leading-relaxed">
                Test whether your concept resonates before investing months into production. Structure your blueprint, reference proven mechanics, and assemble a team around the idea rather than a hiring budget.
            </p>
        </div>

        <div class="bg-gray-50 rounded-xl border border-gray-200 p-6">
            <h3 class="text-base font-bold text-gray-900 mb-2">For Developers, Artists & Designers</h3>
            <p class="text-sm text-gray-600 leading-relaxed">
                Discover active projects early and apply directly through concepts that excite you. Gain hands-on team experience and grow your portfolio with visible, credited contributions.
            </p>
        </div>
    </section>

    {{-- 6. Final CTA --}}
    <section class="rounded-2xl bg-gray-900 text-white p-8 sm:p-10 flex flex-col lg:flex-row lg:items-center justify-between gap-6">
        <div class="max-w-xl">
            <h2 class="text-2xl font-bold mb-2">Start with an idea or curate your first list</h2>
            <p class="text-sm text-gray-300 leading-relaxed">
                Explore projects and the catalog freely, or create an account to save your library, launch workspaces, and recruit teammates.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-3 shrink-0">
            @auth
                <a href="{{ route('projects.create') }}"
                   class="px-5 py-2.5 rounded-lg bg-emerald-600 hover:bg-emerald-500 text-white text-sm font-semibold transition no-underline">
                    + Create Project
                </a>
                <a href="{{ route('library') }}"
                   class="px-5 py-2.5 rounded-lg bg-white/10 hover:bg-white/20 text-white text-sm font-semibold transition no-underline">
                    My Library
                </a>
            @else
                @if (Route::has('register'))
                    <a href="{{ route('register') }}"
                       class="px-5 py-2.5 rounded-lg bg-emerald-600 hover:bg-emerald-500 text-white text-sm font-semibold transition no-underline">
                        Create Account
                    </a>
                @endif
                <a href="{{ route('login') }}"
                   class="px-5 py-2.5 rounded-lg bg-white text-gray-900 hover:bg-gray-100 text-sm font-semibold transition no-underline">
                    Log In
                </a>
                <a href="{{ route('auth.github') }}"
                   class="px-4 py-2.5 rounded-lg border border-gray-600 hover:border-gray-400 text-gray-200 hover:text-white text-sm font-medium transition no-underline">
                    Continue with GitHub
                </a>
            @endauth
        </div>
    </section>
</div>

{{-- Soft Auth Prompt Modal for Guests --}}
@guest
<div id="authPromptModal"
     class="fixed inset-0 z-50 hidden items-center justify-center bg-gray-900/60 backdrop-blur-sm p-4"
     role="dialog"
     aria-modal="true"
     aria-labelledby="authModalTitle">
    <div class="bg-white rounded-2xl shadow-xl border border-gray-100 max-w-md w-full p-6 relative">
        <button type="button"
                id="closeAuthModal"
                class="absolute top-4 right-4 text-gray-400 hover:text-gray-600 text-xl leading-none cursor-pointer"
                aria-label="Close">
            &times;
        </button>

        <span id="authModalBadge" class="inline-flex items-center px-2.5 py-0.5 rounded-md text-xs font-semibold bg-emerald-50 text-emerald-700 mb-3">
            Project Workspace
        </span>

        <h3 id="authModalTitle" class="text-lg font-bold text-gray-900 mb-2">
            Let's set up your project workspace
        </h3>

        <p id="authModalText" class="text-sm text-gray-600 leading-relaxed mb-6">
            Sign in or create an account to claim Owner rights for your concept, attach mechanics, and open team recruitment.
        </p>

        <div class="space-y-2.5">
            @if (Route::has('register'))
                <a href="{{ route('register') }}"
                   class="block w-full text-center px-4 py-2.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold transition no-underline">
                    Create Account
                </a>
            @endif

            <a href="{{ route('login') }}"
               class="block w-full text-center px-4 py-2.5 rounded-lg bg-gray-900 hover:bg-gray-800 text-white text-sm font-semibold transition no-underline">
                Already have an account — Log In
            </a>

            <a href="{{ route('auth.github') }}"
               class="block w-full text-center px-4 py-2.5 rounded-lg border border-gray-300 hover:bg-gray-50 text-gray-700 text-sm font-medium transition no-underline">
                Continue with GitHub
            </a>
        </div>

        <div class="mt-4 pt-3 border-t border-gray-100 text-center">
            <a id="authModalBrowseLink"
               href="{{ route('projects') }}"
               class="text-xs text-gray-500 hover:text-indigo-600 transition no-underline">
                Just browse projects without signing in →
            </a>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const modal = document.getElementById('authPromptModal');
    const closeBtn = document.getElementById('closeAuthModal');
    const badge = document.getElementById('authModalBadge');
    const title = document.getElementById('authModalTitle');
    const text = document.getElementById('authModalText');
    const browseLink = document.getElementById('authModalBrowseLink');

    const scenarios = {
        project: {
            badge: 'Project Workspace',
            badgeClasses: 'inline-flex items-center px-2.5 py-0.5 rounded-md text-xs font-semibold bg-emerald-50 text-emerald-700 mb-3',
            title: "Let's set up your project workspace",
            text: 'Sign in or create an account to claim Owner rights for your concept, attach mechanics, and open team recruitment.',
            browseHref: @json(route('projects')),
            browseText: 'Just browse projects without signing in →'
        },
        library: {
            badge: 'Personal Library',
            badgeClasses: 'inline-flex items-center px-2.5 py-0.5 rounded-md text-xs font-semibold bg-indigo-50 text-indigo-700 mb-3',
            title: 'Save your personal reference list',
            text: 'Sign in or create an account to add games to your library, log hours played, and keep your design references in one place.',
            browseHref: @json(route('shop')),
            browseText: 'Just browse the game catalog →'
        }
    };

    const openModal = (type) => {
        const cfg = scenarios[type] || scenarios.project;
        badge.textContent = cfg.badge;
        badge.className = cfg.badgeClasses;
        title.textContent = cfg.title;
        text.textContent = cfg.text;
        browseLink.href = cfg.browseHref;
        browseLink.textContent = cfg.browseText;

        modal.classList.remove('hidden');
        modal.classList.add('flex');
    };

    const closeModal = () => {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    };

    document.querySelectorAll('[data-auth-modal]').forEach((btn) => {
        btn.addEventListener('click', () => openModal(btn.dataset.authModal));
    });

    closeBtn.addEventListener('click', closeModal);
    modal.addEventListener('click', (e) => {
        if (e.target === modal) closeModal();
    });
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && !modal.classList.contains('hidden')) closeModal();
    });
});
</script>
@endguest
@endsection