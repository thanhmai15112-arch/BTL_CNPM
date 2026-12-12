<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

class Notification {
    // Lấy danh sách thông báo của một user từ session
    public function getNotifications($userId) {
        return $_SESSION['notifications'][$userId] ?? [];
    }

    // Đánh dấu thông báo đã đọc
    public function markAsRead($userId, $id) {
        if (isset($_SESSION['notifications'][$userId][$id])) {
            $_SESSION['notifications'][$userId][$id]['is_read'] = true;
        }
    }

    // Thêm thông báo mới cho user
    public function addNotification($userId, $type, $title, $message, $link = null) {
        $_SESSION['notifications'][$userId][] = [
            'type'       => $type,
            'title'      => $title,
            'message'    => $message,
            'created_at' => date('Y-m-d H:i:s'),
            'link'       => $link,
            'is_read'    => false
        ];
    }
}
