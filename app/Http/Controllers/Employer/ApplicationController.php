<?php

namespace App\Http\Controllers\Employer;

use App\Http\Controllers\Controller;
use App\Models\Job;
use Illuminate\Http\Request;

class ApplicationController extends Controller
{
    public function index(Request $request, Job $job)
    {
        abort_unless($job->employer_id === $request->user()->id, 403, 'Forbidden');

        $perPage = (int)$request->query('per_page', 10);
        $perPage = $perPage > 0 ? min($perPage, 100) : 10;

        $apps = $job->applications()
                ->with(['freelancer:id,name,email'])
                ->latest('id')
                ->paginate($perPage);

        return response()->json($apps);
    }

    public function show(Request $request, Job $job, int $applicationId)
    {
        abort_unless($job->employer_id === $request->user()->id, 403, 'Forbidden');

        $app = $job->applications()
                    ->with(['freelancer:id,name,email'])
                    ->findOrFail($applicationId);

        return response()->json($app);
    }
}
