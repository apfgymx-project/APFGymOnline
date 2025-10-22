<?php

class User {

    private $conn;
    private $table = "user";
    public $id;
    public $username;
    public $password;
    public $firstname;
    public $lastname;
    public $fullname;
    public $role;
    public $status;
    public $profile_pic;
    public $created_at;

    public function __construct($db) {
        $this->conn = $db;
    }

    // Create User
    public function create($username, $password, $firstname, $lastname, $fullname, $role, $status) {
        $sql = "INSERT INTO user (username, password, firstname, lastname, fullname, role, status, created_at) 
            VALUES (:username, :password, :firstname, :lastname, :fullname, :role, :status, NOW())";
        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
                    ':username' => $username,
                    ':password' => $password,
                    ':firstname' => $firstname,
                    ':lastname' => $lastname,
                    ':fullname' => $fullname,
                    ':role' => $role,
                    ':status' => $status
        ]);
    }

    // Read all users with search and pagination
    public function getAll($search = '', $limit = 10, $offset = 0) {
        $query = "SELECT * FROM {$this->table} 
                  WHERE fullname LIKE :search OR username LIKE :search
                  ORDER BY id DESC
                  LIMIT :offset, :limit";

        $stmt = $this->conn->prepare($query);
        $searchTerm = "%{$search}%";

        $stmt->bindParam(':search', $searchTerm);
        $stmt->bindParam(':offset', $offset, PDO::PARAM_INT);
        $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);

        $stmt->execute();
        return $stmt;
    }

    // Count users
    public function countAll() {
        $query = "SELECT COUNT(*) as total FROM {$this->table}";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row['total'];
    }

    // Get user by ID
    public function getById($id) {
        $query = "SELECT * FROM {$this->table} WHERE id = :id LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Update user
    public function update() {
        $query = "UPDATE {$this->table} 
                  SET username = :username, firstname = :firstname, lastname = :lastname, 
                      fullname = :fullname, role = :role, status = :status, profile_pic = :profile_pic
                  WHERE id = :id";

        $stmt = $this->conn->prepare($query);
        $this->fullname = $this->firstname . " " . $this->lastname;

        $stmt->bindParam(":username", $this->username);
        $stmt->bindParam(":firstname", $this->firstname);
        $stmt->bindParam(":lastname", $this->lastname);
        $stmt->bindParam(":fullname", $this->fullname);
        $stmt->bindParam(":role", $this->role);
        $stmt->bindParam(":status", $this->status);
        $stmt->bindParam(":profile_pic", $this->profile_pic);
        $stmt->bindParam(":id", $this->id, PDO::PARAM_INT);

        return $stmt->execute();
    }

    // Delete user
    public function delete($id) {
        $query = "DELETE FROM {$this->table} WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $id, PDO::PARAM_INT);
        return $stmt->execute();
    }

    public function getByUsername($username) {
        $sql = "SELECT * FROM user WHERE username = :username LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':username' => $username]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function login($username, $password) {
        $userData = $this->getByUsername($username);
        if ($userData && password_verify($password, $userData['password'])) {
            return $userData;
        }
        return false;
    }

    // Update profile (with or without password)
    public function updateProfile($id, $fullname, $email, $specialization, $password = null) {
        if ($password) {
            $sql = "UPDATE " . $this->table . " 
                    SET fullname = ?, email = ?, specialization = ?, password = ?
                    WHERE id = ?";
            $stmt = $this->conn->prepare($sql);
            return $stmt->execute([$fullname, $email, $specialization, $password, $id]);
        } else {
            $sql = "UPDATE " . $this->table . " 
                    SET fullname = ?, email = ?, specialization = ?
                    WHERE id = ?";
            $stmt = $this->conn->prepare($sql);
            return $stmt->execute([$fullname, $email, $specialization, $id]);
        }
    }
}
