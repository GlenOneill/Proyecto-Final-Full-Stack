<?php
require_once 'db.php';
require_login(); // Protege el panel de administración

$mensaje = '';
$error = '';

// Procesar acciones de Crear, Editar o Eliminar
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $accion = $_POST['accion'] ?? '';

    if ($accion === 'eliminar') {
        $id = (int)($_POST['id'] ?? 0);
        $stmt = $pdo->prepare("DELETE FROM planets WHERE id = ?");
        if ($stmt->execute([$id])) {
            $mensaje = "Planeta eliminado correctamente.";
        } else {
            $error = "No se pudo eliminar el planeta.";
        }
    } elseif ($accion === 'guardar') {
        $id = (int)($_POST['id'] ?? 0);
        $name = trim($_POST['name'] ?? '');
        $planet_order = (int)($_POST['planet_order'] ?? 0);
        $planet_type = trim($_POST['planet_type'] ?? '');
        $color_class = trim($_POST['color_class'] ?? '');
        $diameter_km = (float)($_POST['diameter_km'] ?? 0);
        $distance_from_sun_km = (float)($_POST['distance_from_sun_km'] ?? 0);
        $orbital_period_days = (float)($_POST['orbital_period_days'] ?? 0);
        $rotation_period_days = (float)($_POST['rotation_period_days'] ?? 0);
        $average_temp_c = (float)($_POST['average_temp_c'] ?? 0);
        $moons = (int)($_POST['moons'] ?? 0);
        $description = trim($_POST['description'] ?? '');
        $fun_fact = trim($_POST['fun_fact'] ?? '');
        $symbol = trim($_POST['symbol'] ?? '');

        if ($id > 0) {
            // Actualizar planeta existente
            $stmt = $pdo->prepare("UPDATE planets SET name=?, planet_order=?, planet_type=?, color_class=?, diameter_km=?, distance_from_sun_km=?, orbital_period_days=?, rotation_period_days=?, average_temp_c=?, moons=?, description=?, fun_fact=?, symbol=? WHERE id=?");
            if ($stmt->execute([$name, $planet_order, $planet_type, $color_class, $diameter_km, $distance_from_sun_km, $orbital_period_days, $rotation_period_days, $average_temp_c, $moons, $description, $fun_fact, $symbol, $id])) {
                $mensaje = "Planeta actualizado exitosamente.";
            } else {
                $error = "Error al actualizar el planeta.";
            }
        } else {
            // Insertar nuevo planeta
            $stmt = $pdo->prepare("INSERT INTO planets (name, planet_order, planet_type, color_class, diameter_km, distance_from_sun_km, orbital_period_days, rotation_period_days, average_temp_c, moons, description, fun_fact, symbol) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            if ($stmt->execute([$name, $planet_order, $planet_type, $color_class, $diameter_km, $distance_from_sun_km, $orbital_period_days, $rotation_period_days, $average_temp_c, $moons, $description, $fun_fact, $symbol])) {
                $mensaje = "Nuevo planeta agregado exitosamente.";
            } else {
                $error = "Error al agregar el planeta.";
            }
        }
    }
}

// Obtener planeta para editar si se pasa un ID por GET
$edit_planet = null;
if (isset($_GET['edit'])) {
    $edit_id = (int)$_GET['edit'];
    $stmt = $pdo->prepare("SELECT * FROM planets WHERE id = ?");
    $stmt->execute([$edit_id]);
    $edit_planet = $stmt->fetch();
}

