<?php

namespace App\Http\Controllers;

use App\Services\SteamImportService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SteamImportController extends Controller
{
    public function showForm(): View
    {
        abort_unless(auth()->check() && auth()->user()->isAdmin(), 403);

        return view('dashboard.import.steam-import');
    }

    public function import(Request $request, SteamImportService $importer)
    {
        abort_unless(auth()->check() && auth()->user()->isAdmin(), 403);

        $validated = $request->validate([
            'app_id' => 'required|integer|min:1',
            'steps' => 'nullable|integer|min:1|max:20',
            'only_games' => 'nullable|boolean',
        ]);

        $report = $importer->importBatch(
            startAppId: (int) $validated['app_id'],
            steps: (int) ($validated['steps'] ?? 1),
            onlyGames: $request->boolean('only_games', true)
        );

        return back()->with('import_report', $report)->withInput();
    }
}