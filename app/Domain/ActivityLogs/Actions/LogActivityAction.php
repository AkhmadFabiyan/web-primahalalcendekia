<?php

namespace App\Domain\ActivityLogs\Actions;

use App\Models\Activity;
use Illuminate\Database\Eloquent\Model;

class LogActivityAction extends \Spatie\Activitylog\Actions\LogActivityAction
{
    public function execute(Model $activity, string $description): Model
    {
        if ($activity instanceof Activity) {
            $activity->prepareForPersistence();
        }

        try {
            return parent::execute($activity, $description);
        } finally {
            if ($activity instanceof Activity) {
                $activity->releasePersistenceLock();
            }
        }
    }
}
