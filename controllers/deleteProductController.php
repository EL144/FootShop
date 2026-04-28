<?php
require_once __DIR__ . '/../config/connect_db.php';
require_once __DIR__ . '/../models/productManager.php';

if (isset($_GET['id']) && !empty($_GET['id'])) {
    $id = intval($_GET['id']);
    $manager = new ProductManager();
    
    if ($manager->delete($id)) {
        header("Location: ../view/catalogue.php?status=deleted");
        exit();
    } else {
        echo "Erreur lors de la suppression.";
    }
}