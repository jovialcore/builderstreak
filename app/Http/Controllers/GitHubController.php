<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Facades\Auth;

class GitHubController extends Controller
{
    public function index()
    {
        // Dummy data for UI testing
        $repositories = [
            ['name' => 'repo1', 'full_name' => 'username/repo1'],
            ['name' => 'repo2', 'full_name' => 'username/repo2'],
        ];

        return view('github.index', [
            'repositories' => $repositories
        ]);
    }

    public function showTrackingOptions(Request $request)
    {
        $repository = $request->query('repository', 'example/repo');
        
        return view('github.tracking-options', [
            'repositoryName' => $repository
        ]);
    }

    public function selectProject(Request $request)
    {
        $request->validate([
            'repository' => 'required|string'
        ]);

        return redirect()->route('github.tracking-options', [
            'repository' => $request->repository
        ]);
    }

    public function startTracking(Request $request)
    {
        $validated = $request->validate([
            'repository' => 'required|string',
            'tracking_type' => 'required|in:fresh,custom',
            'start_date' => 'required_if:tracking_type,custom|date|before_or_equal:today'
        ]);

        return redirect()->route('dashboard')
            ->with('success', "Now tracking repository: {$validated['repository']}");
    }
}
