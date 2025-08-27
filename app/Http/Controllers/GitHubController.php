<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;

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

    public function noGithubSetyet()
    {
        return view('github.no-github-set-yet');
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

    public function handleGitHubCallback(Request $request)
    {

        
        // Implementation for GitHub OAuth callback
    }
    
    public function showActivity($repository)
    {
        $repository = str_replace(' ', '/', $repository);
        
        // AI-generated summaries for better commit messages
        $summaries = [
            "Implemented core authentication system with JWT",
            "Enhanced API response time by 40% through query optimization",
            "Added user profile management features",
            "Fixed critical security vulnerabilities",
            "Updated documentation and added code examples",
            "Refactored database schema for better performance",
            "Improved error handling and logging",
            "Added unit tests for critical components"
        ];

        $activities = [];
        
        // Generate activities for the last 5 days
        for ($i = 0; $i < 5; $i++) {
            $date = now()->subDays($i)->format('Y-m-d');
            $dayActivities = [];
            
            // Add 1-3 commits per day
            $commitCount = rand(1, 3);
            for ($j = 0; $j < $commitCount; $j++) {
                $commitHash = substr(md5(rand()), 0, 12);
                $dayActivities[] = [
                    'id' => $i * 10 + $j + 1,
                    'type' => 'commit',
                    'message' => $summaries[array_rand($summaries)],
                    'hash' => $commitHash,
                    'url' => "https://github.com/{$repository}/commit/{$commitHash}",
                    'author' => Auth::check() ? Auth::user()->name : 'Anonymous',
                    'time' => now()->subHours(rand(1, 23))->format('g:i A'),
                    'reactions' => $this->generateRandomReactions(),
                    'files_changed' => rand(1, 12),
                    'additions' => rand(5, 50),
                    'deletions' => rand(1, 30)
                ];
            }
            
            // Add a pull request every other day
            if ($i % 2 === 0) {
                $prNumber = $i * 5 + 100;
                $dayActivities[] = [
                    'id' => 1000 + $i,
                    'type' => 'pull_request',
                    'title' => "Feature update: " . $summaries[array_rand($summaries)],
                    'number' => $prNumber,
                    'url' => "https://github.com/{$repository}/pull/{$prNumber}",
                    'author' => 'Team Member ' . rand(1, 5),
                    'time' => now()->subHours(rand(1, 23))->format('g:i A'),
                    'reactions' => $this->generateRandomReactions(),
                    'comments' => rand(0, 5),
                    'commits' => rand(1, 3),
                    'files_changed' => rand(1, 8)
                ];
            }
            
            $activities[$date] = $dayActivities;
        }

        return view('github.activity-timeline', [
            'repositoryName' => $repository,
            'activities' => $activities
        ]);
    }

    private function generateRandomReactions()
    {
        $reactionTypes = ['+1', 'smile', 'heart', 'hooray', 'rocket', 'eyes'];
        $reactions = [];
        $count = rand(0, 3); // 0-3 reactions per item
        
        for ($i = 0; $i < $count; $i++) {
            $type = $reactionTypes[array_rand($reactionTypes)];
            $reactions[$type] = rand(1, 10);
        }
        
        return $reactions;
    }
    
    public function startTracking(Request $request)
    {
        $validated = $request->validate([
            'repository' => 'required|string',
            'tracking_type' => 'required|in:commits,pull_requests',
        ]);
        
        // In a real app, you would save the tracking preferences here
        // and fetch the actual activities from GitHub API
        
        return redirect()->route('github.activity', ['repository' => $validated['repository']])
            ->with('success', 'Started tracking repository: ' . $validated['repository']);
    }
}
