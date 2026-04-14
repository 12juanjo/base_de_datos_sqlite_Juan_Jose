<?php
// Paso 3: Conectar con SQLite
// Crea o abre el archivo de la base de datos local
$db = new PDO('sqlite:database.db');

// Paso 4: Crear la tabla
// Ejecuta la instrucción SQL para crear la tabla si no existe
$db->exec("CREATE TABLE IF NOT EXISTS tareas (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nombre TEXT,
    descripcion TEXT
)");

// Paso 6: Guardar datos en la base de datos
// Verifica si se envió el formulario y si el nombre no está vacío
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['nombre'])) {
    // Prepara la sentencia SQL para evitar inyecciones
    $stmt = $db->prepare("INSERT INTO tareas (nombre, descripcion) VALUES (?, ?)");
    // Ejecuta la inserción con los datos del formulario
    $stmt->execute([$_POST['nombre'], $_POST['descripcion']]);
    
    // Redirecciona a la misma página para limpiar el formulario
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro de Tareas</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; background-color: #f9f9f9; }
        .formulario { margin-bottom: 20px; padding: 20px; border: 1px solid #ccc; background: white; }
        .lista { margin-top: 20px; padding: 15px; background: white; border-radius: 5px; border: 1px solid #eee; }
    </style>
</head>
<body>

    <h2>Nueva Tarea</h2>
    <div class="formulario">
        <form method="POST">
            <input type="text" name="nombre" placeholder="Nombre de la tarea" required>
            <br><br>
            <textarea name="descripcion" placeholder="Descripción"></textarea>
            <br><br>
            <button type="submit">Guardar</button>
        </form>
    </div>

    <hr>

    <h2>Tareas Registradas</h2>
    <div class="lista">
        <?php
        // Paso 7: Mostrar las tareas guardadas
        // Consulta todos los registros de la tabla tareas
        $result = $db->query("SELECT * FROM tareas");
        foreach ($result as $row) {
            // Muestra el nombre y la descripción de la tarea
            echo "<strong>" . htmlspecialchars($row['nombre']) . "</strong>: ";
            echo htmlspecialchars($row['descripcion']) . "<br><hr>";
        }
        ?>
    </div>

</body>
</html>