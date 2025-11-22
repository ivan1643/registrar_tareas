<div class="task-form-card">
    <div class="card">
        <h2 style="margin-top:0;"><?= ($action === 'store') ? 'Nueva Tarea' : 'Editar Tarea' ?></h2>

        <?php if (!empty($errors)): ?>
        <div style="background:#ffecec;padding:10px;border-radius:8px;margin-bottom:10px;color:#8a1f1f;">
            <ul style="margin:0;padding-left:18px;">
                <?php foreach ($errors as $e): ?>
                    <li><?= $e ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
        <?php endif; ?>

        <form method="POST" action="index.php?action=<?= $action ?>">
            <label>Título:</label>
            <input type="text" name="title" value="<?= htmlspecialchars($task['title']) ?>">

            <label>Fecha:</label>
            <input type="date" name="date" value="<?= $task['date'] ?>">

            <label>Estado:</label>
            <select name="status">
                <option value="pendiente"   <?= $task['status']=='pendiente'?'selected':'' ?>>Pendiente</option>
                <option value="progreso"    <?= $task['status']=='progreso'?'selected':'' ?>>En progreso</option>
                <option value="completada"  <?= $task['status']=='completada'?'selected':'' ?>>Completada</option>
            </select>

            <label>Descripción:</label>
            <textarea name="description"><?= htmlspecialchars($task['description']) ?></textarea>

            <button class="submit" type="submit">Guardar</button>
        </form>
    </div>
</div>
