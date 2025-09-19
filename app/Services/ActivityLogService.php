<?php
namespace App\Services;

use App\Models\UserActivityLog;

class ActivityLogService
{
    public function log(int $userId, string $action, string $description, Request $request = null, array $metadata = [])
    {
        $data = [
            'user_id' => $userId,
            'action' => $action,
            'description' => $description,
            'metadata' => $metadata
        ];

        if ($request) {
            $data['ip_address'] = $request->ip();
            $data['user_agent'] = $request->userAgent();
        }

        if (auth()->check()) {
            $data['performed_by'] = auth()->id();
        }

        UserActivityLog::create($data);
    }
}