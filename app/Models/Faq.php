<?php

namespace App\Models;

use PDO;

class Faq
{
    protected $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function all()
    {
        $stmt = $this->db->query('SELECT * FROM faqs ORDER BY id DESC');
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function find($id)
    {
        
        $stmt = $this->db->prepare('SELECT * FROM faqs WHERE id = :id');
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function store($question, $answer)
    {
        $sql = 'INSERT INTO faqs (question, answer) 
                VALUES (:question, :answer)';
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':question', $question, PDO::PARAM_STR);
        $stmt->bindValue(':answer', $answer, PDO::PARAM_STR);
        
        return $stmt->execute();
    }

    public function update($id, $question, $answer)
    {
        $sql = 'UPDATE faqs SET question = :question, answer = :answer
                WHERE id = :id';
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->bindValue(':question', $question, PDO::PARAM_STR);
        $stmt->bindValue(':answer', $answer, PDO::PARAM_STR);
        
        return $stmt->execute();
    }

    public function delete($id)
    {
        
        $stmt = $this->db->prepare('DELETE FROM faqs WHERE id = :id');
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
    }
}