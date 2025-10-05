<?php

namespace App\Models;

use PDO;

class Service
{
    protected $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    // Get all services
    public function all()
    {
        $stmt = $this->db->query('SELECT * FROM services ORDER BY id DESC');
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Find one service by ID
    public function find($id)
    {
        $stmt = $this->db->prepare('SELECT * FROM services WHERE id = :id');
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Create (store) a new service
    public function store($title, $description)
    {
        $sql = 'INSERT INTO services (title, description) 
                VALUES (:title, :description)';
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':title', $title, PDO::PARAM_STR);
        $stmt->bindValue(':description', $description, PDO::PARAM_STR);
        

        return $stmt->execute();
    }

    // Update an existing service
    public function update($id, $title, $description)
    {
        $sql = 'UPDATE services 
                   SET title = :title,
                       description = :description
                    
                 WHERE id = :id';
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->bindValue(':title', $title, PDO::PARAM_STR);
        $stmt->bindValue(':description', $description, PDO::PARAM_STR);
        

        return $stmt->execute();
    }
}

