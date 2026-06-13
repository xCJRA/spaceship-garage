<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

require_once __DIR__ . '/controllers/SpaceshipController.php';

$controller = new SpaceshipController();
$id         = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id === 0) {
    header('Location: dashboard.php');
    exit;
}

$result = $controller->getById($id, $_SESSION['user_id']);

if (!$result['success']) {
    header('Location: dashboard.php');
    exit;
}

$ship  = $result['data'];
$error = '';
$saved = isset($_GET['new']) || isset($_GET['saved']);

// Mapa de banderas
$flags = [
    'MX' => '🇲🇽', 'US' => '🇺🇸', 'RU' => '🇷🇺',
    'CN' => '🇨🇳', 'JP' => '🇯🇵', 'EU' => '🇪🇺',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $result = $controller->update($id, $_SESSION['user_id'], $_POST);

    if ($result['success']) {
        header('Location: vehicle.php?id=' . $id . '&saved=1');
        exit;
    }

    $error = $result['error'];
    // Recargar datos actualizados del POST para no perder cambios
    $ship = array_merge($ship, $_POST);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($ship['name']) ?> — Spaceship Garage</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            background: #0a0a1a;
            color: #e0e0e0;
            font-family: 'Courier New', monospace;
            min-height: 100vh;
        }

        /* ── NAV ── */
        nav {
            background: #0d0d1f;
            border-bottom: 1px solid #1a1a3a;
            padding: 14px 32px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .nav-logo {
            font-size: 14px;
            color: #4ade80;
            text-transform: uppercase;
            letter-spacing: 2px;
        }

        .nav-right {
            display: flex;
            align-items: center;
            gap: 20px;
            font-size: 11px;
        }

        .nav-right a {
            color: #888;
            text-decoration: none;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .nav-right a:hover { color: #4ade80; }

        /* ── LAYOUT PRINCIPAL ── */
        .vehicle-wrapper {
            max-width: 1200px;
            margin: 0 auto;
            padding: 32px;
        }

        /* Título */
        .vehicle-title {
            text-align: center;
            margin-bottom: 28px;
        }

        .vehicle-title h1 {
            font-size: 18px;
            color: #ffffff;
            text-transform: uppercase;
            letter-spacing: 3px;
        }

        .vehicle-title p {
            font-size: 12px;
            color: #4ade80;
            margin-top: 4px;
        }

        /* ── PANEL PRINCIPAL ── */
        .panel {
            background: #0d0d2a;
            border: 1px solid #1a1a3a;
            border-radius: 12px;
            padding: 28px;
            display: grid;
            grid-template-columns: 220px 1fr 200px;
            gap: 24px;
            align-items: start;
        }

        /* ── COLUMNA IZQUIERDA — checklist ── */
        .checklist {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .check-item {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .check-dot {
            width: 18px;
            height: 18px;
            border-radius: 50%;
            border: 2px solid #2a2a5a;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 10px;
            flex-shrink: 0;
        }

        .check-dot.green  { border-color: #4ade80; color: #4ade80; }
        .check-dot.yellow { border-color: #facc15; color: #facc15; }
        .check-dot.orange { border-color: #f97316; color: #f97316; }

        .check-label { font-size: 10px; text-transform: uppercase; letter-spacing: 1px; }
        .check-status { font-size: 9px; color: #555; margin-top: 2px; }

        /* ── COLUMNA CENTRAL ── */
        .center-col {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 20px;
        }

        /* Gauges superiores */
        .gauges-top {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 12px;
            width: 100%;
        }

        .gauge {
            background: #111130;
            border: 1px solid #1a1a4a;
            border-radius: 8px;
            padding: 14px 12px;
            text-align: center;
        }

        .gauge-label {
            font-size: 9px;
            color: #555;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 8px;
        }

        .gauge-value {
            font-size: 22px;
            font-weight: bold;
            color: #e0e0e0;
            line-height: 1;
        }

        .gauge-value.editable {
            background: transparent;
            border: none;
            border-bottom: 1px solid #2a2a5a;
            color: #e0e0e0;
            font-family: 'Courier New', monospace;
            font-size: 20px;
            font-weight: bold;
            text-align: center;
            width: 100%;
            outline: none;
            transition: border-color 0.2s;
        }

        .gauge-value.editable:focus { border-color: #4ade80; }

        .gauge-unit {
            font-size: 10px;
            color: #555;
            margin-top: 6px;
        }

        /* Nave central */
        .ship-image {
            width: 160px;
            height: 200px;
            object-fit: contain;
            filter: drop-shadow(0 0 20px rgba(74, 222, 128, 0.2));
        }

        .ship-placeholder {
            width: 160px;
            height: 200px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 80px;
            filter: drop-shadow(0 0 20px rgba(74, 222, 128, 0.2));
        }

        /* Gauges inferiores */
        .gauges-bottom {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 12px;
            width: 100%;
        }

        /* Connections */
        .connections {
            background: #111130;
            border: 1px solid #1a1a4a;
            border-radius: 8px;
            padding: 14px;
            width: 100%;
        }

        .connections-title {
            font-size: 9px;
            color: #555;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 12px;
        }

        .conn-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 8px;
        }

        .conn-name { font-size: 11px; color: #888; }

        .conn-toggle {
            display: flex;
            align-items: center;
            gap: 6px;
            cursor: pointer;
        }

        .conn-toggle input[type="checkbox"] { display: none; }

        .toggle-track {
            width: 32px;
            height: 16px;
            background: #2a2a4a;
            border-radius: 8px;
            position: relative;
            transition: background 0.2s;
        }

        .conn-toggle input:checked + .toggle-track { background: #4ade80; }

        .toggle-thumb {
            width: 12px;
            height: 12px;
            background: #fff;
            border-radius: 50%;
            position: absolute;
            top: 2px;
            left: 2px;
            transition: left 0.2s;
        }

        .conn-toggle input:checked + .toggle-track .toggle-thumb { left: 18px; }

        .conn-status { font-size: 10px; color: #555; }
        .conn-status.on { color: #4ade80; }

        /* ── COLUMNA DERECHA — métricas ── */
        .metrics {
            display: flex;
            flex-direction: column;
            gap: 14px;
        }

        .metric-row {
            border-bottom: 1px solid #1a1a3a;
            padding-bottom: 10px;
        }

        .metric-label {
            font-size: 9px;
            color: #555;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 6px;
        }

        .metric-bar {
            height: 3px;
            background: #1a1a3a;
            border-radius: 2px;
            margin-bottom: 4px;
            overflow: hidden;
        }

        .metric-bar-fill {
            height: 100%;
            background: #4ade80;
            border-radius: 2px;
            transition: width 0.5s ease;
        }

        .metric-value {
            font-size: 13px;
            color: #e0e0e0;
            text-align: right;
        }

        .metric-input {
            background: transparent;
            border: none;
            border-bottom: 1px solid #2a2a5a;
            color: #e0e0e0;
            font-family: 'Courier New', monospace;
            font-size: 12px;
            text-align: right;
            width: 100%;
            outline: none;
            transition: border-color 0.2s;
        }

        .metric-input:focus { border-color: #4ade80; }

        /* ── INFO SECTION ── */
        .info-section {
            margin-top: 24px;
            background: #0d0d2a;
            border: 1px solid #1a1a3a;
            border-radius: 12px;
            padding: 24px 28px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 24px;
        }

        .info-block-title {
            font-size: 9px;
            color: #555;
            text-transform: uppercase;
            letter-spacing: 2px;
            margin-bottom: 16px;
            grid-column: 1 / -1;
        }

        .info-grid {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #1a1a3a;
            padding-bottom: 8px;
        }

        .info-label { font-size: 10px; color: #555; }

        .info-value {
            font-size: 12px;
            color: #e0e0e0;
            text-align: right;
        }

        .info-input {
            background: transparent;
            border: none;
            border-bottom: 1px solid #2a2a5a;
            color: #e0e0e0;
            font-family: 'Courier New', monospace;
            font-size: 12px;
            text-align: right;
            width: 140px;
            outline: none;
            transition: border-color 0.2s;
        }

        .info-input:focus { border-color: #4ade80; }

        .info-select {
            background: #111130;
            border: 1px solid #2a2a5a;
            border-radius: 4px;
            color: #e0e0e0;
            font-family: 'Courier New', monospace;
            font-size: 12px;
            padding: 4px 8px;
            outline: none;
        }

        /* ── BOTONES FOOTER ── */
        .footer-actions {
            margin-top: 24px;
            display: flex;
            gap: 12px;
            justify-content: flex-end;
        }

        .btn {
            background: #4ade80;
            color: #0d0d0d;
            border: none;
            border-radius: 4px;
            font-family: 'Courier New', monospace;
            font-size: 12px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 2px;
            padding: 12px 28px;
            cursor: pointer;
            transition: background 0.2s;
        }

        .btn:hover { background: #22c55e; }

        .btn-secondary {
            background: transparent;
            color: #888;
            border: 1px solid #2a2a4a;
            border-radius: 4px;
            font-family: 'Courier New', monospace;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 2px;
            padding: 12px 28px;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.2s;
        }

        .btn-secondary:hover { border-color: #4ade80; color: #4ade80; }

        /* ── ALERTS ── */
        .alert-success {
            background: rgba(74, 222, 128, 0.1);
            border: 1px solid #4ade80;
            border-radius: 4px;
            color: #4ade80;
            font-size: 12px;
            padding: 10px 16px;
            margin-bottom: 20px;
        }

        .alert-error {
            background: rgba(239, 68, 68, 0.1);
            border: 1px solid #ef4444;
            border-radius: 4px;
            color: #ef4444;
            font-size: 12px;
            padding: 10px 16px;
            margin-bottom: 20px;
        }

        /* ── CABIN MICS ── */
        .cabin-mics {
            text-align: center;
            font-size: 10px;
            color: #ef4444;
            text-transform: uppercase;
            letter-spacing: 2px;
            margin-top: 8px;
            animation: blink 1.5s infinite;
        }

        @keyframes blink {
            0%, 100% { opacity: 1; }
            50%       { opacity: 0.3; }
        }
    </style>
</head>
<body>

<nav>
    <div class="nav-logo">🚀 Spaceship Garage</div>
    <div class="nav-right">
        <a href="dashboard.php">← Panel</a>
        <a href="logout.php" style="color:#ef4444">[ salir ]</a>
    </div>
</nav>

<form method="POST" action="vehicle.php?id=<?= $id ?>">
<div class="vehicle-wrapper">

    <?php if ($saved): ?>
        <div class="alert-success">✓ Cambios guardados correctamente.</div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="alert-error">⚠ <?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <!-- Título -->
    <div class="vehicle-title">
        <h1>VEHICLE OVERVIEW</h1>
        <p><?= htmlspecialchars($ship['name']) ?></p>
    </div>

    <!-- Panel principal -->
    <div class="panel">

        <!-- Columna izquierda: checklist -->
        <div class="checklist">
            <div class="check-item">
                <div class="check-dot green">✓</div>
                <div>
                    <div class="check-label">All Systems Check</div>
                    <div class="check-status">Normal</div>
                </div>
            </div>
            <div class="check-item">
                <div class="check-dot green">✓</div>
                <div>
                    <div class="check-label">Rendezvous Burn Slow</div>
                    <div class="check-status">Normal</div>
                </div>
            </div>
            <div class="check-item">
                <div class="check-dot green">✓</div>
                <div>
                    <div class="check-label">Prepare Rendezvous Burn</div>
                    <div class="check-status">Normal</div>
                </div>
            </div>
            <div class="check-item">
                <div class="check-dot green">✓</div>
                <div>
                    <div class="check-label">Thermal Shield</div>
                    <div class="check-status">Applied</div>
                </div>
            </div>
            <div class="check-item">
                <div class="check-dot yellow">◉</div>
                <div>
                    <div class="check-label">Burn Go/No-Go</div>
                    <div class="check-status">Normal</div>
                </div>
            </div>
            <div class="check-item">
                <div class="check-dot orange">◉</div>
                <div>
                    <div class="check-label">Power Completion</div>
                    <div class="check-status">Awaiting</div>
                </div>
            </div>
            <div class="check-item">
                <div class="check-dot green">✓</div>
                <div>
                    <div class="check-label">Station Deck Check</div>
                    <div class="check-status">Normal</div>
                </div>
            </div>
        </div>

        <!-- Columna central -->
        <div class="center-col">

            <!-- Gauges superiores -->
            <div class="gauges-top">
                <div class="gauge">
                    <div class="gauge-label">PPO2</div>
                    <input class="gauge-value editable" type="number" step="0.01"
                        name="ppo2" value="<?= $ship['ppo2'] ?>">
                    <div class="gauge-unit">psia</div>
                </div>
                <div class="gauge">
                    <div class="gauge-label">Cabin Temp</div>
                    <input class="gauge-value editable" type="number" step="0.01"
                        name="cabin_temp" value="<?= $ship['cabin_temp'] ?>">
                    <div class="gauge-unit">°C</div>
                </div>
                <div class="gauge">
                    <div class="gauge-label">Cabin Pressure</div>
                    <input class="gauge-value editable" type="number" step="0.01"
                        name="cabin_pressure" value="<?= $ship['cabin_pressure'] ?>">
                    <div class="gauge-unit">psia</div>
                </div>
                <div class="gauge">
                    <div class="gauge-label">CO2</div>
                    <input class="gauge-value editable" type="number" step="0.01"
                        name="co2" value="<?= $ship['co2'] ?>">
                    <div class="gauge-unit">mmHg</div>
                </div>
            </div>

            <!-- Foto de la nave -->
            <?php if (!empty($ship['photo'])): ?>
                <img
                    src="uploads/<?= htmlspecialchars($ship['photo']) ?>"
                    alt="<?= htmlspecialchars($ship['name']) ?>"
                    class="ship-image"
                >
            <?php else: ?>
                <div class="ship-placeholder">🛸</div>
            <?php endif; ?>

            <div class="cabin-mics">CABIN MICS: RECORDING</div>

            <!-- Gauges inferiores -->
            <div class="gauges-bottom">
                <div class="gauge">
                    <div class="gauge-label">Loop A</div>
                    <input class="gauge-value editable" type="number" step="0.01"
                        name="loop_a" value="<?= $ship['loop_a'] ?>">
                    <div class="gauge-unit">°C</div>
                </div>
                <div class="gauge">
                    <div class="gauge-label">Loop B</div>
                    <input class="gauge-value editable" type="number" step="0.01"
                        name="loop_b" value="<?= $ship['loop_b'] ?>">
                    <div class="gauge-unit">°C</div>
                </div>
                <div class="gauge">
                    <div class="gauge-label">Net PWR 1</div>
                    <input class="gauge-value editable" type="number" step="0.01"
                        name="net_pwr1" value="<?= $ship['net_pwr1'] ?>">
                    <div class="gauge-unit">w</div>
                </div>
                <div class="gauge">
                    <div class="gauge-label">Net PWR 2</div>
                    <input class="gauge-value editable" type="number" step="0.01"
                        name="net_pwr2" value="<?= $ship['net_pwr2'] ?>">
                    <div class="gauge-unit">w</div>
                </div>
            </div>

            <!-- Connections -->
            <div class="connections">
                <div class="connections-title">Connections</div>

                <?php
                $conns = [
                    'conn_manual_rigs' => 'Manual Rigs',
                    'conn_changing'    => 'Changing',
                    'conn_airlock'     => 'Airlock',
                    'conn_wing'        => 'Wing',
                ];
                foreach ($conns as $key => $label):
                    $checked = $ship[$key] ? 'checked' : '';
                ?>
                <div class="conn-row">
                    <span class="conn-name"><?= $label ?></span>
                    <label class="conn-toggle">
                        <input type="checkbox" name="<?= $key ?>" <?= $checked ?>>
                        <div class="toggle-track">
                            <div class="toggle-thumb"></div>
                        </div>
                    </label>
                    <span class="conn-status <?= $ship[$key] ? 'on' : '' ?>">
                        <?= $ship[$key] ? 'Connected' : 'Off' ?>
                    </span>
                </div>
                <?php endforeach; ?>
            </div>

        </div>

        <!-- Columna derecha: métricas -->
        <div class="metrics">

            <?php
            $metrics = [
                ['label' => 'Inertial Velocity', 'key' => 'inertial_velocity', 'unit' => 'km/s', 'max' => 10],
                ['label' => 'Altitude',           'key' => 'altitude',          'unit' => 'km',   'max' => 500],
                ['label' => 'Apogee',             'key' => 'apogee',            'unit' => 'km',   'max' => 500],
                ['label' => 'Perigee',            'key' => 'perigee',           'unit' => 'km',   'max' => 500],
                ['label' => 'Inclination',        'key' => 'inclination',       'unit' => '°',    'max' => 180],
                ['label' => 'Range to ISS',       'key' => 'range_to_iss',      'unit' => 'km',   'max' => 100],
            ];
            foreach ($metrics as $m):
                $val     = $ship[$m['key']] ?? 0;
                $percent = min(100, ($val / $m['max']) * 100);
            ?>
            <div class="metric-row">
                <div class="metric-label"><?= $m['label'] ?></div>
                <div class="metric-bar">
                    <div class="metric-bar-fill" style="width: <?= $percent ?>%"></div>
                </div>
                <input
                    class="metric-input"
                    type="number"
                    step="0.01"
                    name="<?= $m['key'] ?>"
                    value="<?= $val ?>"
                > <span style="font-size:10px;color:#555"><?= $m['unit'] ?></span>
            </div>
            <?php endforeach; ?>

        </div>
    </div>

    <!-- INFO section -->
    <div class="info-section">
        <div class="info-block-title">// Info & General Data</div>

        <div class="info-grid">
            <div class="info-row">
                <span class="info-label">Nombre</span>
                <input class="info-input" type="text" name="name"
                    value="<?= htmlspecialchars($ship['name']) ?>" required>
            </div>
            <div class="info-row">
                <span class="info-label">Nationality</span>
                <select class="info-select" name="nationality">
                    <?php foreach ($flags as $code => $flag): ?>
                        <option value="<?= $code ?>"
                            <?= $ship['nationality'] === $code ? 'selected' : '' ?>>
                            <?= $flag ?> <?= $code ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="info-row">
                <span class="info-label">Build Year</span>
                <input class="info-input" type="number" name="build_year"
                    min="1900" max="2100" value="<?= $ship['build_year'] ?>">
            </div>
        </div>

        <div class="info-grid">
            <div class="info-row">
                <span class="info-label">Max Speed</span>
                <input class="info-input" type="number" name="max_speed"
                    value="<?= $ship['max_speed'] ?>">
            </div>
            <div class="info-row">
                <span class="info-label">Price (MXN)</span>
                <input class="info-input" type="number" step="0.01" name="price"
                    value="<?= $ship['price'] ?>">
            </div>
        </div>
    </div>

    <!-- Botones -->
    <div class="footer-actions">
        <a href="dashboard.php" class="btn-secondary">← Volver</a>
        <button type="submit" class="btn">💾 Guardar cambios</button>
    </div>

</div>
</form>

<script>
    // Actualizar texto Connected/Off en tiempo real al toggle
    document.querySelectorAll('.conn-toggle input').forEach(function(checkbox) {
        checkbox.addEventListener('change', function() {
            const status = this.closest('.conn-row').querySelector('.conn-status');
            if (this.checked) {
                status.textContent = 'Connected';
                status.classList.add('on');
            } else {
                status.textContent = 'Off';
                status.classList.remove('on');
            }
        });
    });
</script>

</body>
</html>