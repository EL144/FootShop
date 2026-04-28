<?php
require_once '../config/connect_db.php';

class ProductManager {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function add($nom, $prix, $image_url, $category_id) {
        $sql = "INSERT INTO products (nom, prix, image_url, category_id) VALUES (:nom, :prix, :image, :cat)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':nom' => $nom,
            ':prix' => $prix,
            ':image' => $image_url,
            ':cat' => $category_id
        ]);
    }

    public function getAll() {
        $sql = "SELECT p.*, c.nom as category_name 
                FROM products p 
                LEFT JOIN categories c ON p.category_id = c.id 
                ORDER BY p.created_at DESC";
        return $this->db->query($sql)->fetchAll();
    }


public function searchByName($name) {
    $sql = "SELECT p.*, c.nom as category_name 
            FROM products p 
            LEFT JOIN categories c ON p.category_id = c.id 
            WHERE p.nom LIKE :searchName";
    
    $stmt = $this->db->prepare($sql);

    $stmt->execute([':searchName' => '%' . $name . '%']);
    
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

public function getById($id) {
    $stmt = $this->db->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch();
}


public function update($id, $nom, $prix, $image_url, $category_id) {
    $sql = "UPDATE products SET nom = ?, prix = ?, image_url = ?, category_id = ? WHERE id = ?";
    $stmt = $this->db->prepare($sql);
    return $stmt->execute([$nom, $prix, $image_url, $category_id, $id]);
}

public function delete($id) {
    $stmt = $this->db->prepare("DELETE FROM products WHERE id = ?");
    return $stmt->execute([$id]);
}
}



