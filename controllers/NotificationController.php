<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

class NotificationController {
    // Action: danh sách thông báo
    public function list() {
        $userId = $_SESSION['user_id'] ?? null;
        $notifications = $_SESSION['notifications'][$userId] ?? [];

        include "views/notification/list.php";
    }

    // Action: đánh dấu thông báo đã đọc
    public function markAsRead() {
        $userId = $_SESSION['user_id'] ?? null;
        $id = $_GET['id'] ?? null;

        if ($userId && $id !== null && isset($_SESSION['notifications'][$userId][$id])) {
            // Đánh dấu thông báo đã đọc
            $_SESSION['notifications'][$userId][$id]['is_read'] = true;
        }

        header("Location: Main.php?controller=notification&action=list");
        exit;
    }
}
