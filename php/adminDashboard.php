<?php
$conn = new mysqli("localhost", "root", "EwnizEv5", "PawParadise");

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

$result = $conn->query("SELECT * FROM contactos");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestion de Contactos</title>
    <link rel="stylesheet" href="../CSS/adminDashboard.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="icon" href="../IMG/logo1.png">
</head>
<body>
<button id="volver" type="submit" onclick="window.location.href='../index.html'">Volver a Inicio</button>

    <div class="container">
        <h1>Gestion de Contactos</h1>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Correo</th>
                    <th>Teléfono</th>
                    <th>Mensaje</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= $row['id']; ?></td>
                    <td><?= $row['nombre']; ?></td>
                    <td><?= $row['correo']; ?></td>
                    <td><?= $row['telefono']; ?></td>
                    <td><?= $row['mensaje']; ?></td>
                    <td>
                        <form action="deleteContact.php" method="POST" onsubmit="return confirm('¿Estás seguro de eliminar este contacto?');">
                            <input type="hidden" name="id" value="<?= $row['id']; ?>">
                            <button id="eliminar" type="submit">Eliminar</button>
                        </form>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
<?php
$conn->close();
?>
