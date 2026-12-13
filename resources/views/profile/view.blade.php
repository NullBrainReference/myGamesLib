@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto px-4 py-8">
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 sm:p-8">

        {{-- Flash messages --}}
        @if(session('success'))
            <div class="mb-4 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">
                {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
                {{ session('error') }}
            </div>
        @endif

        {{-- Admin Ban/Unban --}}
        @if(auth()->check() && auth()->user()->isAdmin() && !$isSelf)
            <div class="mb-4 flex justify-end">
                @if($user->isBanned())
                    <form action="{{ route('profile.unban', $user->id) }}" method="POST">
                        @csrf
                        <button type="submit" class="rounded-lg bg-green-600 px-3 py-1.5 text-xs font-medium text-white hover:bg-green-700 transition">
                            Unban
                        </button>
                    </form>
                @else
                    <form action="{{ route('profile.ban', $user->id) }}" method="POST">
                        @csrf
                        <button type="submit" class="rounded-lg bg-red-600 px-3 py-1.5 text-xs font-medium text-white hover:bg-red-700 transition">
                            Ban
                        </button>
                    </form>
                @endif
            </div>
        @endif

        @if($user->isBanned())
            <div class="mb-5 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm font-medium text-red-800">
                This user is banned.
            </div>
        @endif

        {{-- Main Header --}}
        <div class="flex flex-col sm:flex-row items-center sm:items-start gap-6">
            {{-- Left Column: Avatar & Actions --}}
            <div class="w-44 shrink-0 flex flex-col items-center text-center">
                @if($profile && $profile->avatar)
                    <img
                        src="{{ asset('storage/' . $profile->avatar) }}"
                        alt="Avatar"
                        class="w-32 h-32 rounded-full object-cover border border-gray-200 mb-3"
                    >
                @else
                    <img
                        src="{{ asset('images/default-avatar.png') }}"
                        alt="Avatar"
                        class="w-32 h-32 rounded-full object-cover border border-gray-200 mb-3"
                    >
                @endif

                <div class="w-full space-y-2">
                    <a
                        href="{{ route('library.user', $user->id) }}"
                        class="block w-full rounded-lg border border-indigo-600 px-3 py-1.5 text-xs font-medium text-indigo-600 hover:bg-indigo-50 transition"
                    >
                        {{ $isSelf ? 'To your library' : "To {$user->name}'s library" }}
                    </a>

                    @auth
                        @if(!$isSelf)
                            <a
                                href="{{ route('messages.index', $user->id) }}"
                                class="flex items-center justify-center gap-1.5 w-full rounded-lg border border-indigo-600 px-3 py-1.5 text-xs font-medium text-indigo-600 hover:bg-indigo-50 transition"
                            >
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8m-18 8h18a2 2 0 002-2V8a2 2 0 00-2-2H3a2 2 0 00-2 2v6a2 2 0 002 2z" />
                                </svg>
                                Send Message
                            </a>

                            {{-- Dynamic Friend System Buttons --}}
                            @if(auth()->user()->isFriendsWith($user))
                                <form action="{{ route('friends.remove', $user->id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="w-full rounded-lg border border-red-500 px-3 py-1.5 text-xs font-medium text-red-600 hover:bg-red-50 transition">
                                        Remove Friend
                                    </button>
                                </form>
                            @elseif(auth()->user()->hasPendingRequestTo($user))
                                <form action="{{ route('friends.remove', $user->id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="w-full rounded-lg bg-gray-500 px-3 py-1.5 text-xs font-medium text-white hover:bg-gray-600 transition">
                                        Cancel Request
                                    </button>
                                </form>
                            @elseif(auth()->user()->hasPendingRequestFrom($user))
                                <form action="{{ route('friends.accept', $user->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="w-full rounded-lg bg-green-600 px-3 py-1.5 text-xs font-medium text-white hover:bg-green-700 transition">
                                        Accept Request
                                    </button>
                                </form>
                                <form action="{{ route('friends.remove', $user->id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="w-full rounded-lg border border-gray-400 px-3 py-1.5 text-xs font-medium text-gray-700 hover:bg-gray-100 transition">
                                        Decline
                                    </button>
                                </form>
                            @else
                                <form action="{{ route('friends.send', $user->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="w-full rounded-lg bg-indigo-600 px-3 py-1.5 text-xs font-medium text-white hover:bg-indigo-700 transition">
                                        + Add Friend
                                    </button>
                                </form>
                            @endif
                        @endif
                    @endauth
                </div>
            </div>

            {{-- Right Column: Details --}}
            <div class="flex-1 w-full">
                <div class="flex flex-wrap items-center gap-2 mb-4">
                    <h2 class="text-2xl font-bold text-gray-900">{{ $user->name }}</h2>
                    <a
                        href="{{ $isSelf ? route('friends.index') : route('friends.view', $user->id) }}"
                        class="inline-flex items-center rounded-full bg-gray-100 px-2.5 py-0.5 text-xs font-medium text-gray-700 hover:bg-gray-200 transition"
                    >
                        {{ $user->friends->count() }} {{ Str::plural('Friend', $user->friends->count()) }}
                    </a>
                </div>

                <dl class="space-y-2 text-sm text-gray-700">
                    <div>
                        <dt class="inline font-semibold text-gray-900">Gender:</dt>
                        <dd class="inline ml-1">
                            {{ $profile && $profile->gender ? __($profile->gender) : 'Was not set.' }}
                        </dd>
                    </div>

                    <div>
                        <dt class="inline font-semibold text-gray-900">Age:</dt>
                        <dd class="inline ml-1">
                            @if($profile && $profile->birth_date)
                                {{ \Carbon\Carbon::parse($profile->birth_date)->age }}
                            @else
                                Was not set.
                            @endif
                        </dd>
                    </div>

                    <div>
                        <dt class="inline font-semibold text-gray-900">Location:</dt>
                        <dd class="inline ml-1">
                            {{ $profile && $profile->location ? $profile->location : 'Was not set.' }}
                        </dd>
                    </div>

                    <div>
                        <dt class="inline font-semibold text-gray-900">Steam:</dt>
                        <dd class="inline ml-1">
                            @if($profile && $profile->steam_profile_url)
                                <a
                                    href="{{ $profile->steam_profile_url }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="text-indigo-600 hover:text-indigo-800 hover:underline break-all"
                                >
                                    {{ $profile->steam_profile_url }}
                                </a>
                            @else
                                Was not set.
                            @endif
                        </dd>
                    </div>
                </dl>
            </div>
        </div>

        {{-- About Me --}}
        <div class="mt-6">
            <h3 class="text-base font-semibold text-gray-900 mb-2">About me</h3>
            <div class="rounded-lg border border-gray-200 bg-gray-50 p-4 text-sm text-gray-700 min-h-[4rem] whitespace-pre-line">
                {{ $profile && $profile->about_me
                    ? $profile->about_me
                    : ($isSelf ? 'You wrote nothing about yourself.' : 'User wrote nothing about self.')
                }}
            </div>
        </div>

        {{-- Footer Navigation Buttons --}}
        <div class="mt-5 flex flex-wrap items-center gap-2">
            @if($isSelf)
                <a
                    href="{{ route('profile.edit') }}"
                    class="rounded-lg border border-gray-300 px-3 py-1.5 text-xs font-medium text-gray-700 hover:bg-gray-100 transition"
                >
                    Edit profile
                </a>
            @endif

            @if($user->comments()->count())
                <a
                    href="{{ route('profile.comments', $user->id) }}"
                    class="rounded-lg border border-sky-500 px-3 py-1.5 text-xs font-medium text-sky-700 hover:bg-sky-50 transition"
                >
                    View comments ({{ $user->comments()->count() }})
                </a>
            @endif

            <a
                href="{{ route('blog.author', $user->id) }}"
                class="rounded-lg border border-indigo-600 px-3 py-1.5 text-xs font-medium text-indigo-600 hover:bg-indigo-50 transition"
            >
                {{ $isSelf ? 'Your projects' : "{$user->name}'s projects" }}
            </a>

            <a
                href="{{ route('blog.author', $user->id) }}"
                class="rounded-lg border border-indigo-600 px-3 py-1.5 text-xs font-medium text-indigo-600 hover:bg-indigo-50 transition"
            >
                {{ $isSelf ? 'Your blog posts' : "{$user->name}'s blog posts" }}
            </a>
        </div>

    </div>
</div>
@endsection