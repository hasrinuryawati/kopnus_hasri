<?php

namespace App\Http\Controllers;

use App\Models\Job;
use Illuminate\Http\Request;

class PublicJobController extends Controller
{
    public function index(Request $request)
    {
        $q = Job::query()->where('status', 'published');

        if ($search = $request->query('search')) {
            $q->where(function($qq) use ($search) {
                $qq->where('title', 'like', "%$search%")
                    ->orWhere('description', 'like', "%$search%");
            });
        }

        if ($request->filled('budget_min')) {
            $q->where('budget_min', '>=', (int)$request->query('budget_min'));
        }

        if ($request->filled('budget_max')) {
            $q->where('budget_max', '<=', (int)$request->query('budget_max'));
        }

        $perPage = (int)$request->query('per_page', 10);
        $perPage = $perPage > 0 ? min($perPage, 100) : 10;

        $jobs = $q->latest('published_at')->paginate($perPage);
        return response()->json($jobs);
    }

    public function show(Job $job)
    {
        abort_unless($job->status === 'published', 404);
        return response()->json($job);
    }
}
