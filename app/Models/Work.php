<?php

namespace App\Models;

use PDO;

class Work
{
    protected $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    // Get all works
    public function all()
    {
        $stmt = $this->pdo->query("SELECT * FROM works ORDER BY id DESC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Find single work by id
    public function find($id)
    {
        $stmt = $this->pdo->prepare("SELECT * FROM works WHERE id = :id LIMIT 1");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Create new work
    public function create($title, $category, $image)
    {
        $stmt = $this->pdo->prepare("INSERT INTO works (title, category, image) VALUES (:title, :category, :image)");
        return $stmt->execute([
            'title' => $title,
            'category' => $category,
            'image' => $image
        ]);
    }

    // Update work
    public function update($id, $title, $category, $image)
    {
        $stmt = $this->pdo->prepare("UPDATE works SET title = :title, category = :category, image = :image WHERE id = :id");
        return $stmt->execute([
            'id'   => $id,
            'title' => $title,
            'category' => $category,
            'image' => $image
        ]);
    }

    // Delete work
    public function delete($id)
    {
        $stmt = $this->pdo->prepare("DELETE FROM works WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }
}


