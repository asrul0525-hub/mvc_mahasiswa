<?php
class User {
    private $db;

    public function __construct() {
        $this->db = new Database(); 
    }

    public function getUserByUsername($username) {
        $this->db->query("SELECT * FROM users WHERE username = :username");
        $this->db->bind('username', $username);
        return $this->db->single();
    }

    // Method baru untuk mengupdate data user
    public function updateUserData($data) {
        $query = "UPDATE users SET 
                    username = :username, 
                    role = :role 
                  WHERE id = :id";
        
        $this->db->query($query);
        $this->db->bind('id', $data['id']);
        $this->db->bind('username', $data['username']);
        $this->db->bind('role', $data['role']);
        
        return $this->db->execute();
    }

    // Method khusus untuk mengganti password (karena harus di-hash)
    public function updatePassword($id, $newPassword) {
        $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
        
        $this->db->query("UPDATE users SET password = :password WHERE id = :id");
        $this->db->bind('id', $id);
        $this->db->bind('password', $hashedPassword);
        
        return $this->db->execute();
    }
}