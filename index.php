<?php
// ============================================================
// Paso 3: Conectar con SQLite
// ============================================================
$db = new PDO('sqlite:database.db');
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// ============================================================
// Paso 4: Crear la tabla
// ============================================================
$db->exec("CREATE TABLE IF NOT EXISTS tareas (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nombre TEXT,
    descripcion TEXT
)");

// ============================================================
// Paso 6: Guardar datos en la base de datos
// ============================================================
$mensaje = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!empty($_POST['nombre'])) {
        $stmt = $db->prepare("INSERT INTO tareas (nombre, descripcion) VALUES (?, ?)");
        $stmt->execute([$_POST['nombre'], $_POST['descripcion']]);
        $mensaje = 'Tarea guardada exitosamente.';
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Tareas · SQLite</title>
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg:        #0c0c0f;
            --surface:   #13131a;
            --border:    #1f1f2e;
            --accent:    #e8ff47;
            --accent2:   #47ffe8;
            --text:      #e8e8f0;
            --muted:     #5a5a72;
            --danger:    #ff4747;
        }

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            background: var(--bg);
            color: var(--text);
            font-family: 'Syne', sans-serif;
            min-height: 100vh;
            padding: 2rem 1rem 4rem;
            background-image:
                radial-gradient(ellipse 60% 40% at 80% 10%, rgba(232,255,71,.06) 0%, transparent 60%),
                radial-gradient(ellipse 50% 50% at 10% 90%, rgba(71,255,232,.04) 0%, transparent 55%);
        }

        /* ── Header ── */
        header {
            max-width: 780px;
            margin: 0 auto 3rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 1px solid var(--border);
            padding-bottom: 1.5rem;
            animation: fadeDown .5s ease both;
        }
        .logo-mark {
            font-size: .7rem;
            font-family: 'DM Mono', monospace;
            letter-spacing: .12em;
            color: var(--muted);
            text-transform: uppercase;
        }
        .logo-mark span { color: var(--accent); }
        header h1 {
            font-size: clamp(1.6rem, 4vw, 2.2rem);
            font-weight: 800;
            letter-spacing: -.03em;
            line-height: 1;
        }
        header h1 em {
            font-style: normal;
            color: var(--accent);
        }

        /* ── Layout ── */
        .layout {
            max-width: 780px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1.5rem;
        }
        @media (max-width: 600px) {
            .layout { grid-template-columns: 1fr; }
        }

        /* ── Cards ── */
        .card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 2rem;
            animation: fadeUp .5s ease both;
        }
        .card:nth-child(2) { animation-delay: .08s; }

        .card-title {
            font-size: .68rem;
            font-family: 'DM Mono', monospace;
            letter-spacing: .14em;
            text-transform: uppercase;
            color: var(--muted);
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: .5rem;
        }
        .card-title::before {
            content: '';
            display: inline-block;
            width: 6px; height: 6px;
            border-radius: 50%;
            background: var(--accent);
        }

        /* ── Form ── */
        /* Paso 5 */
        form { display: flex; flex-direction: column; gap: 1rem; }

        label {
            font-size: .8rem;
            color: var(--muted);
            font-family: 'DM Mono', monospace;
            letter-spacing: .08em;
            margin-bottom: .3rem;
            display: block;
        }

        input[type="text"],
        textarea {
            width: 100%;
            background: var(--bg);
            border: 1px solid var(--border);
            border-radius: 10px;
            color: var(--text);
            font-family: 'DM Mono', monospace;
            font-size: .9rem;
            padding: .75rem 1rem;
            outline: none;
            transition: border-color .2s, box-shadow .2s;
            resize: vertical;
        }
        input[type="text"]:focus,
        textarea:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(232,255,71,.1);
        }
        textarea { min-height: 90px; }

        button[type="submit"] {
            margin-top: .25rem;
            padding: .85rem 1.5rem;
            background: var(--accent);
            color: #0c0c0f;
            border: none;
            border-radius: 10px;
            font-family: 'Syne', sans-serif;
            font-weight: 700;
            font-size: .9rem;
            letter-spacing: .04em;
            cursor: pointer;
            transition: transform .15s, box-shadow .15s, background .15s;
        }
        button[type="submit"]:hover {
            background: #f5ff70;
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(232,255,71,.25);
        }
        button[type="submit"]:active { transform: translateY(0); }

        /* ── Flash message ── */
        .flash {
            background: rgba(71,255,232,.08);
            border: 1px solid rgba(71,255,232,.3);
            border-radius: 8px;
            padding: .6rem 1rem;
            font-size: .82rem;
            color: var(--accent2);
            font-family: 'DM Mono', monospace;
            margin-bottom: 1rem;
        }

        /* ── Task list ── */
        .task-list { display: flex; flex-direction: column; gap: .75rem; }

        .task-item {
            background: var(--bg);
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: .9rem 1rem;
            transition: border-color .2s;
            animation: fadeUp .4s ease both;
        }
        .task-item:hover { border-color: var(--muted); }

        .task-name {
            font-weight: 700;
            font-size: .95rem;
            color: var(--accent);
            margin-bottom: .25rem;
        }
        .task-desc {
            font-family: 'DM Mono', monospace;
            font-size: .8rem;
            color: var(--muted);
            line-height: 1.5;
        }
        .task-id {
            font-family: 'DM Mono', monospace;
            font-size: .65rem;
            color: var(--border);
            margin-top: .4rem;
        }

        .empty-state {
            text-align: center;
            padding: 2rem 0;
            color: var(--muted);
            font-family: 'DM Mono', monospace;
            font-size: .8rem;
        }
        .empty-state span { display: block; font-size: 1.8rem; margin-bottom: .5rem; }

        /* ── Animations ── */
        @keyframes fadeDown {
            from { opacity: 0; transform: translateY(-16px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(16px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        /* ── Footer note ── */
        .footer-note {
            max-width: 780px;
            margin: 2rem auto 0;
            font-family: 'DM Mono', monospace;
            font-size: .65rem;
            color: var(--border);
            text-align: right;
            letter-spacing: .06em;
            animation: fadeUp .6s .3s ease both;
        }
    </style>
</head>
<body>

<!-- ── Header ── -->
<header>
    <div>
        <p class="logo-mark">proyecto_<span>sqlite</span></p>
        <h1>Gestión de <em>Tareas</em></h1>
    </div>
    <?php
    // Paso 7: contar tareas
    $total = $db->query("SELECT COUNT(*) FROM tareas")->fetchColumn();
    ?>
    <div style="text-align:right">
        <p style="font-family:'DM Mono',monospace;font-size:.65rem;color:var(--muted);letter-spacing:.1em;text-transform:uppercase">Total</p>
        <p style="font-size:2rem;font-weight:800;color:var(--accent);line-height:1"><?= $total ?></p>
    </div>
</header>

<!-- ── Main layout ── -->
<div class="layout">

    <!-- ── Paso 5: Formulario ── -->
    <div class="card">
        <p class="card-title">Nueva Tarea</p>

        <?php if ($mensaje): ?>
        <div class="flash"><?= htmlspecialchars($mensaje) ?></div>
        <?php endif; ?>

        <form method="POST">
            <div>
                <label for="nombre">Nombre</label>
                <input type="text" id="nombre" name="nombre"
                       placeholder="Ej: Revisar documentación" required>
            </div>
            <div>
                <label for="descripcion">Descripción</label>
                <textarea id="descripcion" name="descripcion"
                          placeholder="Detalla tu tarea aquí…"></textarea>
            </div>
            <button type="submit">Guardar tarea</button>
        </form>
    </div>

    <!-- ── Paso 7: Mostrar tareas ── -->
    <div class="card">
        <p class="card-title">Tareas Registradas</p>
        <div class="task-list">
            <?php
            // Paso 7
            $result = $db->query("SELECT * FROM tareas ORDER BY id DESC");
            $rows = $result->fetchAll(PDO::FETCH_ASSOC);

            if (empty($rows)): ?>
                <div class="empty-state">
                    <span>📋</span>
                    Sin tareas todavía.<br>¡Agrega la primera!
                </div>
            <?php else:
                foreach ($rows as $row): ?>
                <div class="task-item">
                    <p class="task-name"><?= htmlspecialchars($row['nombre']) ?></p>
                    <p class="task-desc"><?= htmlspecialchars($row['descripcion'] ?: '—') ?></p>
                    <p class="task-id">#<?= $row['id'] ?></p>
                </div>
            <?php endforeach;
            endif; ?>
        </div>
    </div>

</div>

<p class="footer-note">SQLite · PDO · PHP · database.db</p>

</body>
</html>
