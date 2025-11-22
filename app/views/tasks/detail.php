<?php if (!$task): ?>
	<div class="card">
		<p>Tarea no encontrada.</p>
		<div style="margin-top:12px"><a class="btn" href="index.php">Volver</a></div>
	</div>
<?php else: ?>
	<div class="card status-<?= $task['status'] ?>">
		<div style="display:flex;justify-content:space-between;align-items:center;gap:12px">
			<div>
				<h2 style="margin:0;"><?= htmlspecialchars($task['title']) ?></h2>
				<small style="color:var(--muted);"><?= $task['date'] ?> — <b><?= htmlspecialchars($task['status']) ?></b></small>
			</div>
			<div class="status-dot" aria-hidden="true"></div>
		</div>

		<hr style="border:none;border-top:1px solid #eef6ff;margin:14px 0">

		<div style="color:#34495e;line-height:1.5"><?= nl2br(htmlspecialchars($task['description'])) ?></div>

		<div style="margin-top:14px" class="actions-inline">
			<a class="edit" href="index.php?action=edit&id=<?= $task['id'] ?>">Editar</a>
			<a class="delete" href="index.php?action=delete&id=<?= $task['id'] ?>" onclick="return confirm('¿Eliminar tarea?')">Eliminar</a>
			<a class="btn" href="index.php">Volver</a>
		</div>
	</div>
<?php endif; ?>
