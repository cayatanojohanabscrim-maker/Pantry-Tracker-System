<?php
namespace App\Services;
use App\Models\ActivityLog;
use Illuminate\Database\Eloquent\Model;
class ActivityLogger
{
    public function record(string $action, Model $subject): void
    {
        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => $action,
            'subject_type' => $subject->getMorphClass(),
            'subject_id' => $subject->getKey(),
            'description' => ucfirst($action).' '.class_basename($subject).' #'.$subject->getKey(),
            'ip_address' => request()->ip(),
        ]);
    }
}
