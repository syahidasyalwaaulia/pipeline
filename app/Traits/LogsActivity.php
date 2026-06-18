<?php

namespace App\Traits;

use App\Models\ActivityLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

trait LogsActivity
{
    public static function bootLogsActivity(): void
    {
        static::created(function (Model $model): void {
            self::writeLog($model, 'created');
        });

        static::updated(function (Model $model): void {
            self::writeLog($model, 'updated');
        });

        static::deleted(function (Model $model): void {
            self::writeLog($model, 'deleted');
        });
    }

    protected static function writeLog(Model $model, string $action): void
    {
        if (! Auth::id()) {
            return;
        }

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => $action,
            'subject_type' => Str::singular($model->getTable()),
            'subject_id' => $model->getKey(),
            'subject_name' => method_exists($model, 'getActivitySubjectName') ? $model->getActivitySubjectName() : (string) $model->getKey(),
        ]);
    }
}
