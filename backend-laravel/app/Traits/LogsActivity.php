<?php

namespace App\Traits;

use App\Models\ActivityLog;
use Illuminate\Support\Facades\Auth;

trait LogsActivity
{
    /**
     * Log an activity
     */
    protected function logActivity(
        string $action,
        ?string $modelType = null,
        ?int $modelId = null,
        ?string $description = null,
        ?array $changes = null
    ): void {
        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => $action,
            'model_type' => $modelType,
            'model_id' => $modelId,
            'description' => $description,
            'changes' => $changes,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);
    }

    /**
     * Log create activity
     */
    protected function logCreate(string $modelType, int $modelId, $data): void
    {
        $this->logActivity(
            action: 'create',
            modelType: $modelType,
            modelId: $modelId,
            description: "Created {$modelType} with ID {$modelId}",
            changes: ['new' => $data]
        );
    }

    /**
     * Log update activity
     */
    protected function logUpdate(string $modelType, int $modelId, array $oldData, array $newData): void
    {
        $this->logActivity(
            action: 'update',
            modelType: $modelType,
            modelId: $modelId,
            description: "Updated {$modelType} with ID {$modelId}",
            changes: ['old' => $oldData, 'new' => $newData]
        );
    }

    /**
     * Log delete activity
     */
    protected function logDelete(string $modelType, int $modelId, $data): void
    {
        $this->logActivity(
            action: 'delete',
            modelType: $modelType,
            modelId: $modelId,
            description: "Deleted {$modelType} with ID {$modelId}",
            changes: ['deleted' => $data]
        );
    }

    /**
     * Log login activity
     */
    protected function logLogin(): void
    {
        $this->logActivity(
            action: 'login',
            description: 'User logged in'
        );
    }

    /**
     * Log logout activity
     */
    protected function logLogout(): void
    {
        $this->logActivity(
            action: 'logout',
            description: 'User logged out'
        );
    }
}
