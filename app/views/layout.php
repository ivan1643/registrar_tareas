<?php
$viewPath = __DIR__ . '/' . $view . '.php';
?>
<!doctype html>
<html lang="es">
<head>
<meta charset="utf-8">
<title>Gestor de Tareas</title>
<meta name="viewport" content="width=device-width,initial-scale=1">
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="app">
    <aside class="sidebar">
        <div class="brand">
            <h1>Gestión de Tareas</h1>
        </div>
        <nav class="filters">
            <a class="chip" href="?filter=all">Todas</a>
            <a class="chip" href="?filter=pendiente">Pendientes</a>
            <a class="chip" href="?filter=progreso">En progreso</a>
            <a class="chip" href="?filter=completada">Completadas</a>
        </nav>
        <div class="sidebar-footer">
            <a class="new-btn" href="index.php?action=create">+ Nueva Tarea</a>
        </div>
    </aside>

    <main class="main">
        <header class="topbar">
            <div class="topbar-left"></div>
            <div class="topbar-right">
                <a class="btn" href="index.php">Ver Tareas</a>
            </div>
        </header>

        <section class="content">
            <?php require $viewPath; ?>
        </section>
    </main>
</div>
</body>
</html>
