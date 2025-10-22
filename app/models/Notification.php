<?php

class Notification {

    private $conn;
    private $table = "notifications";

    public function __construct($db) {
        $this->conn = $db;
    }

    // Create a new notification
    public function create($user_id, $role, $member_id, $message) {
        $query = "INSERT INTO {$this->table} (user_id, role, member_id, message, status)
                  VALUES (:user_id, :role, :member_id, :message, 'unread')";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([
                    ':user_id' => $user_id,
                    ':role' => $role,
                    ':member_id' => $member_id,
                    ':message' => $message
        ]);
    }

    // Fetch notifications for a specific user or role
    public function getByUser($user_id, $role) {
        $query = "SELECT * FROM {$this->table}
                  WHERE (user_id = :user_id OR role = :role)
                  ORDER BY created_at DESC LIMIT 10";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([':user_id' => $user_id, ':role' => $role]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Count unread notifications
    public function countUnread($user_id, $role) {
        $query = "SELECT COUNT(*) FROM {$this->table}
                  WHERE (user_id = :user_id OR role = :role) AND status = 'unread'";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([':user_id' => $user_id, ':role' => $role]);
        return $stmt->fetchColumn();
    }

    // Mark notifications as read
    public function markAsRead($user_id, $role) {
        $query = "UPDATE {$this->table}
                  SET status = 'read'
                  WHERE (user_id = :user_id OR role = :role)";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([':user_id' => $user_id, ':role' => $role]);
    }
}
