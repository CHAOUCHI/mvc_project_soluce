<?php

require_once(__DIR__."/../models/ProductModel.php");

class App{
    public static function start(){
        console("Test");
        $productModel = new ProductModel();
        $productModel->add("Nike",39,"haha");
        $products = $productModel->getAll();
        console($products);
        foreach($products as $product){
            // Product est du type ProductEntity
            console($product->getName());
            // attention à bien ajouter des lignes dans la table Produit
        }

        echo "App";
    }
}