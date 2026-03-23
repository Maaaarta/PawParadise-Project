<!--obtiene los contactos desde la base de datos-->
<?php
session_start();
if (!isset($_SESSION["admin_logged_in"])) {
    http_response_code(403);
    echo json_encode(["error" => "Acceso denegado"]);
    exit();
}

$conn = new mysqli("localhost", "root", "EwnizEv5", "PawParadise");

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

$sql = "SELECT * FROM contactos";
$result = $conn->query($sql);

$contacts = [];
while ($row = $result->fetch_assoc()) {
    $contacts[] = $row;
}

$conn->close();
echo json_encode($contacts);
?>
