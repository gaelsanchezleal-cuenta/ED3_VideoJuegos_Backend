<?php
class FrontController
{
    private string $prefix;

    public function __construct() {
        $this->prefix = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/');
    }

    public function getRoute()
    {
        $uri = parse_url($_SERVER["REQUEST_URI"], PHP_URL_PATH);
        if ($this->prefix !== "" && ($uri === $this->prefix || str_starts_with($uri, $this->prefix . "/"))) {
            $route = substr($uri, strlen($this->prefix));
        } else {
            $route = $uri;
        }
        $route = "/" . trim($route, "/");

        switch ($route) {
            case "/":
            case "/portada":
                include_once("./view/static/portada.php");
                break;
            case "/inicio":
            case "/catalogo":
                ControllerVideogame::getInstance()->catalog();
                break;
            case "/lanzamientos":
                include_once("./view/lanzamientos.php");
                break;

            case "/inventario/main":
                ControllerVideogame::getInstance()->main();
                break;
            case "/inventario/new":
                ControllerVideogame::getInstance()->new();
                break;
            case "/inventario/edit":
                ControllerVideogame::getInstance()->edit();
                break;
            case "/inventario/delete":
                ControllerVideogame::getInstance()->delete();
                break;

            case "/user":
            case "/user/main":
                ControllerUser::getInstance()->main();
                break;
            case "/user/new":
                ControllerUser::getInstance()->new();
                break;
            case "/user/edit":
                ControllerUser::getInstance()->edit();
                break;
            case "/user/delete":
                ControllerUser::getInstance()->delete();
                break;

            case "/login":
            case "/user/login":
                ControllerUser::getInstance()->login();
                break;
            case "/logout":
            case "/user/logout":
                ControllerUser::getInstance()->logout();
                break;

            default:
                ControllerVideogame::getInstance()->catalog();
                break;
        }
    }
}