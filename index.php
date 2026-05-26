<?php
require_once 'Router.php';
require_once 'ArticlesController.php';

$router = new Router();

$router->add('/',           'ArticlesController', 'index');
$router->add('/show/$id',   'ArticlesController', 'show');

$url = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$url = str_replace('/articles', '', $url);
if ($url === '') $url = '/';

$router->run($url);
?>
