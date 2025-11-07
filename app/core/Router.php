<?php
require_once(__DIR__."/../controllers/ProductController.php");
require_once(__DIR__."/../controllers/NotFoundController.php");

class Router{
    public static function getController(string $controllerName){
        switch ($controllerName) {
            case 'product':
                $controller = new ProductController();
                return $controller;
            
            default:
                // 404
               $controller = new NotFoundController();
               return $controller;
                break;
        }

    }
}