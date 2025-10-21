<?php

namespace App\Http\Controllers\Freelancer;

use App\Http\Controllers\Controller;
use App\Models\Job;
use App\Models\JobApplication;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ApplyController extends Controller
{
    public function store(Request $request, Job $job)
    {
        if ($job->status !== 'published') {
            return response()->json([
                'success' => false,
                'message' => 'Job is not published!',
            ], 422);
        }

        $user = $request->user();
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthhenticated',
            ], 401);
        }

        if ($job->employer_id === $user->id) {
            return response()->json([
                'success' => false,
                'message' => 'Cannot apply own job!',
            ], 403);
        }

        $data = $request->validate([
            'cv'           => ['nullable', 'file', 'mimes:pdf,doc,docx', 'max:5120'],
            'cv_text'      => ['nullable', 'string'],
            'cover_letter' => ['nullable', 'string', 'max:5000'],
        ]);

        $hasFIle = $request->hasFile('cv');
        $hasText = array_key_exists('cv_text', $data) && filled($data['cv_text']);

        if (!$hasFIle && !$hasText) {
            return response()->json([
                'success' => false,
                'message' => 'Provide cv or cv_text!',
            ], 422);
        }

        $already = JobApplication::where('job_id', $job->id)
                    ->where('freelancer_id', $user->id)
                    ->whereNull('deleted_at')
                    ->exists();

        if ($already) {
            return response()->json([
                'success' => false,
                'message' => 'You have already applied to this job!',
            ], 409);
        }

        try {
            $app = DB::transaction(function() use ($request, $job, $user, $hasFIle, $data) {
                $payload = [
                    'job_id'        => $job->id,
                    'freelancer_id' => $user->id,
                    'cv_text'       => $data['cv_text'] ?? null,
                    'cover_letter'  => $data['cover_letter'] ?? null,
                ];

                if ($hasFIle) {
                    $path              = $request->file('cv')->store('cv', 'public');
                    $payload['cv_url'] = Storage::url($path);
                }

                return JobApplication::create($payload);
            });

            return response()->json([
                'success' => true,
                'message' => 'Applied',
                'data'    => $app,
            ], 201);
        } catch (\Throwable $e) {
            report($e);
            return response()->json([
                'success' => false,
                'message' => 'Failed to apply!',
            ], 500);
        }
    }
}
