<?php

class Member {

    private $conn;
    private $table_name = "members";

    public function __construct($db) {
        $this->conn = $db;
    }

    // Register new member
    public function register($data) {
        $query = "INSERT INTO members (last_name, first_name, middle_name, gender, birthday, email, password, photo, payment_proof, status) 
              VALUES (:last_name, :first_name, :middle_name, :gender, :birthday, :email, :password, :photo, :payment_proof, 'Pending')";

        $stmt = $this->conn->prepare($query);
        return $stmt->execute($data);
    }

    // Get member by ID
    public function getById($id) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE id = :id LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $id);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Update member profile
    public function updateProfile($id, $data) {
        $query = "UPDATE " . $this->table_name . " SET 
            last_name = :last_name,
            first_name = :first_name,
            middle_name = :middle_name,
            gender = :gender,
            birthday = :birthday,
            email = :email,
            photo = :photo
            WHERE id = :id";

        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(":last_name", $data['last_name']);
        $stmt->bindParam(":first_name", $data['first_name']);
        $stmt->bindParam(":middle_name", $data['middle_name']);
        $stmt->bindParam(":gender", $data['gender']);
        $stmt->bindParam(":birthday", $data['birthday']);
        $stmt->bindParam(":email", $data['email']);
        $stmt->bindParam(":photo", $data['photo']);
        $stmt->bindParam(":id", $id);

        return $stmt->execute();
    }

    // Approve member (Manager side)
    public function approveMember($id) {
        $query = "UPDATE " . $this->table_name . " SET status = 'Approved' WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $id);
        return $stmt->execute();
    }

    // Reject member (Manager side)
    public function rejectMember($id) {
        $query = "UPDATE " . $this->table_name . " SET status = 'Rejected' WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $id);
        return $stmt->execute();
    }

    // Get all members (for manager)
    // Get all members (for manager)
    public function getAll($status = 'All') {
        $query = "SELECT * FROM " . $this->table_name;
        if ($status != 'All') {
            $query .= " WHERE status = :status";
        }

        $stmt = $this->conn->prepare($query);
        if ($status != 'All') {
            $stmt->bindParam(':status', $status);
        }

        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getPendingMembers() {
        $query = "SELECT * FROM members WHERE status='Pending'";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function updateStatus($id, $status) {
        $query = "UPDATE " . $this->table_name . " SET status = :status WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':status', $status);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }

    public function getEmail($id) {
        $query = "SELECT email FROM members WHERE id=:id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $id);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ? $row['email'] : null;
    }

    public function getMemberById($id) {
        $query = "SELECT * FROM members WHERE id=:id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function deleteMember($id) {
        $query = "DELETE FROM " . $this->table_name . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $id);
        return $stmt->execute();
    }
}
