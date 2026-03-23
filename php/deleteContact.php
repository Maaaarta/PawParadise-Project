<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $conn = new mysqli("localhost", "root", "EwnizEv5", "PawParadise");

    if ($conn->connect_error) {
        die("Error de conexión: " . $conn->connect_error);
    }

    $id = intval($_POST['id']);
    $stmt = $conn->prepare("DELETE FROM contactos WHERE id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        echo "<script>
                alert('Contacto eliminado correctamente.');
                window.location.href = 'adminDashboard.php';
              </script>";
    } else {
        echo "Error al eliminar el contacto: " . $conn->error;
    }

    $stmt->close();
    $conn->close();
}
?>
