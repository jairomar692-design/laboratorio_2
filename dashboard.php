<?php
session_start();
if (!isset($_SESSION['usuario_id'])) { header("Location: index.php"); exit(); }
$conn = new mysqli("localhost", "root", "", "proyecto_web");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = trim($_POST['nombre']);
    $puesto = trim($_POST['puesto']);
    $salario = $_POST['salario'];
    if (!empty($nombre) && !empty($puesto) && is_numeric($salario) && $salario > 0) {
        $stmt = $conn->prepare("INSERT INTO empleados (nombre, puesto, salario) VALUES (?, ?, ?)");
        $stmt->bind_param("ssd", $nombre, $puesto, $salario);
        $stmt->execute();
    } else { $error = "Datos inválidos"; }
}
$res = $conn->query("SELECT * FROM empleados ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel de Control</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background-color: #f4f7f6; margin: 0; padding: 20px; }
        .container { max-width: 900px; margin: auto; background: white; padding: 30px; border-radius: 12px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); }
        .header { display: flex; justify-content: space-between; align-items: center; border-bottom: 2px solid #4e54c8; padding-bottom: 10px; margin-bottom: 20px; }
        h2, h3 { color: #2d3436; margin: 0; }
        .logout { color: #ff4757; text-decoration: none; font-weight: bold; }
        
        form { display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 10px; background: #f9f9ff; padding: 20px; border-radius: 8px; margin-bottom: 30px; }
        input { padding: 10px; border: 1px solid #ddd; border-radius: 5px; }
        .btn-save { background: #4e54c8; color: white; border: none; border-radius: 5px; cursor: pointer; font-weight: bold; }
        .btn-save:hover { background: #2575fc; }

        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th { background-color: #4e54c8; color: white; padding: 12px; text-align: left; }
        td { padding: 12px; border-bottom: 1px solid #eee; }
        tr:hover { background-color: #f1f2ff; }
        .price { font-weight: bold; color: #2ed573; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>Panel de Empleados</h2>
            <a href="logout.php" class="logout">Cerrar Sesión</a>
        </div>

        <h3>Registrar Nuevo Empleado</h3>
        <form method="POST">
            <input type="text" name="nombre" placeholder="Nombre" required>
            <input type="text" name="puesto" placeholder="Puesto" required>
            <input type="number" step="0.01" name="salario" placeholder="Salario ($)" required>
            <button type="submit" class="btn-save">Guardar</button>
        </form>

        <table border="0">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Puesto</th>
                    <th>Salario</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = $res->fetch_assoc()): ?>
                    <tr>
                        <td>#<?= $row['id'] ?></td>
                        <td><?= htmlspecialchars($row['nombre']) ?></td>
                        <td><?= htmlspecialchars($row['puesto']) ?></td>
                        <td class="price">$<?= number_format($row['salario'], 2) ?></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</body>
</html>