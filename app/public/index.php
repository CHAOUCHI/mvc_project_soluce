<?php
require_once(__DIR__."/../core/App.php");

function console(mixed $data){
    ob_start();
    var_dump($data);
    $debug_data = ob_get_clean();
    file_put_contents("php://stdout",$debug_data);
}

App::start();