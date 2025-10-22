<?php

/*
 * Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
 * Click nbfs://nbhost/SystemFileSystem/Templates/Scripting/EmptyPHP.php to edit this template
 */

/**
 * CoachAvailability Model
 * Handles coach working schedules and availability checks
 */
class CoachAvailability {

    private $conn;
    private $table = 'coach_availability';
    public $id;
    public $coach_id;
    public $day_of_week;
    public $start_time;
    public $end_time;

    public function __construct($db) {
        $this->conn = $db;
    }

    /**
     * ✅ Get all availability schedules for a coach
     */
    public function getByCoach($coach_id) {
        $query = "SELECT * FROM {$this->table} 
                  WHERE coach_id = :coach_id 
                  ORDER BY FIELD(day_of_week, 'Sunday','Monday','Tuesday','Wednesday','Thursday','Friday','Saturday')";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':coach_id', $coach_id, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * ✅ Check if a coach is available at a specific date/time
     * (Used when member selects a specific time slot)
     */
    public function isCoachAvailable($coach_id, $datetime) {
        $day = date('l', strtotime($datetime));
        $time = date('H:i:s', strtotime($datetime));

        $query = "SELECT * FROM {$this->table} 
                  WHERE coach_id = :coach_id
                    AND day_of_week = :day
                    AND start_time <= :time
                    AND end_time >= :time";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([
            ':coach_id' => $coach_id,
            ':day' => $day,
            ':time' => $time
        ]);

        return $stmt->rowCount() > 0;
    }

    /**
     * ✅ Add new availability record for a coach
     */
    public function addAvailability($coach_id, $day, $start_time, $end_time) {
        $query = "INSERT INTO {$this->table} 
                  (coach_id, day_of_week, start_time, end_time)
                  VALUES (:coach_id, :day, :start_time, :end_time)";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([
                    ':coach_id' => $coach_id,
                    ':day' => $day,
                    ':start_time' => $start_time,
                    ':end_time' => $end_time
        ]);
    }

    /**
     * ✅ Delete all availability for a coach (used for reset/update)
     */
    public function deleteByCoach($coach_id) {
        $query = "DELETE FROM {$this->table} WHERE coach_id = :coach_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':coach_id', $coach_id, PDO::PARAM_INT);
        return $stmt->execute();
    }

    /**
     * 🕒 Get all available time slots for a given coach & date
     * Returns the start/end range for the day
     */
    public function getAvailableSlots($coach_id, $date) {
        $day = date('l', strtotime($date));

        $query = "SELECT start_time, end_time FROM {$this->table}
                  WHERE coach_id = :coach_id AND day_of_week = :day";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([
            ':coach_id' => $coach_id,
            ':day' => $day
        ]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * 🚫 Check if a coach already has a booking at a specific time
     * Prevents double-booking or overlapping sessions
     */
    public function hasBookingConflict($coach_id, $datetime) {
        $query = "SELECT 1 FROM bookings 
                  WHERE coach_id = :coach_id 
                    AND booking_date = :datetime 
                    AND status IN ('Pending', 'Confirmed')";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([
            ':coach_id' => $coach_id,
            ':datetime' => $datetime
        ]);

        return $stmt->rowCount() > 0;
    }

    /**
     * 🧠 Combined method to check full availability (time + conflicts)
     */
    public function canBookSlot($coach_id, $datetime) {
        // Check time validity
        if (!$this->isCoachAvailable($coach_id, $datetime)) {
            return false; // Coach not available that day/time
        }

        // Check if another booking exists at that time
        if ($this->hasBookingConflict($coach_id, $datetime)) {
            return false; // Conflict with another booking
        }

        return true;
    }
}
