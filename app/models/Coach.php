<?php

class Coach {

    private $conn;
    private $table = "coaches";

    public function __construct($db) {
        $this->conn = $db;
    }

    public function getAll() {
        $sql = "SELECT * FROM {$this->table} ORDER BY created_at DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id) {
        $sql = "SELECT * FROM {$this->table} WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create($firstname, $lastname, $email, $phone, $specialty, $status) {
        $fullname = $firstname . ' ' . $lastname;
        $sql = "INSERT INTO {$this->table} (firstname, lastname, fullname, email, phone, specialty, status) 
                VALUES (:firstname, :lastname, :fullname, :email, :phone, :specialty, :status)";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
                    ':firstname' => $firstname,
                    ':lastname' => $lastname,
                    ':fullname' => $fullname,
                    ':email' => $email,
                    ':phone' => $phone,
                    ':specialty' => $specialty,
                    ':status' => $status
        ]);
    }

    public function update($id, $firstname, $lastname, $email, $phone, $specialty, $status) {
        $fullname = $firstname . ' ' . $lastname;
        $sql = "UPDATE {$this->table} SET firstname=:firstname, lastname=:lastname, fullname=:fullname,
                email=:email, phone=:phone, specialty=:specialty, status=:status WHERE id=:id";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
                    ':firstname' => $firstname,
                    ':lastname' => $lastname,
                    ':fullname' => $fullname,
                    ':email' => $email,
                    ':phone' => $phone,
                    ':specialty' => $specialty,
                    ':status' => $status,
                    ':id' => $id
        ]);
    }

    public function delete($id) {
        $sql = "DELETE FROM {$this->table} WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([':id' => $id]);
    }
}

?>
