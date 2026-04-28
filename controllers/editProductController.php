<?php
require_once '../config/connect_db.php';
require_once '../models/productManager.php';
require_once '../models/fileUploader.php';

if (isset($_POST['submit'])) {
    $id = $_POST['id'];
    $nom = htmlspecialchars($_POST['nom']);
    $prix = $_POST['prix'];
    $category_id = $_POST['category_id'];
    $old_image = $_POST['old_image_url']; 

    $productManager = new ProductManager();
    $uploader = new FileUploader();

    if (isset($_FILES['image_maillot']) && $_FILES['image_maillot']['error'] === 0) {
        $new_image = $uploader->upload($_FILES['image_maillot'], '../view/images of products/');
        $image_to_save = $new_image ? $new_image : $old_image;
    } else {
        $image_to_save = $old_image;
    }

    $result = $productManager->update($id, $nom, $prix, $image_to_save, $category_id);

    if ($result) {
        header("Location: ../view/catalogue.php?status=updated");
        exit();
    } else {
        echo "Erreur lors de la mise à jour.";
    }
}