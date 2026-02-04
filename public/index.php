<?php
require __DIR__. '/../framework/Database.php';
$db = new Database();
$routes = require __DIR__ . '/../routes/web.php';/*se conecta al sistema de rutas*/ 
$requestUri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH); /*$_SERVER['REQUEST_URI'];/*creo un metodo requestUri REQUEST_URI es para hacer peticiones: desde el index voy hacer peticiones
put/post/get/delete/patch(actualizacion parcial, solo edito un cdato en especifico)/update(actualiza todos los campos
estos metodos se ejecutan cuando hago una peticion
paso por un path paramas para saber cual es el id*/
/*Busca dentro del sistema de rutas*/
/*var_dump($requestUri);
die();*/
$route = $routes[$requestUri] ?? null; /*--dentro de mi sistema de rutas hay rutas <registradas></registradas>*/

if ($route) {
    require __DIR__ . '/../' . $route;/**retocede fuera del public y se van en la raiz y concateno . route, si le di click en inicio ingreso a la ruta de home */
}else {
    http_response_code(404);
    echo "404 Not Found";
}

