@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto px-4 py-8">
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 sm:p-8">
        <h2 class="text-2xl font-bold text-gray-900 mb-6">Edit Profile</h2>

        <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf
            @method('PATCH')

            {{-- Avatar --}}
            <div>
                <label for="avatar" class="block text-sm font-medium text-gray-700 mb-1">Avatar</label>
                <input
                    type="file"
                    id="avatar"
                    name="avatar"
                    class="block w-full text-sm text-gray-700 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 border border-gray-300 rounded-lg cursor-pointer"
                >
                @error('avatar')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror

                @if($profile && $profile->avatar)
                    <img
                        src="{{ asset('storage/' . $profile->avatar) }}"
                        alt="Avatar"
                        class="mt-3 w-20 h-20 rounded-lg object-cover border border-gray-200"
                    >
                @endif
            </div>

            {{-- Birth date --}}
            <div>
                <label for="birth_date" class="block text-sm font-medium text-gray-700 mb-1">Birth date</label>
                <input
                    type="date"
                    id="birth_date"
                    name="birth_date"
                    value="{{ old('birth_date', $profile->birth_date ?? '') }}"
                    class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm text-gray-900 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20"
                >
                @error('birth_date')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Gender --}}
            <div>
                <label for="gender" class="block text-sm font-medium text-gray-700 mb-1">Gender</label>
                <select
                    id="gender"
                    name="gender"
                    class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20"
                >
                    <option value="">Not set</option>
                    <option value="male" @selected(old('gender', $profile->gender ?? '') === 'male')>Male</option>
                    <option value="female" @selected(old('gender', $profile->gender ?? '') === 'female')>Female</option>
                    <option value="other" @selected(old('gender', $profile->gender ?? '') === 'other')>Other</option>
                </select>
                @error('gender')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Location --}}
            <div>
                <label for="location" class="block text-sm font-medium text-gray-700 mb-1">Location</label>
                <input
                    type="text"
                    id="location"
                    name="location"
                    value="{{ old('location', $profile->location ?? '') }}"
                    class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm text-gray-900 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20"
                >
                @error('location')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Steam Profile URL --}}
            <div>
                <label for="steam_profile_url" class="block text-sm font-medium text-gray-700 mb-1">Steam Profile URL</label>
                <input
                    type="url"
                    id="steam_profile_url"
                    name="steam_profile_url"
                    placeholder="https://steamcommunity.com/id/username"
                    value="{{ old('steam_profile_url', $profile->steam_profile_url ?? '') }}"
                    class="w-full rounded-lg border px-3 py-2 text-sm text-gray-900 focus:outline-none focus:ring-2 {{ $errors->has('steam_profile_url') ? 'border-red-500 focus:border-red-500 focus:ring-red-500/20' : 'border-gray-300 focus:border-indigo-500 focus:ring-indigo-500/20' }}"
                >
                @error('steam_profile_url')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
                <p class="mt-1 text-xs text-gray-500">
                    Format: https://steamcommunity.com/id/your_id or https://steamcommunity.com/profiles/7656119...
                </p>
            </div>

            {{-- About me --}}
            <div>
                <label for="about_me" class="block text-sm font-medium text-gray-700 mb-1">About me</label>
                <textarea
                    id="about_me"
                    name="about_me"
                    rows="4"
                    class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm text-gray-900 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20"
                >{{ old('about_me', $profile->about_me ?? '') }}</textarea>
                @error('about_me')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Actions --}}
            <div class="flex items-center gap-3 pt-2">
                <button
                    type="submit"
                    class="inline-flex items-center justify-center rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700 transition"
                >
                    Save changes
                </button>
                <a
                    href="{{ route('profile.view', $user->id) }}"
                    class="inline-flex items-center justify-center rounded-lg bg-gray-100 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-200 transition"
                >
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>
@endsection