<?php
require_once(__DIR__."/../core/Router.php");

class App{
    public static function start(){

        console($_SERVER["REQUEST_URI"]);
        // extraire les infos de l'url
        $uri_elements = explode("/",$_SERVER["REQUEST_URI"]);
        $controllerName = $uri_elements[1] ?? "";
        $methodName = $uri_elements[2] ?? ""; // show
        $params = array_splice($uri_elements,3);

        console($controllerName);
        console($methodName);
        console($params);
        // Appel la méthode du bon controller en fonction des infos de l'url
        $controller = Router::getController($controllerName);
        $controller->view($methodName,$params); // Afficher la page !
    }
}