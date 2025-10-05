<?php

namespace App\Models;

use PDO;

class Social
{
    protected $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function find($id)
    {
        $stmt = $this->db->prepare('SELECT * FROM socials WHERE id = :id');
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }


    public function update($id, $facebook, $twitter, $github, $linkedin, $instagram)
    {
        $sql = 'UPDATE socials SET facebook = :facebook, twitter = :twitter, github = :github, linkedin = :linkedin, instagram = :instagram 
                WHERE id = :id';
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->bindValue(':facebook', $facebook, PDO::PARAM_STR);
        $stmt->bindValue(':twitter', $twitter, PDO::PARAM_STR);
        $stmt->bindValue(':github', $github, PDO::PARAM_STR);
        $stmt->bindValue(':linkedin', $linkedin, PDO::PARAM_STR);
        $stmt->bindValue(':instagram', $instagram, PDO::PARAM_STR);
        return $stmt->execute();
    }

}
