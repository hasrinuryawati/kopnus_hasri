<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class JobApplication extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'job_id',
        'freelancer_id',
        'cv_url',
        'cv_text',
        'cover_letter',
    ];

    public function job() : BelongsTo
    {
        return $this->belongsTo(Job::class);
    }

    public function freelancer() : BelongsTo
    {
        return $this->belongsTo(User::class, 'freelancer_id');
    }
}
