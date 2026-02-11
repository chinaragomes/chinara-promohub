<?php
namespace App\Models;

use App\Core\Database;
use PDO;

class Promotion
{
    protected $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    public function all($filters = [])
    {
        $sql = "SELECT p.*, u.name as created_by_name FROM promotions p LEFT JOIN users u ON p.created_by = u.id WHERE 1=1";
        $params = [];

        if (!empty($filters['status'])) {
            $sql .= " AND p.status = :status";
            $params['status'] = $filters['status'];
        }

        if (isset($filters['is_public'])) {
            $sql .= " AND p.is_public = :is_public";
            $params['is_public'] = $filters['is_public'];
        }

        if (!empty($filters['search'])) {
            $sql .= " AND (p.title LIKE :search OR p.slug LIKE :search)";
            $params['search'] = '%' . $filters['search'] . '%';
        }

        $sql .= " ORDER BY p.is_highlighted DESC, p.created_at DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function getActivePublicPromotions()
    {
        $sql = "SELECT * FROM promotions 
                WHERE status = 'active' 
                AND is_public = 1 
                AND start_date <= CURDATE() 
                AND end_date >= CURDATE()
                ORDER BY is_highlighted DESC, created_at DESC";
        return $this->db->query($sql)->fetchAll();
    }

    public function findBySlug($slug)
    {
        $stmt = $this->db->prepare("SELECT * FROM promotions WHERE slug = :slug");
        $stmt->execute(['slug' => $slug]);
        return $stmt->fetch();
    }

    public function find($id)
    {
        $stmt = $this->db->prepare("SELECT * FROM promotions WHERE id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    public function create($data, $userId)
    {
        $sql = "INSERT INTO promotions (title, slug, description, rules, start_date, end_date, image_url, status, is_highlighted, is_public, created_by) 
                VALUES (:title, :slug, :description, :rules, :start_date, :end_date, :image_url, :status, :highlighted, :public, :user)";

        $params = [
            'title' => $data['title'],
            'slug' => $data['slug'], // Assuming slug is processed before passing here
            'description' => $data['description'],
            'rules' => $data['rules'],
            'start_date' => $data['start_date'],
            'end_date' => $data['end_date'],
            'image_url' => $data['image_url'] ?? null,
            'status' => $data['status'] ?? 'draft',
            'highlighted' => isset($data['is_highlighted']) ? 1 : 0,
            'public' => isset($data['is_public']) ? 1 : 0,
            'user' => $userId
        ];

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $this->db->lastInsertId();
    }

    public function update($id, $data)
    {
        $sql = "UPDATE promotions SET 
                title = :title, 
                slug = :slug,
                description = :description, 
                rules = :rules, 
                start_date = :start_date, 
                end_date = :end_date, 
                image_url = :image_url, 
                status = :status, 
                is_highlighted = :highlighted, 
                is_public = :public 
                WHERE id = :id";

        $params = [
            'id' => $id,
            'title' => $data['title'],
            'slug' => $data['slug'],
            'description' => $data['description'],
            'rules' => $data['rules'],
            'start_date' => $data['start_date'],
            'end_date' => $data['end_date'],
            'image_url' => $data['image_url'],
            'status' => $data['status'],
            'highlighted' => isset($data['is_highlighted']) ? 1 : 0,
            'public' => isset($data['is_public']) ? 1 : 0
        ];

        $stmt = $this->db->prepare($sql);
        return $stmt->execute($params);
    }

    public function incrementViews($id, $clientId = null)
    {
        $sql = "INSERT INTO promotion_views (promotion_id, client_id) VALUES (:promo, :client)";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['promo' => $id, 'client' => $clientId]);
    }
}
