<div class="tasks-column">
    <?php if (empty($tasks)): ?>
        <p>No hay tareas.</p>
    <?php else: ?>
        <?php foreach ($tasks as $t): ?>
            <div class="task-item status-<?= $t['status'] ?> card">
                <div class="task-left">
                    <div class="status-dot"></div>
                    <div class="task-meta">
                        <h3 style="margin:0 0 6px 0;font-size:16px"><?= htmlspecialchars($t['title']) ?></h3>
                        <small><?= $t['date'] ?> — <b><?= htmlspecialchars($t['status']) ?></b></small>
                        <div style="margin-top:8px;color:#34495e"><?= nl2br(htmlspecialchars($t['description'])) ?></div>
                    </div>
                </div>
                <div>
                    <div class="actions-inline">
                        <a class="edit" href="index.php?action=detail&id=<?= $t['id'] ?>">Ver</a>
                        <a class="edit" href="index.php?action=edit&id=<?= $t['id'] ?>">Editar</a>
                        <a class="delete" href="index.php?action=delete&id=<?= $t['id'] ?>" onclick="return confirm('¿Eliminar tarea?')">Eliminar</a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>
