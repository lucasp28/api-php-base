<?php

// Usamos __DIR__ para que PHP sepa exactamente dónde está parado el archivo actual CORREGIDO POR GEMINI
require_once __DIR__ . '/../Models/Publicacion.php';

class PublicacionControlador {
    private $modelo;

    public function __construct($db) {
        $this->modelo = new Publicacion($db);
    }

    // GET: listar publicaciones
    public function listar() {
        $resultado = $this->modelo->leerTodo();
        $publicaciones = $resultado->fetchAll(PDO::FETCH_ASSOC);
        echo json_encode($publicaciones);
    }

    // POST: guardar publicación
    public function guardar($entrada) {
        if (isset($entrada['title'], $entrada['content'], $entrada['status'])) {
            $datos = [
                'title'   => $entrada['title'],
                'content' => $entrada['content'],
                'status'  => $entrada['status']
            ];

            if ($this->modelo->crear($datos)) {
                http_response_code(201);//codigo 201: recurso creado correctamente
                echo json_encode(["mensaje" => "Publicación creada con éxito"]);
            } else {
                http_response_code(500);
                echo json_encode(["mensaje" => "Error interno al crear"]);
            }
        } else {
            http_response_code(400);//codigo 400 "Bad Request" indica que el servidor no puede procesar la solicitud debido a un error del cliente
            echo json_encode(["mensaje" => "Datos incompletos"]);
        }
    }

    // PUT: para actualizar publicación
    public function editar($entrada) {
        // para poder actualizar necesito si o si el ID, es obligatorio!!
        if (isset($entrada['id'], $entrada['title'], $entrada['content'], $entrada['status'])) {
            if ($this->modelo->actualizar($entrada)) {
                echo json_encode(["mensaje" => "Publicación actualizada"]);
            } else {
                http_response_code(500);
                echo json_encode(["mensaje" => "Error al actualizar"]);
            }
        } else {
            http_response_code(400);
            echo json_encode(["mensaje" => "Faltan datos o ID para actualizar"]);
        }
    }

    // DELETE: borrar publicación
    public function borrar($entrada) {
        if (isset($entrada['id'])) {
            if ($this->modelo->eliminar($entrada['id'])) {
                echo json_encode(["mensaje" => "Publicación eliminada"]);
            } else {
                http_response_code(500);
                echo json_encode(["mensaje" => "Error al eliminar"]);
            }
        } else {
            http_response_code(400);
            echo json_encode(["mensaje" => "ID requerido para eliminar"]);
        }
    }
}

?>