<?php
class Product {
    private $id;
    private $nom;
    private $prix;
    private $image_url;
    private $category_id;

    public function __construct($nom, $prix, $image_url, $category_id, $id = null) {
        $this->id = $id;
        $this->nom = $nom;
        $this->prix = $prix;
        $this->image_url = $image_url;
        $this->category_id = $category_id;
    }

    public function getId() { return $this->id; }
    public function getNom() { return $this->nom; }
    public function getPrix() { return $this->prix; }
    public function getImageUrl() { return $this->image_url; }
    public function getCategoryId() { return $this->category_id; }
}