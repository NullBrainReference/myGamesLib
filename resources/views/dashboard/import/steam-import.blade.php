@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card p-4">
                <h3 class="mb-3">Import Games from Steam API</h3>

                <form action="{{ route('dashboard.steam.import') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label for="app_id" class="form-label">Starting Steam App ID</label>
                        <input
                            type="number"
                            class="form-control @error('app_id') is-invalid @enderror"
                            id="app_id"
                            name="app_id"
                            min="1"
                            required
                            placeholder="e.g. 1091500 (Cyberpunk 2077)"
                            value="{{ old('app_id') }}"
                        >
                        @error('app_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-text">
                            ID from https://store.steampowered.com/app/{app_id}
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="steps" class="form-label">Sequential increments (app_id++)</label>
                        <input
                            type="number"
                            class="form-control @error('steps') is-invalid @enderror"
                            id="steps"
                            name="steps"
                            min="1"
                            max="20"
                            value="{{ old('steps', 1) }}"
                        >
                        @error('steps')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-text">
                            1 = single game import, up to 20 sequential IDs per request.
                        </div>
                    </div>

                    <div class="form-check mb-3">
                        <input
                            class="form-check-input"
                            type="checkbox"
                            id="only_games"
                            name="only_games"
                            value="1"
                            @checked(old('only_games', true))
                        >
                        <label class="form-check-label" for="only_games">
                            Import only base games (skip DLCs, demos, videos)
                        </label>
                    </div>

                    <button type="submit" class="btn btn-primary">Run Import</button>
                </form>

                @if(session('import_report'))
                    @php $report = session('import_report'); @endphp
                    <div class="mt-4">
                        <h5>Import Summary</h5>
                        <p class="mb-2">
                            <span class="badge bg-success">Imported: {{ count($report['imported']) }}</span>
                            <span class="badge bg-secondary">Skipped: {{ count($report['skipped']) }}</span>
                            <span class="badge bg-danger">Failed: {{ count($report['failed']) }}</span>
                        </p>

                        @if(count($report['imported']))
                            <ul class="list-group mb-3">
                                @foreach($report['imported'] as $item)
                                    <li class="list-group-item list-group-item-success">
                                        <strong>#{{ $item['app_id'] }}</strong> — {{ $item['title'] }}
                                    </li>
                                @endforeach
                            </ul>
                        @endif

                        @if(count($report['skipped']) || count($report['failed']))
                            <ul class="list-group">
                                @foreach(array_merge($report['skipped'], $report['failed']) as $item)
                                    <li class="list-group-item">
                                        <strong>#{{ $item['app_id'] }}</strong>
                                        @if($item['title']) ({{ $item['title'] }}) @endif
                                        — {{ $item['reason'] }}
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection