<?php

namespace App\Services;

use App\Models\ActivityLog;
use App\Models\User;

class ActivityLogger
{
    public static function log(User $user, string $action, string $subjectType, int $subjectId, ?array $payload = null, ?string $subjectName = null): void
    {
        ActivityLog::create([
            'user_id' => $user->id,
            'action' => $action,
            'subject_type' => $subjectType,
            'subject_id' => $subjectId,
            'subject_name' => $subjectName,
            'payload' => $payload,
        ]);
    }
}
