<?php

require_once __DIR__ . '/CoachAvailability.php';

class Booking {

    private $conn;
    private $table = "bookings";

    public function __construct($db) {
        $this->conn = $db;
    }

    /**
     * Create a new booking
     * Prevents conflict and checks coach availability
     */
    public function create($member_id, $coach_id, $booking_datetime) {
        // Check if coach is available
        $availability = new CoachAvailability($this->conn);
        if (!$availability->isCoachAvailable($coach_id, $booking_datetime)) {
            return [
                'success' => false,
                'message' => 'Coach is not available at this time.'
            ];
        }

        // Check for conflicts (member or coach at the same time)
        if ($this->hasConflict($member_id, $coach_id, $booking_datetime)) {
            return [
                'success' => false,
                'message' => 'Booking conflict detected. Please choose another time.'
            ];
        }

        // Insert booking
        $query = "INSERT INTO {$this->table} (member_id, coach_id, booking_date, status)
                  VALUES (:member_id, :coach_id, :booking_date, 'Pending')";
        $stmt = $this->conn->prepare($query);
        $success = $stmt->execute([
            ':member_id' => $member_id,
            ':coach_id' => $coach_id,
            ':booking_date' => $booking_datetime
        ]);

        return [
            'success' => $success,
            'message' => $success ? 'Booking created successfully!' : 'Failed to create booking.'
        ];
    }

    /**
     * Check for booking conflicts (member or coach already booked at the same time)
     */
    private function hasConflict($member_id, $coach_id, $datetime) {
        $query = "SELECT COUNT(*) FROM {$this->table}
                  WHERE booking_date = :datetime
                  AND (
                        member_id = :member_id
                        OR coach_id = :coach_id
                      )
                  AND status IN ('Pending','Confirmed')";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([
            ':datetime' => $datetime,
            ':member_id' => $member_id,
            ':coach_id' => $coach_id
        ]);

        return $stmt->fetchColumn() > 0;
    }

    /**
     * Get all bookings for a specific member
     */
    public function getByMember($member_id) {
        $query = "SELECT b.*, c.name AS coach_name 
                  FROM {$this->table} b
                  JOIN coaches c ON b.coach_id = c.id
                  WHERE b.member_id = :member_id
                  ORDER BY b.booking_date DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":member_id", $member_id);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Get all bookings for a specific coach
     */
    public function getByCoach($coach_id) {
        $query = "SELECT b.*, m.fullname AS member_name 
                  FROM {$this->table} b
                  JOIN members m ON b.member_id = m.id
                  WHERE b.coach_id = :coach_id
                  ORDER BY b.booking_date DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":coach_id", $coach_id);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Get today's bookings (for manager dashboard)
     */
    public function getToday() {
        $today = date('Y-m-d');
        $query = "SELECT b.*, m.fullname AS member_name, c.name AS coach_name
                  FROM {$this->table} b
                  JOIN members m ON b.member_id = m.id
                  JOIN coaches c ON b.coach_id = c.id
                  WHERE DATE(b.booking_date) = :today
                  ORDER BY b.booking_date ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([':today' => $today]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Get bookings by date range (for manager dashboard)
     */
    public function getByDateRange($startDate, $endDate) {
        $query = "SELECT b.*, m.fullname AS member_name, c.name AS coach_name
                  FROM {$this->table} b
                  JOIN members m ON b.member_id = m.id
                  JOIN coaches c ON b.coach_id = c.id
                  WHERE DATE(b.booking_date) BETWEEN :startDate AND :endDate
                  ORDER BY b.booking_date ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([
            ':startDate' => $startDate,
            ':endDate' => $endDate
        ]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Get top coaches by bookings (for manager dashboard)
     */
    public function getTopCoaches($startDate, $endDate, $limit = 5) {
        $query = "SELECT c.name AS coach_name, COUNT(*) AS total_bookings
                  FROM {$this->table} b
                  JOIN coaches c ON b.coach_id = c.id
                  WHERE DATE(b.booking_date) BETWEEN :startDate AND :endDate
                  GROUP BY c.id
                  ORDER BY total_bookings DESC
                  LIMIT :limit";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':startDate', $startDate);
        $stmt->bindParam(':endDate', $endDate);
        $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
