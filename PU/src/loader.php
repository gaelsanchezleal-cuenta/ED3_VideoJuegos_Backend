<?php
/*
Este archivo tiene como finalidad realizar la carga de todas las clases necesarias para:
Ejecutar el proyecto
*/

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/* Cargamos controlador de vistas */
require_once("./src/FrontController.php");

/* Cargar utilidades */
require_once("./src/utils/SimpleLogger.php");   

/* Cargando persistencia */
require_once(__DIR__ . "/persistence/MyConeccion.php");

/* Cargando entidades */
require_once("./src/persistence/entity/Degree.php");
require_once("./src/persistence/entity/User.php");
// require_once("./src/persistence/entity/Student.php");

/* Cargando repositorios */
require_once("./src/persistence/repository/Repository.php");
require_once("./src/persistence/repository/RepositoryDegree.php");
require_once("./src/persistence/repository/RepositoryUser.php");
// require_once("./src/persistence/repository/RepositoryStudent.php");

/* Cargando controladores */
require_once("./src/controller/Controller.php");
require_once("./src/controller/ControllerDegree.php");
require_once("./src/controller/ControllerUser.php");
// require_once("./src/controller/ControllerStudent.php");

/* Instancias iniciales del sistema */
$logger = SimpleLogger::getInstance();
$logger->info("Se ha creado el logger con éxito");

MyConeccion::getInstance()->connect();

$frontController = new FrontController();