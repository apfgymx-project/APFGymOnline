<?php

// app/models/Appointment.php

class Appointment {

    private $conn;
    private $table = 'appointments';

    public function __construct($db) {
        $this->conn = $db;
    }

    // create appointment (date = 'YYYY-mm-dd', time = 'HH:MM:SS')
    public function create($member_id, $coach_id, $appointment_date, $appointment_time) {
        $sql = "INSERT INTO {$this->table} (member_id, coach_id, appointment_date, appointment_time) 
                VALUES (:member_id, :coach_id, :appointment_date, :appointment_time)";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute(array(
                    ':member_id' => $member_id,
                    ':coach_id' => $coach_id,
                    ':appointment_date' => $appointment_date,
                    ':appointment_time' => $appointment_time
        ));
    }

    // latest appointments for member (limit optional)
    public function getLatestByMember($member_id, $limit = 10) {
        $sql = "SELECT a.*, c.fullname AS coach_name
                FROM {$this->table} a
                JOIN coaches c ON a.coach_id = c.id
                WHERE a.member_id = :member_id
                ORDER BY a.created_at DESC
                LIMIT :limit";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':member_id', $member_id, PDO::PARAM_INT);
        $stmt->bindValue(':limit', (int) $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // unread count for member
    public function getUnreadCount($member_id) {
        $sql = "SELECT COUNT(*) FROM {$this->table} WHERE member_id = :member_id AND is_read = 0";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute(array(':member_id' => $member_id));
        return (int) $stmt->fetchColumn();
    }

    // mark appointment(s) as read
    public function markAsRead($id) {
        $sql = "UPDATE {$this->table} SET is_read = 1 WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute(array(':id' => $id));
    }

    // approve / reject
    public function updateStatus($id, $status) {
        $sql = "UPDATE {$this->table} SET status = :status WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute(array(':status' => $status, ':id' => $id));
    }
}
