<?php
function conectarDB() {
    try {
        $db = mysqli_connect('localhost', 'root', 'prieto3434', 'cafeteria');
        if (!$db) {
            throw new Exception("No se pudo conectar a la base de datos.");
        }
        return $db;
    } catch (Throwable $th) {
        echo "Error al conectar: " . $th->getMessage();
        exit;
    }
}



