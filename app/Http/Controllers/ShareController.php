<?php

namespace App\Http\Controllers;

use App\Models\Streak;
use App\Services\Share\ShareService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ShareController extends Controller
{

    public function __construct(protected ShareService $shareService) {}

    
    public function toggleSharable(Request $request)
    {
        try {

            $this->shareService->toggleSharable($request);

            return redirect()->back()->with('success', 'Streak Sharable Status Updated');
        } catch (\Throwable $th) {
            throw $th;
        }
    }



}
