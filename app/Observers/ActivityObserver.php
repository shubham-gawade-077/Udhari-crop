<?php

namespace App\Observers;

use Illuminate\Support\Facades\Log;
use App\Services\Contracts\ActivityLogServiceInterface;

class ActivityObserver
{
    protected $logService;

    public function __construct(ActivityLogServiceInterface $logService)
    {
        $this->logService = $logService;
    }

    public function created($model)
    {
        $info = $model->getTable() . " created with ID {$model->id}";
        $this->logService->log($model, 'created', $info);

    }

    public function updated($model)
    {
        $changes = $model->getChanges();
        $old = $model->getOriginal();

        $info = 'Updated fields: ';
        foreach ($changes as $field => $newValue) {
            if ($field != 'updated_at') {
                $oldValue = $old[$field] ?? 'N/A';
                $info .= "$field: '$oldValue' → '$newValue'; ";
            }
        }

        $this->logService->log($model, 'updated', $info);
        // Log::info("data update here");
    }

    public function deleted($model)
    {
        $info = $model->getTable() . " ID {$model->id} deleted";
        $this->logService->log($model, 'deleted', $info);
    }
}
