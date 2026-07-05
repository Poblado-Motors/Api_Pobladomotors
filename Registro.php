<?php
// incluir la conexion
include 'db/Conexion.php';
// instanciar la conexion
$con = new Conexion();
$conexion = $con->conectar();

// Indica que la respuesta del servidor será en formato JSON.
header("Content-Type: application/json");

// Lee el cuerpo de la petición (JSON) y lo convierte en un arreglo asociativo.
$datos = json_decode(file_get_contents("php://input"), true);

// Generar de la contraseña encriptada
$passwordHash = password_hash($datos["clave"], PASSWORD_DEFAULT);

// Prepara la consulta SQL para evitar inyecciones SQL.
$sql = $conexion->prepare("
INSERT INTO clientes(cliente,vehiculo,placa,correo,telefono,fecha,clave)
VALUES(?,?,?,?,?,?,?)
");

// Ejecuta la consulta enviando los valores recibidos.
$sql->execute([

    $datos["cliente"],
    $datos["vehiculo"],
    $datos["placa"],
    $datos["correo"],
    $datos["telefono"],
    $datos["fecha"],
    $passwordHash

]);

// Devuelve una respuesta en formato JSON indicando que el re
echo json_encode([
    "mensaje"=>"Usuario registrado correctamente"
]);

?>