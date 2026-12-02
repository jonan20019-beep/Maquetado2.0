
<?php

header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

require_once "conexion.php";

$metodo = $_SERVER["REQUEST_METHOD"];

try {

    switch ($metodo) {

        case "GET":

            $consulta = $conexion->query("SELECT * FROM productos");
            $productos = $consulta->fetchAll(PDO::FETCH_ASSOC);

            echo json_encode([
                "mensaje" => "Lista de productos",
                "datos" => $productos
            ]);

            break;

        case "POST":

            $datos = json_decode(file_get_contents("php://input"), true);

            $sql = "INSERT INTO productos
                    (nombre, descripcion, precio, categoria, imagen)
                    VALUES (?, ?, ?, ?, ?)";

            $consulta = $conexion->prepare($sql);

            $consulta->execute([
                $datos["nombre"],
                $datos["descripcion"],
                $datos["precio"],
                $datos["categoria"],
                $datos["imagen"]
            ]);

            echo json_encode([
                "mensaje" => "Producto registrado correctamente"
            ]);

            break;

        case "PUT":

            $datos = json_decode(file_get_contents("php://input"), true);

            $sql = "UPDATE productos SET
                    nombre = ?,
                    descripcion = ?,
                    precio = ?,
                    categoria = ?,
                    imagen = ?
                    WHERE id = ?";

            $consulta = $conexion->prepare($sql);

            $consulta->execute([
                $datos["nombre"],
                $datos["descripcion"],
                $datos["precio"],
                $datos["categoria"],
                $datos["imagen"],
                $datos["id"]
            ]);

            echo json_encode([
                "mensaje" => "Producto actualizado correctamente"
            ]);

            break;

        case "DELETE":

            $datos = json_decode(file_get_contents("php://input"), true);

            $consulta = $conexion->prepare(
                "DELETE FROM productos WHERE id = ?"
            );

            $consulta->execute([$datos["id"]]);

            echo json_encode([
                "mensaje" => "Producto eliminado correctamente"
            ]);

            break;

        default:

            http_response_code(405);

            echo json_encode([
                "mensaje" => "Método no permitido"
            ]);

    }

} catch (Exception $e) {

    http_response_code(500);

    echo json_encode([
        "error" => "Error al procesar la solicitud"
    ]);

}

?>
