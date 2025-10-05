<?php

namespace App\Models;

use PDO;
use PDOException;
use App\Models\DatabaseConnection;

class UserAuthentication extends DatabaseConnection
{
    protected $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function register($username, $email, $password)
    {
        $sql = "INSERT INTO users (username, email, password) 
                VALUES (:username, :email, :password)";

        try {
            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(':username', $username);
            $stmt->bindParam(':email', $email);
            $stmt->bindParam(':password', $password);
            return $stmt->execute();
        } catch (PDOException $e) {
            return $e->getMessage();
        }
    }


 public function login($email, $password)
    {
        $sql = "SELECT * FROM users WHERE email = :email";

        try {
            $stmt = $this->db->prepare($sql);
            $stmt->bindValue(':email', $email, PDO::PARAM_STR);
            $stmt->execute();

            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($user && password_verify($password, $user['password'])){
                return $user;
            }
            return false;

        } catch(PDOException $e) {
            echo "Connection failed: " . $e->getMessage();
            exit;
        }
    }

}
