<?php
require_once '../config/connect_db.php';
require_once '../models/productManager.php';

$productManager = new ProductManager();


if (isset($_GET['search']) && !empty(trim($_GET['search']))) {
    $searchTerm = htmlspecialchars($_GET['search']);
    $products = $productManager->searchByName($searchTerm);
} else {
  
    $products = $productManager->getAll();
}

if (isset($_GET['search']) && !empty(trim($_GET['search']))) {
    $searchTerm = htmlspecialchars($_GET['search']);
    $products = $productManager->searchByName($searchTerm);
} else {
    $products = $productManager->getAll();
}

