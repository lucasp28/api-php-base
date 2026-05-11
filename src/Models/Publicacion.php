<?php

class Publicacion {
    private ?PDO $conexion;
    private $tabla = "posts";

    //le pasamos la conexión que obtuvimos del Singleton
    public function __construct($db) {
        $this->conexion = $db;
    }

    public function leerTodo() {
        $consulta = "SELECT * FROM " . $this->tabla . " ORDER BY id DESC";
        $sentencia = $this->conexion->prepare($consulta);
        $sentencia->execute();
        
        return $sentencia;
    }

    public function crear($datos) {
        $consulta = "INSERT INTO " . $this->tabla . " (title, content, status) VALUES (:title, :content, :status)";
        $sentencia = $this->conexion->prepare($consulta);

        //si la consulta sale bien devuelve TRUE
        return $sentencia->execute([
            'title'    => $datos['title'],
            'content' => $datos['content'],
            'status'    => $datos['status']
        ]);
    }

    public function actualizar($datos) {
        $consulta = "UPDATE " . $this->tabla . " SET title = :title, content = :content, status = :status WHERE id = :id";
        $sentencia = $this->conexion->prepare($consulta);

        return $sentencia->execute([
            'title'    => $datos['title'],
            'content' => $datos['content'],
            'status'    => $datos['status'],
            'id'        => $datos['id']
        ]);
    }

    public function eliminar($id) {
        $consulta = "DELETE FROM " . $this->tabla . " WHERE id = :id";
        $sentencia = $this->conexion->prepare($consulta);
        
        return $sentencia->execute(['id' => $id]);
    }
}

?>