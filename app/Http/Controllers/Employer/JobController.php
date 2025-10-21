<?php

namespace App\Http\Controllers\Employer;

use App\Http\Controllers\Controller;
use App\Models\Job;
use Illuminate\Http\Request;

class JobController extends Controller
{
    public function index(Request $request)
    {
        $perPage = (int)$request->query('per_page', 10);
        $perPage = $perPage > 0 ? min($perPage, 100) : 10;

        $jobs = Job::where('employer_id', $request->user()->id)
                ->latest('id')
                ->paginate($perPage);

        return response()->json($jobs);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title'       => ['required', 'string', 'max:250'],
            'description' => ['required', 'string'],
            'budget_min'  => ['integer', 'min:0'],
            'budget_max'  => ['integer', 'min:0', 'gte:budget_min'],
            'status'      => ['nullable', 'in:draft,published'],
        ]);

        $data['employer_id'] = $request->user()->id;
        if (($data['status'] ?? 'draft') === 'published') {
            $data['published_at'] = now();
        }

        $job = Job::create($data);
        return response()->json($job, 201);
    }

    public function show(Request $request, Job $job)
    {
        $this->authorizeOwnership($request, $job);
        return response()->json($job->loadCount('applications'));
    }

    public function update(Request $request, Job $job)
    {
        $this->authorizeOwnership($request, $job);

        $data = $request->validate([
            'title'       => ['sometimes', 'string', 'max:250'],
            'description' => ['sometimes', 'string'],
            'budget_min'  => ['nullable', 'integer', 'min:0'],
            'budget_max'  => ['nullable', 'integer', 'min:0', 'gte:budget_min'],
        ]);

        $job->update($data);
        return response()->json($job);
    }

    public function publish(Request $request, Job $job)
    {
        $this->authorizeOwnership($request, $job);
        $job->update([
            'status'       => 'published',
            'published_at' => now(),
        ]);

        return response()->json($job);
    }

    public function unpublish(Request $request, Job $job)
    {
        $this->authorizeOwnership($request, $job);
        $job->update([
            'status'       => 'draft',
            'published_at' => null,
        ]);

        return response()->json($job);
    }

    public function destroy(Request $request, Job $job)
    {
        $this->authorizeOwnership($request, $job);
        $job->delete();
        return response()->json([
            'success' => true,
            'message' => 'Deleted',
        ]);
    }

    private function authorizeOwnership(Request $request, Job $job) : void
    {
        abort_unless($job->employer_id === $request->user()->id, 403, 'Forbidden');
    }
}
