<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TimesheetSubmission extends Model
{
    protected $fillable = [
        'organization_id',
        'user_id',
        'year',
        'month',
        'status',
        'signed_at',
        'submitted_at',
        'supervisor_id',
        'hr_director_id',
        'supervisor_approved_at',
        'hr_approved_at',
        'comments',
    ];

    protected function casts(): array
    {
        return [
            'signed_at' => 'datetime',
            'submitted_at' => 'datetime',
            'supervisor_approved_at' => 'datetime',
            'hr_approved_at' => 'datetime',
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

    public function supervisor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'supervisor_id');
    }

    public function hrDirector(): BelongsTo
    {
        return $this->belongsTo(User::class, 'hr_director_id');
    }

    public function timesheets(): HasMany
    {
        return $this->hasMany(Timesheet::class, 'submission_id');
    }

    public function totalHours(): float
    {
        return (float) $this->timesheets()->sum('hours_work');
    }
}
