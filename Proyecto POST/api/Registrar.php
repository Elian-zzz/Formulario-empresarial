<?php

class empresa
{

    private $conn;

    public function __construct($bd)
    {
        $this->conn = $bd;
    }

    public function insertarProveedor($nombre, $razonSocial, $email, $telefono, $producto)
    {

        // insert into registroEmpresas(nombreProveedor,razonSocial,email,telefono, producto) values("Elian","Lexus corp.", "cosete@gmail.com", 22119288 , "Insumos");

        $query = "INSERT INTO registroEmpresas(nombreProveedor,razonSocial,email,telefono, producto) VALUES (:nombre, :razonSocial, :email, :telefono, :producto);";

        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(":nombre", $nombre, PDO::PARAM_STR);

        $stmt->bindParam(":razonSocial", $razonSocial, PDO::PARAM_STR);

        $stmt->bindParam(":email", $email, PDO::PARAM_STR);

        $stmt->bindParam(":telefono", $telefono, PDO::PARAM_STR);

        $stmt->bindParam(":producto", $producto, PDO::PARAM_STR);

        if ($stmt->execute()) {
            return ["estado" => "ok", "mensaje" => "Proveedor registrado con éxito."];
        }
        return false;
    }
}




// Establece el tipo de contenido de la respuesta como JSON y la codificación de caracteres como UTF-8
header('Content-Type: application/json; charset=utf-8');
// Permite solicitudes desde cualquier origen (CORS)
header('Access-Control-Allow-Origin: *');
// Permite los métodos POST y OPTIONS para esta API
header('Access-Control-Allow-Methods: POST, OPTIONS');
// Permite el encabezado Content-Type en las solicitudes
header('Access-Control-Allow-Headers: Content-Type');

require_once 'Conexion.php';
$database = new Conexion();
$db = $database->conectar();
$conexion = new empresa($db);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    // Si no es POST, responde con código 405 (Método no permitido)
    http_response_code(405);
    // Devuelve un mensaje de error en formato JSON
    echo json_encode(["estado" => "error", "mensaje" => "Método no permitido."]);
    // Termina la ejecución del script
    exit;
}

// Lee el cuerpo de la solicitud (request) en formato JSON
$body = file_get_contents("php://input");
// Decodifica el JSON recibido a un array asociativo de PHP
$data = json_decode($body, true);

/* Verifica que los campos  nombre,
    razonSocial
    email
    telefono
    producto
*/

# Verificar que todos los campos requeridos estén presentes
$requeridos = ["nombre", "razonSocial", "email", "telefono", "producto"];
foreach ($requeridos as $field) {
    if (!isset($data[$field])) {
        http_response_code(400);
        echo json_encode(["mensaje" => "Campo '$field' es requerido"]);
        return;
    }
}
# verificar que no estén vacíos
if (
    empty($data['nombre']) ||
    empty($data['razonSocial']) ||
    empty($data['email']) ||
    empty($data['telefono']) ||
    empty($data['producto'])
) {
    // Si algún campo está vacío, responde con código 400 (Bad Request)
    http_response_code(400);
    // Devuelve un mensaje de error en formato JSON
    echo json_encode(["estado" => "error", "mensaje" => "Todos los campos son obligatorios."]);
    // Termina la ejecución del script
    exit;
}

// Valida que el campo 'email' tenga un formato de correo electrónico válido
if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
    // Si el formato no es válido, responde con código 400
    http_response_code(400);
    // Devuelve un mensaje de error en formato JSON
    echo json_encode(["estado" => "error", "mensaje" => "El formato del correo no es válido."]);
    // Termina la ejecución del script
    exit;
}

// Validar tipo de datos
if (!is_numeric($data["telefono"])) {
    http_response_code(400);
    echo json_encode(["mensaje" => "Campo 'telefono' debe ser numérico"]);
    return;
}

if (strlen($data["telefono"]) !== 8) {
    http_response_code(400);
    echo json_encode(["mensaje" => "Campo 'telefono' debe tener 8 dígitos"]);
    return;
}

if ($data["producto"] != "materia_prima" && $data["producto"] != "insumos" && $data["producto"] != "equipamiento" && $data["producto"] != "servicios" && $data["producto"] != "tecnologia" && $data["producto"] != "logistica" && $data["producto"] != "otros") {
    http_response_code(400);
    echo json_encode(["mensaje" => "Campo 'producto' inválido"]);
    return;
}

$nombre = $data["nombre"];
$razonSocial = $data["razonSocial"];
$email = $data["email"];
$telefono = intval($data["telefono"]);
$producto = $data["producto"];

try {
    //code...
    $resultado = $conexion->insertarProveedor($nombre, $razonSocial, $email, $telefono, $producto);
    if ($resultado) {
        http_response_code(201);
        echo json_encode($resultado);
    } else {
        http_response_code(500);
        echo json_encode(["mensaje" => "Error al registrar proveedor"]);
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(["mensaje" => "Error en el servidor", "error" => $e->getMessage()]);
}