// Obtener lista de todos los planetas
$stmt = $pdo->query("SELECT * FROM planets ORDER BY planet_order ASC");
$planets = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Admin (CRUD) - Astro Guide</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .admin-container { max-width: 1100px; margin: 30px auto; padding: 0 20px; color: #fff; }
        .alert-success { background: #22c55e; color: #fff; padding: 12px; border-radius: 8px; margin-bottom: 20px; text-align: center; }
        .alert-error { background: #ef4444; color: #fff; padding: 12px; border-radius: 8px; margin-bottom: 20px; text-align: center; }
        .form-card, .table-card { background: rgba(30, 41, 59, 0.6); border: 1px solid rgba(255,255,255,0.08); border-radius: 12px; padding: 25px; margin-bottom: 30px; backdrop-filter: blur(10px); }
        .form-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 15px; margin-bottom: 20px; }
        .form-group label { display: block; font-size: 0.85rem; color: #94a3b8; margin-bottom: 5px; }
        .form-group input, .form-group textarea { width: 100%; padding: 10px; background: #0f172a; border: 1px solid #334155; border-radius: 6px; color: #fff; box-sizing: border-box; }
        .form-group textarea { grid-column: 1 / -1; height: 80px; }
        .btn { padding: 10px 20px; border-radius: 6px; font-weight: bold; cursor: pointer; border: none; text-decoration: none; display: inline-block; }
        .btn-primary { background: #38bdf8; color: #0f172a; }
        .btn-primary:hover { background: #0284c7; color: #fff; }
        .btn-danger { background: #ef4444; color: #fff; font-size: 0.8rem; padding: 6px 12px; }
        .btn-edit { background: #eab308; color: #0f172a; font-size: 0.8rem; padding: 6px 12px; margin-right: 5px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; text-align: left; }
        th, td { padding: 12px; border-bottom: 1px solid rgba(255,255,255,0.08); font-size: 0.9rem; }
        th { color: #38bdf8; }
    </style>
</head>
<body>
    <header class="site-header">
  <a class="brand" href="index.php" aria-label="Astro Guide, inicio"><span class="brand-icon">✦</span> ASTRO<span>GUIDE</span> — ADMIN</a>
  
  <div style="display: flex; gap: 15px; align-items: center;">
    <a href="index.php" class="button button-ghost" style="padding: 8px 14px; font-size: 11px;">
      Ir a la página principal ↗
    </a>
    <a href="logout.php" class="button" style="padding: 8px 14px; font-size: 11px; background: rgba(239, 68, 68, 0.15); border: 1px solid rgba(239, 68, 68, 0.4); color: #ef4444;">
      Cerrar Sesión
    </a>
  </div>
</header>
    <div class="admin-container">
        <h1>Gestión del Catálogo de Planetas (CRUD)</h1>
        <p style="color: #94a3b8; margin-bottom: 25px;">Agrega, modifica o elimina planetas de la base de datos de InfinityFree.</p>

        <?php if ($mensaje): ?><div class="alert-success"><?= h($mensaje) ?></div><?php endif; ?>
        <?php if ($error): ?><div class="alert-error"><?= h($error) ?></div><?php endif; ?>

        <!-- Formulario de Crear / Editar -->
        <div class="form-card">
            <h3><?= $edit_planet ? 'Editar Planeta: ' . h($edit_planet['name']) : 'Agregar Nuevo Planeta' ?></h3>
            <form method="POST" action="admin.php" style="margin-top: 15px;">
                <input type="hidden" name="accion" value="guardar">
                <input type="hidden" name="id" value="<?= $edit_planet['id'] ?? 0 ?>">

                <div class="form-grid">
                    <div class="form-group">
                        <label>Nombre del Planeta</label>
                        <input type="text" name="name" value="<?= h($edit_planet['name'] ?? '') ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Orden (1 al 8+)</label>
                        <input type="number" name="planet_order" value="<?= (int)($edit_planet['planet_order'] ?? 1) ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Tipo (Ej: Terrestre)</label>
                        <input type="text" name="planet_type" value="<?= h($edit_planet['planet_type'] ?? '') ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Clase CSS (Ej: mercury)</label>
                        <input type="text" name="color_class" value="<?= h($edit_planet['color_class'] ?? '') ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Símbolo Astronómico</label>
                        <input type="text" name="symbol" value="<?= h($edit_planet['symbol'] ?? '') ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Diámetro (km)</label>
                        <input type="number" step="0.01" name="diameter_km" value="<?= $edit_planet['diameter_km'] ?? '' ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Distancia al Sol (km)</label>
                        <input type="number" step="0.01" name="distance_from_sun_km" value="<?= $edit_planet['distance_from_sun_km'] ?? '' ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Periodo Orbital (Días)</label>
                        <input type="number" step="0.01" name="orbital_period_days" value="<?= $edit_planet['orbital_period_days'] ?? '' ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Periodo de Rotación (Días)</label>
                        <input type="number" step="0.001" name="rotation_period_days" value="<?= $edit_planet['rotation_period_days'] ?? '' ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Temperatura Media (°C)</label>
                        <input type="number" step="0.01" name="average_temp_c" value="<?= $edit_planet['average_temp_c'] ?? '' ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Cantidad de Lunas</label>
                        <input type="number" name="moons" value="<?= (int)($edit_planet['moons'] ?? 0) ?>" required>
                    </div>
                </div>

                <div class="form-group">
                    <label>Descripción Corta / Científica</label>
                    <textarea name="description" required><?= h($edit_planet['description'] ?? '') ?></textarea>
                </div>
                <div class="form-group" style="margin-top: 15px;">
                    <label>Dato Curioso Científico</label>
                    <textarea name="fun_fact" required><?= h($edit_planet['fun_fact'] ?? '') ?></textarea>
                </div>

                <div style="margin-top: 20px; display: flex; gap: 10px;">
                    <button type="submit" class="btn btn-primary"><?= $edit_planet ? 'Actualizar Planeta' : 'Guardar Nuevo Planeta' ?></button>
                    <?php if ($edit_planet): ?>
                        <a href="admin.php" class="btn" style="background:#475569; color:#fff;">Cancelar Edición</a>
                    <?php endif; ?>
                </div>
            </form>
        </div>

        <!-- Tabla de Listado CRUD -->
        <div class="table-card">
            <h3>Planetas Registrados</h3>
            <table>
                <thead>
                    <tr>
                        <th>Orden</th>
                        <th>Símbolo</th>
                        <th>Nombre</th>
                        <th>Tipo</th>
                        <th>Lunas</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($planets as $p): ?>
                    <tr>
                        <td>0<?= $p['planet_order'] ?></td>
                        <td><strong><?= h($p['symbol']) ?></strong></td>
                        <td><?= h($p['name']) ?></td>
                        <td><?= h($p['planet_type']) ?></td>
                        <td><?= (int)$p['moons'] ?></td>
                        <td>
                            <a href="admin.php?edit=<?= $p['id'] ?>" class="btn btn-edit">Editar</a>
                            <form method="POST" action="admin.php" style="display:inline;" onsubmit="return confirm('¿Seguro que deseas eliminar este planeta?');">
                                <input type="hidden" name="accion" value="eliminar">
                                <input type="hidden" name="id" value="<?= $p['id'] ?>">
                                <button type="submit" class="btn btn-danger">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>