<?php

namespace App\Models;

use PDO;

class Company
{
    protected $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    // Get all companies
    public function all()
    {
        $stmt = $this->pdo->query("SELECT * FROM companies ORDER BY id DESC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Find single company by id
    public function find($id)
    {
        $stmt = $this->pdo->prepare("SELECT * FROM companies WHERE id = :id LIMIT 1");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Create new company
    public function create($name, $logo)
    {
        $stmt = $this->pdo->prepare("INSERT INTO companies (name, logo) VALUES (:name, :logo)");
        return $stmt->execute([
            'name' => $name,
            'logo' => $logo
        ]);
    }

    // Update company
    public function update($id, $name, $logo)
    {
        $stmt = $this->pdo->prepare("UPDATE companies SET name = :name, logo = :logo WHERE id = :id");
        return $stmt->execute([
            'id'   => $id,
            'name' => $name,
            'logo' => $logo
        ]);
    }

    // Delete company
    public function delete($id)
    {
        $stmt = $this->pdo->prepare("DELETE FROM companies WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }
}

