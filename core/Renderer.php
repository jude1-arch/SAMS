<?php

namespace Core;

use Core\Repositories\InAppNotificationRepo;
use Exception;

class Renderer
{
    public static function view(string $view, array $data = [], string $layout = 'layout', array $rawJsFiles = [])
    {
        $globalVars = [];
        $userId = session('user,id');
        if ($userId) {
            $notifRepo = new InAppNotificationRepo();
            $notifications = $notifRepo->findAllByUserId($userId);
            $unreadCount = $notifRepo->countUnreadByUserId($userId);
            $globalVars['inAppNotifications'] = [
                "notifications" => $notifications,
                "total" => count($notifications),
                "unreadCount" => $unreadCount
            ];
        }
        $data = array_merge($globalVars, $data);
        extract($data);
        $viewFile = BASE_PATH . "/partials/pages/{$view}.php";
        $jsFiles = [];
        if (count($rawJsFiles) > 0) {
            foreach ($rawJsFiles as $j) {
                $jsFiles["js"][] = BASE_URL . "/assets/js/{$j}.js";
            }
        }
        $layoutFile = BASE_PATH . "/partials/layouts/{$layout}.php";

        if (file_exists($layoutFile)) {
            include $layoutFile;
        } else {
            throw new Exception("Layout {$layout} not found on {$layoutFile}");
        }
    }
}
