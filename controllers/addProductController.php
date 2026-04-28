<?php

require_once '../config/connect_db.php';
require_once '../models/productManager.php';
require_once '../models/fileUploader.php';


if (isset($_POST['submit'])) {
    

    $nom = htmlspecialchars($_POST['nom']); 
    $prix = $_POST['prix'];
    $category_id = $_POST['category_id'];
    $file = $_FILES['image_maillot']; 


    $uploader = new FileUploader();
    $image_url = $uploader->upload($file, '../view/images of products/');

    if ($image_url) {

        $productManager = new ProductManager();
        $result = $productManager->add($nom, $prix, $image_url, $category_id);

        if ($result) {
   
            header("Location: ../view/catalogue.php?status=success");
            exit();
        }
    } else {
        echo "Erreur lors de l'upload de l'image.";
    }
}