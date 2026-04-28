<?php
require_once __DIR__ . '/../config/connect_db.php';

class UserManager {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function login($email, $password) {
        $sql = "SELECT * FROM users WHERE email = :email";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':email' => $email]);
        $user = $stmt->fetch();


        if ($user && $password == $user['password']) { 
            return $user;
        }
        return false;
    }
}