<?php
namespace App\Models;

use App\Core\Database;
use PDO;

class Client
{
    protected $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    public function findByGoogleId($googleId)
    {
        $stmt = $this->db->prepare("SELECT * FROM clients WHERE google_id = :google_id");
        $stmt->execute(['google_id' => $googleId]);
        return $stmt->fetch();
    }

    public function find($id)
    {
        $stmt = $this->db->prepare("SELECT * FROM clients WHERE id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    public function createOrUpdate($data)
    {
        $existing = $this->findByGoogleId($data['google_id']);
        if ($existing) {
            $sql = "UPDATE clients SET name = :name, email = :email, avatar_url = :avatar_url, last_login = NOW() WHERE google_id = :google_id";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([
                'name' => $data['name'],
                'email' => $data['email'],
                'avatar_url' => $data['avatar_url'],
                'google_id' => $data['google_id']
            ]);
            return $existing['id'];
        }
        else {
            $sql = "INSERT INTO clients (google_id, name, email, avatar_url, last_login) VALUES (:google_id, :name, :email, :avatar_url, NOW())";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([
                'google_id' => $data['google_id'],
                'name' => $data['name'],
                'email' => $data['email'],
                'avatar_url' => $data['avatar_url']
            ]);
            return $this->db->lastInsertId();
        }
    }
}
