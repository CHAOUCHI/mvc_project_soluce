<?php

class NotFoundController{
    
    public function view(string $methodName,array $params = []){
        try {
            call_user_func([$this,$methodName],$params);
        } catch (\Throwable $th) {
            require_once(__DIR__."/../views/404.php");
        }
    }

}