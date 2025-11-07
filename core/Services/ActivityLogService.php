<?php

namespace Core\Services;

use Core\Repositories\ActivityLogRepo;

class ActivityLogService
{
    private ActivityLogRepo $activityLogRepo;

    public function __construct()
    {
        $this->activityLogRepo = new ActivityLogRepo();
    }

    public function log(
        string $action,
        string $resource,
        ?int $resourceId = null,
        ?string $description = null,
        ?array $metadata = null,
        ?int $userId = null
    ): int {
        if ($userId === null) {
            $userId = session('user,id') ?? null;
        }

        $ipAddress = $this->getClientIpAddress();
        $userAgent = $_SERVER['HTTP_USER_AGENT'] ?? null;

        $metadataJson = null;
        if ($metadata !== null) {
            $metadataJson = json_encode($metadata);
        }

        $data = [
            'user_id' => $userId,
            'action' => strtoupper($action),
            'resource' => $resource,
            'resource_id' => $resourceId,
            'description' => $description,
            'ip_address' => $ipAddress,
            'user_agent' => $userAgent,
            'metadata' => $metadataJson
        ];

        return $this->activityLogRepo->create($data);
    }

    public function logLogin(?int $userId, string $username, bool $successful = true): int
    {
        $action = $successful ? 'LOGIN' : 'LOGIN_FAILED';
        $description = $successful
            ? "User '{$username}' logged in successfully"
            : "Failed login attempt for user '{$username}'";

        return $this->log($action, 'User', $userId, $description, null, $userId);
    }

    public function logLogout(int $userId, string $username): int
    {
        return $this->log(
            'LOGOUT',
            'User',
            $userId,
            "User '{$username}' logged out",
            null,
            $userId
        );
    }

    public function logCreate(string $resource, int $resourceId, ?array $data = null): int
    {
        $description = "Created new {$resource} with ID {$resourceId}";
        return $this->log('CREATE', $resource, $resourceId, $description, $data);
    }

    public function logUpdate(string $resource, int $resourceId, ?array $oldData = null, ?array $newData = null): int
    {
        $description = "Updated {$resource} with ID {$resourceId}";
        $metadata = [];

        if ($oldData !== null) {
            $metadata['old_values'] = $oldData;
        }

        if ($newData !== null) {
            $metadata['new_values'] = $newData;
        }

        return $this->log('UPDATE', $resource, $resourceId, $description, $metadata);
    }

    public function logDelete(string $resource, int $resourceId, ?array $data = null): int
    {
        $description = "Deleted {$resource} with ID {$resourceId}";
        return $this->log('DELETE', $resource, $resourceId, $description, $data);
    }

    public function logApplicationApproval(int $applicationId, string $studentName): int
    {
        return $this->log(
            'APPROVE',
            'Application',
            $applicationId,
            "Approved scholarship application for {$studentName}"
        );
    }

    public function logApplicationRejection(int $applicationId, string $studentName, ?string $reason = null): int
    {
        $description = "Rejected scholarship application for {$studentName}";
        if ($reason) {
            $description .= " - Reason: {$reason}";
        }

        $metadata = $reason ? ['rejection_reason' => $reason] : null;

        return $this->log(
            'REJECT',
            'Application',
            $applicationId,
            $description,
            $metadata
        );
    }

    public function logFileUpload(string $filename, string $resource, ?int $resourceId = null): int
    {
        return $this->log(
            'UPLOAD',
            $resource,
            $resourceId,
            "Uploaded file: {$filename}",
            ['filename' => $filename]
        );
    }

    public function logFileDownload(string $filename, string $resource, ?int $resourceId = null): int
    {
        return $this->log(
            'DOWNLOAD',
            $resource,
            $resourceId,
            "Downloaded file: {$filename}",
            ['filename' => $filename]
        );
    }

    public function logPasswordChange(int $userId, string $username): int
    {
        return $this->log(
            'PASSWORD_CHANGE',
            'User',
            $userId,
            "Password changed for user '{$username}'",
            null,
            $userId
        );
    }

    public function logUserStatusChange(int $userId, string $username, bool $isActive): int
    {
        $action = $isActive ? 'ACTIVATE' : 'DEACTIVATE';
        $description = $isActive
            ? "Activated user '{$username}'"
            : "Deactivated user '{$username}'";

        return $this->log($action, 'User', $userId, $description);
    }

    public function logSystemEvent(string $event, ?string $description = null, ?array $metadata = null): int
    {
        return $this->log(
            'SYSTEM',
            'System',
            null,
            $description ?? "System event: {$event}",
            $metadata
        );
    }

    public function logExport(string $type, ?array $filters = null): int
    {
        $description = "Exported {$type} data";
        return $this->log(
            'EXPORT',
            'Report',
            null,
            $description,
            ['export_type' => $type, 'filters' => $filters]
        );
    }

    public function logAccessAttempt(string $resource, bool $allowed = true, ?string $reason = null): int
    {
        $action = $allowed ? 'ACCESS_GRANTED' : 'ACCESS_DENIED';
        $description = $allowed
            ? "Access granted to {$resource}"
            : "Access denied to {$resource}";

        if ($reason) {
            $description .= " - {$reason}";
        }

        return $this->log(
            $action,
            $resource,
            null,
            $description,
            $reason ? ['reason' => $reason] : null
        );
    }

    private function getClientIpAddress(): ?string
    {

        $ipKeys = [
            'HTTP_CF_CONNECTING_IP',
            'HTTP_CLIENT_IP',
            'HTTP_X_FORWARDED_FOR',
            'HTTP_X_FORWARDED',
            'HTTP_X_CLUSTER_CLIENT_IP',
            'HTTP_FORWARDED_FOR',
            'HTTP_FORWARDED',
            'REMOTE_ADDR'
        ];

        foreach ($ipKeys as $key) {
            if (array_key_exists($key, $_SERVER) === true) {
                $ip = $_SERVER[$key];
                if (strpos($ip, ',') !== false) {
                    $ip = explode(',', $ip)[0];
                }
                $ip = trim($ip);
                if (filter_var(
                    $ip,
                    FILTER_VALIDATE_IP,
                    FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE
                ) !== false) {
                    return $ip;
                }
            }
        }

        return $_SERVER['REMOTE_ADDR'] ?? null;
    }

    public function getActivityLogs(array $request): array
    {
        return $this->activityLogRepo->getAllActivityLogs($request);
    }

    public function getFilterOptions(): array
    {
        return [
            'actions' => $this->activityLogRepo->getUniqueActions(),
            'resources' => $this->activityLogRepo->getUniqueResources(),
            'users' => $this->activityLogRepo->getUsersForFilter()
        ];
    }

    public function getActivityStats(): array
    {
        return $this->activityLogRepo->getActivityStats();
    }

    public function cleanupOldLogs(int $daysToKeep = 365): int
    {
        $cutoffDate = date('Y-m-d H:i:s', strtotime("-{$daysToKeep} days"));
        return $this->activityLogRepo->deleteOlderThan($cutoffDate);
    }
}
