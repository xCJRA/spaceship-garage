<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

require_once __DIR__ . '/controllers/SpaceshipController.php';

$controller = new SpaceshipController();

// Recoger filtros del GET
$filters = [
    'search'      => $_GET['search']      ?? '',
    'nationality' => $_GET['nationality'] ?? '',
    'build_year'  => $_GET['build_year']  ?? '',
];

$result      = $controller->getAll($_SESSION['user_id'], $filters);
$deleted = isset($_GET['deleted']);
$error   = isset($_GET['error']);
$spaceships  = $result['data'];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard — Spaceship Garage</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            background-color: #0d0d0d;
            color: #e0e0e0;
            font-family: 'Courier New', monospace;
            min-height: 100vh;
        }

        /* ── NAV ── */
        nav {
            background: #111;
            border-bottom: 1px solid #1f1f1f;
            padding: 16px 32px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .nav-logo {
            font-size: 16px;
            color: #4ade80;
            text-transform: uppercase;
            letter-spacing: 2px;
        }

        .nav-right {
            display: flex;
            align-items: center;
            gap: 20px;
            font-size: 12px;
            color: #555;
        }

        .nav-right span { color: #888; }

        .nav-right a {
            color: #ef4444;
            text-decoration: none;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .nav-right a:hover { color: #f87171; }

        /* ── MAIN ── */
        main {
            max-width: 1200px;
            margin: 0 auto;
            padding: 40px 32px;
        }

        .page-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 32px;
        }

        .page-header h1 {
            font-size: 13px;
            color: #4ade80;
            text-transform: uppercase;
            letter-spacing: 2px;
        }

        .page-header p {
            font-size: 11px;
            color: #555;
            margin-top: 4px;
        }

        .btn-new {
            background: #4ade80;
            color: #0d0d0d;
            border: none;
            border-radius: 4px;
            font-family: 'Courier New', monospace;
            font-size: 11px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 2px;
            padding: 10px 20px;
            cursor: pointer;
            text-decoration: none;
            transition: background 0.2s;
        }

        .btn-new:hover { background: #22c55e; }

        /* ── FILTROS ── */
        .filters {
            background: #111;
            border: 1px solid #1f1f1f;
            border-radius: 8px;
            padding: 20px 24px;
            margin-bottom: 28px;
            display: flex;
            gap: 16px;
            flex-wrap: wrap;
            align-items: flex-end;
        }

        .filter-group {
            display: flex;
            flex-direction: column;
            gap: 6px;
            flex: 1;
            min-width: 160px;
        }

        .filter-group label {
            font-size: 10px;
            color: #555;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .filter-group input,
        .filter-group select {
            background: #0d0d0d;
            border: 1px solid #2a2a2a;
            border-radius: 4px;
            color: #e0e0e0;
            font-family: 'Courier New', monospace;
            font-size: 13px;
            padding: 8px 12px;
            outline: none;
            transition: border-color 0.2s;
        }

        .filter-group input:focus,
        .filter-group select:focus { border-color: #4ade80; }

        .filter-group select option { background: #111; }

        .btn-filter {
            background: transparent;
            border: 1px solid #4ade80;
            border-radius: 4px;
            color: #4ade80;
            font-family: 'Courier New', monospace;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 1px;
            padding: 8px 18px;
            cursor: pointer;
            transition: all 0.2s;
            white-space: nowrap;
        }

        .btn-filter:hover {
            background: #4ade80;
            color: #0d0d0d;
        }

        .btn-clear {
            background: transparent;
            border: 1px solid #333;
            border-radius: 4px;
            color: #555;
            font-family: 'Courier New', monospace;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 1px;
            padding: 8px 18px;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.2s;
            white-space: nowrap;
        }

        .btn-clear:hover { border-color: #555; color: #888; }

        /* ── GRID DE NAVES ── */
        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 20px;
        }

        .card {
            background: #111;
            border: 1px solid #1f1f1f;
            border-radius: 8px;
            overflow: hidden;
            transition: border-color 0.2s, transform 0.2s;
            text-decoration: none;
            color: inherit;
            display: block;
        }

        .card:hover {
            border-color: #4ade80;
            transform: translateY(-2px);
        }

        .card-photo {
            width: 100%;
            height: 160px;
            object-fit: cover;
            background: #0d0d0d;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 48px;
        }

        .card-photo img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .card-photo.no-photo { font-size: 48px; }

        .card-body { padding: 16px 20px; }

        .card-name {
            font-size: 14px;
            color: #e0e0e0;
            margin-bottom: 10px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .card-meta {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .card-meta span {
            font-size: 11px;
            color: #555;
        }

        .card-meta span strong { color: #888; }

        .card-footer {
            padding: 10px 20px;
            border-top: 1px solid #1a1a1a;
            font-size: 10px;
            color: #333;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        /* ── EMPTY STATE ── */
        .empty {
            text-align: center;
            padding: 80px 20px;
            color: #333;
        }

        .empty .icon { font-size: 48px; margin-bottom: 16px; }

        .empty p {
            font-size: 13px;
            margin-bottom: 24px;
            color: #444;
        }

        /* ── BADGE NACIONALIDAD ── */
        .badge {
            display: inline-block;
            background: #1a1a1a;
            border: 1px solid #2a2a2a;
            border-radius: 4px;
            font-size: 10px;
            padding: 2px 8px;
            color: #888;
            margin-bottom: 8px;
        }
    </style>
</head>
<body>

    <nav>
        <div class="nav-logo">🚀 Spaceship Garage</div>
        <div class="nav-right">
            <span>// <?= htmlspecialchars($_SESSION['name']) ?></span>
            <a href="logout.php">[ cerrar sesión ]</a>
        </div>
    </nav>

    <main>
        <?php if ($deleted): ?>
            <div style="
                background: rgba(74,222,128,0.1);
                border: 1px solid #4ade80;
                border-radius: 4px;
                color: #4ade80;
                font-size: 12px;
                padding: 10px 16px;
                margin-bottom: 20px;
                font-family: 'Courier New', monospace;
            ">✓ Nave eliminada correctamente.</div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div style="
                background: rgba(239,68,68,0.1);
                border: 1px solid #ef4444;
                border-radius: 4px;
                color: #ef4444;
                font-size: 12px;
                padding: 10px 16px;
                margin-bottom: 20px;
                font-family: 'Courier New', monospace;
            ">⚠ No se pudo eliminar la nave.</div>
        <?php endif; ?>
        <div class="page-header">
            <div>
                <h1>// Mis naves espaciales</h1>
                <p><?= count($spaceships) ?> nave(s) registrada(s)</p>
            </div>
            <a href="new-spaceship.php" class="btn-new">+ Nueva nave</a>
        </div>

        <!-- Filtros -->
        <form method="GET" action="dashboard.php">
            <div class="filters">
                <div class="filter-group">
                    <label>Buscar por nombre</label>
                    <input
                        type="text"
                        name="search"
                        placeholder="Nombre de la nave..."
                        value="<?= htmlspecialchars($filters['search']) ?>"
                    >
                </div>

                <div class="filter-group">
                    <label>Nacionalidad</label>
                    <select name="nationality">
                        <option value="">Todas</option>
                        <option value="MX" <?= $filters['nationality'] === 'MX' ? 'selected' : '' ?>>🇲🇽 México</option>
                        <option value="US" <?= $filters['nationality'] === 'US' ? 'selected' : '' ?>>🇺🇸 Estados Unidos</option>
                        <option value="RU" <?= $filters['nationality'] === 'RU' ? 'selected' : '' ?>>🇷🇺 Rusia</option>
                        <option value="CN" <?= $filters['nationality'] === 'CN' ? 'selected' : '' ?>>🇨🇳 China</option>
                        <option value="JP" <?= $filters['nationality'] === 'JP' ? 'selected' : '' ?>>🇯🇵 Japón</option>
                        <option value="EU" <?= $filters['nationality'] === 'EU' ? 'selected' : '' ?>>🇪🇺 Europa</option>
                    </select>
                </div>

                <div class="filter-group">
                    <label>Año de construcción</label>
                    <input
                        type="number"
                        name="build_year"
                        placeholder="Ej: 2023"
                        min="1900"
                        max="2100"
                        value="<?= htmlspecialchars($filters['build_year']) ?>"
                    >
                </div>

                <button type="submit" class="btn-filter">Filtrar</button>
                <a href="dashboard.php" class="btn-clear">Limpiar</a>
            </div>
        </form>

        <!-- Grid de naves -->
        <?php if (empty($spaceships)): ?>
            <div class="empty">
                <div class="icon">🚀</div>
                <p>
                    <?php if (!empty($filters['search']) || !empty($filters['nationality']) || !empty($filters['build_year'])): ?>
                        No se encontraron naves con esos filtros.
                    <?php else: ?>
                        Aún no tienes naves registradas.
                    <?php endif; ?>
                </p>
                <a href="new-spaceship.php" class="btn-new">+ Agregar primera nave</a>
            </div>
        <?php else: ?>
            <div class="grid">
                <?php foreach ($spaceships as $ship): ?>
                    <a href="vehicle.php?id=<?= $ship['id'] ?>" class="card">
                        <div class="card-photo <?= empty($ship['photo']) ? 'no-photo' : '' ?>">
                            <?php if (!empty($ship['photo'])): ?>
                                <img
                                    src="uploads/<?= htmlspecialchars($ship['photo']) ?>"
                                    alt="<?= htmlspecialchars($ship['name']) ?>"
                                >
                            <?php else: ?>
                                🛸
                            <?php endif; ?>
                        </div>
                        <div class="card-body">
                            <div class="card-name"><?= htmlspecialchars($ship['name']) ?></div>
                            <div class="badge"><?= htmlspecialchars($ship['nationality']) ?></div>
                            <div class="card-meta">
                                <span><strong>Año:</strong> <?= $ship['build_year'] ?></span>
                                <span><strong>Vel. máx:</strong> <?= number_format($ship['max_speed']) ?> km/h</span>
                                <span><strong>Precio:</strong> $<?= number_format($ship['price'], 2) ?> MXN</span>
                            </div>
                        </div>
                        <div class="card-footer">
                            Ver detalles →
                            <form method="POST" action="delete-spaceship.php"
                                onsubmit="return confirm('¿Eliminar ' + '<?= htmlspecialchars(addslashes($ship['name'])) ?>' + '? Esta acción no se puede deshacer.')"
                                style="display:inline; float:right;">
                                <input type="hidden" name="id" value="<?= $ship['id'] ?>">
                                <button type="submit" style="
                                    background: none;
                                    border: none;
                                    color: #ef4444;
                                    font-family: 'Courier New', monospace;
                                    font-size: 10px;
                                    cursor: pointer;
                                    text-transform: uppercase;
                                    letter-spacing: 1px;
                                    padding: 0;
                                ">✕ Eliminar</button>
                            </form>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </main>

</body>
</html>