<?php
namespace App\Models;

use App\Core\Database;
use PDO;

class Customer
{
    protected $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    public function all($filters = [])
    {
        $sql = "SELECT c.*, u.name as created_by_name FROM customers c LEFT JOIN users u ON c.created_by = u.id WHERE 1=1";
        $params = [];

        if (!empty($filters['search'])) {
            $sql .= " AND (c.name LIKE :search OR c.email LIKE :search OR c.phone LIKE :search)";
            $params['search'] = '%' . $filters['search'] . '%';
        }

        $sql .= " ORDER BY c.created_at DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function find($id)
    {
        $stmt = $this->db->prepare("SELECT * FROM customers WHERE id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    public function create($data, $userId)
    {
        $sql = "INSERT INTO customers (name, phone, email, birth_date, cpf_cnpj, address, observations, tags, created_by) VALUES (:name, :phone, :email, :birth_date, :cpf_cnpj, :address, :observations, :tags, :created_by)";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'name' => $data['name'],
            'phone' => $data['phone'] ?? null,
            'email' => $data['email'] ?? null,
            'birth_date' => $data['birth_date'] ?? null,
            'cpf_cnpj' => $data['cpf_cnpj'] ?? null,
            'address' => $data['address'] ?? null,
            'observations' => $data['observations'] ?? null,
            'tags' => $data['tags'] ?? null,
            'created_by' => $userId
        ]);
        return $this->db->lastInsertId();
    }

    public function update($id, $data)
    {
        $sql = "UPDATE customers SET name = :name, phone = :phone, email = :email, birth_date = :birth_date, cpf_cnpj = :cpf_cnpj, address = :address, observations = :observations, tags = :tags WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            'id' => $id,
            'name' => $data['name'],
            'phone' => $data['phone'] ?? null,
            'email' => $data['email'] ?? null,
            'birth_date' => $data['birth_date'] ?? null,
            'cpf_cnpj' => $data['cpf_cnpj'] ?? null,
            'address' => $data['address'] ?? null,
            'observations' => $data['observations'] ?? null,
            'tags' => $data['tags'] ?? null
        ]);
    }
}
