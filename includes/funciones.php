<?php
function obtenerProductos() {
    try {
        require 'config/database.php';
        $db = conectarDB();

        $sql = "SELECT nombre, descripcion, precio, imagen_url FROM productos_menu";
        $result = mysqli_query($db, $sql);

        if (!$result) {
            throw new Exception("Error en la consulta: " . mysqli_error($db));
        }

        return $result;

    } catch (Throwable $th) {
        echo "Error al obtener los productos: " . $th->getMessage();
        exit;
    }
}
