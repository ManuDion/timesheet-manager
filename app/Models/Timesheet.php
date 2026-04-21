<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Timesheet extends Model
{
    protected $fillable = [
        'organization_id',
        'user_id',
        'project_id',
        'submission_id',
        'date',
        'hours_work',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'date' => 'date',
            'hours_work' => 'decimal:2',
        ];
    }

    public function organization(): BelongsTo
    {
        return $this->belongsTo(Organization::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function submission(): BelongsTo
    {
        return $this->belongsTo(TimesheetSubmission::class, 'submission_id');
    }
}
