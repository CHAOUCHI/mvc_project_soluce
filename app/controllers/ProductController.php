<?php
require_once(__DIR__."/../models/ProductModel.php");

class ProductController{
    
    public function view(string $methodName,array $params = []){
        try {
            call_user_func([$this,$methodName],$params);
        } catch (\Throwable $th) {
            require_once(__DIR__."/../views/404.php");
        }
    }

    // product/show/:id
    function show(array $params = []){
        $id = $params[0];
        $productModel = new ProductModel();
        $product = $productModel->get($id);
        $age = file_get_contents(__DIR__."/ProductController.php");

        // call view
        require_once(__DIR__."/../views/show-product.php");
    }
    // product/all/:limit
    function all(array $params = []){
        $limit = $params[0];
        console($limit);

        require_once(__DIR__."/../views/all-product.php");
    }

    // /product/delete/:id
    function delete(array $params = []){
        $id = $params[0];
        require_once(__DIR__."/../views/delete-product.php");

    }

}