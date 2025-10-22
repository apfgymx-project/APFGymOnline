<?php

/*
 * Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
 * Click nbfs://nbhost/SystemFileSystem/Templates/Scripting/EmptyPHP.php to edit this template
 */

// app/models/Availability.php
class Availability {

    private $conn;
    private $table = 'coach_availability';

    public function __construct(PDO $db) {
        $this->conn = $db;
    }

    public function getByCoach($coach_id) {
        $stmt = $this->conn->prepare("SELECT * FROM {$this->table} WHERE coach_id = ? ORDER BY FIELD(day_of_week,'Sunday','Monday','Tuesday','Wednesday','Thursday','Friday','Saturday'), start_time");
        $stmt->execute([(int) $coach_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function save($coach_id, $day, $start, $end) {
        $stmt = $this->conn->prepare("INSERT INTO {$this->table} (coach_id, day_of_week, start_time, end_time) VALUES (?, ?, ?, ?)");
        return $stmt->execute([(int) $coach_id, $day, $start, $end]);
    }

    public function delete($id, $coach_id) {
        $stmt = $this->conn->prepare("DELETE FROM {$this->table} WHERE id = ? AND coach_id = ?");
        return $stmt->execute([(int) $id, (int) $coach_id]);
    }

    public function isAvailableAt($coach_id, $datetime) {
        // $datetime = 'YYYY-MM-DD HH:MM:SS'
        $day = date('l', strtotime($datetime)); // Monday, Tuesday...
        $time = date('H:i:s', strtotime($datetime));
        $stmt = $this->conn->prepare("SELECT 1 FROM {$this->table} WHERE coach_id = ? AND day_of_week = ? AND ? BETWEEN start_time AND end_time LIMIT 1");
        $stmt->execute([(int) $coach_id, $day, $time]);
        return (bool) $stmt->fetchColumn();
    }

    // Helper to return FullCalendar businessHours structure per coach
    public function getBusinessHoursForCoach($coach_id) {
        $rows = $this->getByCoach($coach_id);
        $map = [
            'Sunday' => 0, 'Monday' => 1, 'Tuesday' => 2, 'Wednesday' => 3, 'Thursday' => 4, 'Friday' => 5, 'Saturday' => 6
        ];
        $out = [];
        foreach ($rows as $r) {
            $out[] = [
                'daysOfWeek' => [$map[$r['day_of_week']]],
                'startTime' => substr($r['start_time'], 0, 5),
                'endTime' => substr($r['end_time'], 0, 5)
            ];
        }
        return $out;
    }
}
