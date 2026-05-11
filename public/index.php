<?php

header("Content-Type: application/json; charset=UTF-8");

require_once '../config/Database.php';
require_once '../src/Controllers/PublicacionControlador.php';

// inicializo la conexión a traves del Singleton
$instancia = Database::obtenerInstancia();
$db = $instancia->obtenerConexion();

$controlador = new PublicacionControlador($db);

$metodo = $_SERVER['REQUEST_METHOD'];
$entrada = json_decode(file_get_contents('php://input'), true);

switch ($metodo) {
    case 'GET':
        $controlador->listar();
        break;

    case 'POST':
        $controlador->guardar($entrada);
        break;

    case 'PUT':
        $controlador->editar($entrada);
        break;

    case 'DELETE':
        $controlador->borrar($entrada);
        break;

    default:
        http_response_code(405);
        echo json_encode(["mensaje" => "Método no permitido"]);
        break;
}

?>