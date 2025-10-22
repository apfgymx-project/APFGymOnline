<?php

// app/models/Rating.php
class Rating {

    private $conn;
    private $table = "ratings";

    public function __construct($db) {
        $this->conn = $db;
    }

    /**
     * Get all ratings for a specific coach
     */
    public function getByCoach($coach_id) {
        $query = "
            SELECT 
                r.id,
                r.rating,
                r.comment,
                r.created_at,
                m.name AS member_name
            FROM " . $this->table . " r
            INNER JOIN members m ON r.member_id = m.id
            WHERE r.coach_id = :coach_id
            ORDER BY r.created_at DESC
        ";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':coach_id', $coach_id, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Get average rating for a coach
     */
    public function getAverageRating($coach_id) {
        $query = "
            SELECT AVG(rating) as avg_rating 
            FROM " . $this->table . " 
            WHERE coach_id = :coach_id
        ";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':coach_id', $coach_id, PDO::PARAM_INT);
        $stmt->execute();

        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ? round($row['avg_rating'], 1) : 0;
    }

    /**
     * Add a rating after a booking
     */
    public function create($booking_id, $member_id, $coach_id, $rating, $comment = null) {
        $query = "
            INSERT INTO " . $this->table . " (booking_id, member_id, coach_id, rating, comment)
            VALUES (:booking_id, :member_id, :coach_id, :rating, :comment)
        ";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':booking_id', $booking_id, PDO::PARAM_INT);
        $stmt->bindParam(':member_id', $member_id, PDO::PARAM_INT);
        $stmt->bindParam(':coach_id', $coach_id, PDO::PARAM_INT);
        $stmt->bindParam(':rating', $rating, PDO::PARAM_INT);
        $stmt->bindParam(':comment', $comment);

        return $stmt->execute();
    }

    /**
     * Check if a member has already rated a booking (prevent duplicate ratings)
     */
    public function hasRated($booking_id, $member_id) {
        $query = "
            SELECT COUNT(*) as count 
            FROM " . $this->table . " 
            WHERE booking_id = :booking_id AND member_id = :member_id
        ";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':booking_id', $booking_id, PDO::PARAM_INT);
        $stmt->bindParam(':member_id', $member_id, PDO::PARAM_INT);
        $stmt->execute();

        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row['count'] > 0;
    }
}
