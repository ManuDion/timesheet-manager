<?php

namespace App\Support;

use App\Models\ActivityLog;
use Illuminate\Database\Eloquent\Model;

class ActivityLogger
{
    public static function log(string $event, ?Model $subject = null, ?string $description = null, array $properties = []): void
    {
        if (! auth()->check()) {
            return;
        }

        ActivityLog::create([
            'organization_id' => auth()->user()->organization_id,
            'causer_id' => auth()->id(),
            'event' => $event,
            'subject_type' => $subject ? $subject::class : null,
            'subject_id' => $subject?->getKey(),
            'description' => $description,
            'properties' => $properties,
        ]);
    }
}
