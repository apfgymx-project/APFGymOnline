<?php

class Carousel {

    private $conn;
    private $table = "carousels";

    public function __construct($db) {
        $this->conn = $db;
    }

    public function getAll() {
        $query = "SELECT * FROM {$this->table} ORDER BY id DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id) {
        $query = "SELECT * FROM {$this->table} WHERE id = :id LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create($data) {
        $query = "INSERT INTO {$this->table} (image, title, caption) VALUES (:image, :title, :caption)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":image", $data['image']);
        $stmt->bindParam(":title", $data['title']);
        $stmt->bindParam(":caption", $data['caption']);
        return $stmt->execute();
    }

    public function update($data) {
        $query = "UPDATE " . $this->table_name . " 
              SET title=:title, caption=:caption, image=:image 
              WHERE id=:id";
        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(":id", $data['id']);
        $stmt->bindParam(":title", $data['title']);
        $stmt->bindParam(":caption", $data['caption']);
        $stmt->bindParam(":image", $data['image']);

        return $stmt->execute();
    }

    public function delete($id) {
        $query = "DELETE FROM {$this->table} WHERE id=:id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $id);
        return $stmt->execute();
    }
}
