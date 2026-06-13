<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

require_once __DIR__ . '/controllers/SpaceshipController.php';

$error   = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $controller = new SpaceshipController();

    // Manejo de la foto
    $photo = null;
    if (!empty($_FILES['photo']['name'])) {
        $allowed    = ['image/jpeg', 'image/png', 'image/webp'];
        $maxSize    = 5 * 1024 * 1024; // 5MB
        $fileType   = $_FILES['photo']['type'];
        $fileSize   = $_FILES['photo']['size'];
        $tmpPath    = $_FILES['photo']['tmp_name'];

        if (!in_array($fileType, $allowed)) {
            $error = 'Solo se permiten imágenes JPG, PNG o WEBP.';
        } elseif ($fileSize > $maxSize) {
            $error = 'La imagen no puede pesar más de 5MB.';
        } else {
            $ext      = pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION);
            $filename = uniqid('ship_', true) . '.' . $ext;
            $dest     = __DIR__ . '/uploads/' . $filename;

            if (move_uploaded_file($tmpPath, $dest)) {
                $photo = $filename;
            } else {
                $error = 'Error al subir la imagen. Intenta de nuevo.';
            }
        }
    }

    if (empty($error)) {
        $result = $controller->create($_SESSION['user_id'], [
            'name'        => $_POST['name']        ?? '',
            'nationality' => $_POST['nationality']  ?? 'MX',
            'max_speed'   => $_POST['max_speed']    ?? 2000,
            'build_year'  => $_POST['build_year']   ?? date('Y'),
            'price'       => $_POST['price']        ?? 0,
            'photo'       => $photo,
        ]);

        if ($result['success']) {
            header('Location: vehicle.php?id=' . $result['id'] . '&new=1');
            exit;
        }

        $error = $result['error'];
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nueva nave — Spaceship Garage</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            background-color: #0d0d0d;
            color: #e0e0e0;
            font-family: 'Courier New', monospace;
            min-height: 100vh;
        }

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
        }

        .nav-right a {
            color: #888;
            text-decoration: none;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .nav-right a:hover { color: #4ade80; }

        main {
            max-width: 680px;
            margin: 0 auto;
            padding: 40px 32px;
        }

        .page-header {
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

        .card {
            background: #111;
            border: 1px solid #1f1f1f;
            border-radius: 8px;
            padding: 32px;
        }

        .form-group {
            margin-bottom: 22px;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
            margin-bottom: 22px;
        }

        label {
            display: block;
            font-size: 10px;
            color: #555;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 8px;
        }

        input, select {
            width: 100%;
            background: #0d0d0d;
            border: 1px solid #2a2a2a;
            border-radius: 4px;
            color: #e0e0e0;
            font-family: 'Courier New', monospace;
            font-size: 13px;
            padding: 10px 14px;
            outline: none;
            transition: border-color 0.2s;
        }

        input:focus, select:focus { border-color: #4ade80; }

        select option { background: #111; }

        /* Upload de foto */
        .upload-area {
            border: 2px dashed #2a2a2a;
            border-radius: 8px;
            padding: 32px;
            text-align: center;
            cursor: pointer;
            transition: border-color 0.2s;
            position: relative;
        }

        .upload-area:hover { border-color: #4ade80; }

        .upload-area input[type="file"] {
            position: absolute;
            inset: 0;
            opacity: 0;
            cursor: pointer;
            width: 100%;
            height: 100%;
        }

        .upload-icon { font-size: 32px; margin-bottom: 8px; }

        .upload-text {
            font-size: 12px;
            color: #555;
        }

        .upload-text strong { color: #4ade80; }

        #preview-container {
            display: none;
            margin-top: 16px;
        }

        #preview-container img {
            max-width: 100%;
            max-height: 200px;
            border-radius: 4px;
            object-fit: cover;
            border: 1px solid #2a2a2a;
        }

        /* Botones */
        .btn-row {
            display: flex;
            gap: 12px;
            margin-top: 8px;
        }

        .btn {
            flex: 1;
            background: #4ade80;
            color: #0d0d0d;
            border: none;
            border-radius: 4px;
            font-family: 'Courier New', monospace;
            font-size: 12px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 2px;
            padding: 12px;
            cursor: pointer;
            transition: background 0.2s;
        }

        .btn:hover { background: #22c55e; }

        .btn-cancel {
            flex: 1;
            background: transparent;
            color: #555;
            border: 1px solid #2a2a2a;
            border-radius: 4px;
            font-family: 'Courier New', monospace;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 2px;
            padding: 12px;
            cursor: pointer;
            text-decoration: none;
            text-align: center;
            transition: all 0.2s;
        }

        .btn-cancel:hover { border-color: #555; color: #888; }

        .error {
            background: rgba(239, 68, 68, 0.1);
            border: 1px solid #ef4444;
            border-radius: 4px;
            color: #ef4444;
            font-size: 12px;
            padding: 10px 14px;
            margin-bottom: 22px;
        }

        .divider {
            border: none;
            border-top: 1px solid #1a1a1a;
            margin: 24px 0;
        }

        .section-title {
            font-size: 10px;
            color: #4ade80;
            text-transform: uppercase;
            letter-spacing: 2px;
            margin-bottom: 18px;
        }
    </style>
</head>
<body>

    <nav>
        <div class="nav-logo">🚀 Spaceship Garage</div>
        <div class="nav-right">
            <a href="dashboard.php">← Volver al panel</a>
        </div>
    </nav>

    <main>
        <div class="page-header">
            <h1>// Nueva nave espacial</h1>
            <p>Registra una nueva nave para tu misión a Marte</p>
        </div>

        <div class="card">

            <?php if ($error): ?>
                <div class="error">⚠ <?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <form method="POST" action="new-spaceship.php" enctype="multipart/form-data">

                <!-- Foto -->
                <p class="section-title">// Foto de la nave</p>
                <div class="form-group">
                    <div class="upload-area" id="upload-area">
                        <input
                            type="file"
                            name="photo"
                            id="photo-input"
                            accept="image/jpeg,image/png,image/webp"
                        >
                        <div class="upload-icon">📸</div>
                        <div class="upload-text">
                            <strong>Selecciona una imagen</strong><br>
                            JPG, PNG o WEBP — máx. 5MB
                        </div>
                    </div>
                    <div id="preview-container">
                        <img id="preview-img" src="" alt="Preview">
                    </div>
                </div>

                <hr class="divider">

                <!-- Datos generales -->
                <p class="section-title">// Información general</p>

                <div class="form-group">
                    <label>Nombre de la nave *</label>
                    <input
                        type="text"
                        name="name"
                        placeholder="Ej: El Chepe Galáctico"
                        value="<?= htmlspecialchars($_POST['name'] ?? '') ?>"
                        required
                    >
                </div>

                <div class="form-row">
                    <div>
                        <label>Nacionalidad</label>
                        <select name="nationality">
                            <option value="MX" <?= ($_POST['nationality'] ?? 'MX') === 'MX' ? 'selected' : '' ?>>🇲🇽 México</option>
                            <option value="US" <?= ($_POST['nationality'] ?? '') === 'US' ? 'selected' : '' ?>>🇺🇸 Estados Unidos</option>
                            <option value="RU" <?= ($_POST['nationality'] ?? '') === 'RU' ? 'selected' : '' ?>>🇷🇺 Rusia</option>
                            <option value="CN" <?= ($_POST['nationality'] ?? '') === 'CN' ? 'selected' : '' ?>>🇨🇳 China</option>
                            <option value="JP" <?= ($_POST['nationality'] ?? '') === 'JP' ? 'selected' : '' ?>>🇯🇵 Japón</option>
                            <option value="EU" <?= ($_POST['nationality'] ?? '') === 'EU' ? 'selected' : '' ?>>🇪🇺 Europa</option>
                        </select>
                    </div>
                    <div>
                        <label>Año de construcción</label>
                        <input
                            type="number"
                            name="build_year"
                            placeholder="2023"
                            min="1900"
                            max="2100"
                            value="<?= htmlspecialchars($_POST['build_year'] ?? date('Y')) ?>"
                        >
                    </div>
                </div>

                <div class="form-row">
                    <div>
                        <label>Velocidad máxima (km/h)</label>
                        <input
                            type="number"
                            name="max_speed"
                            placeholder="2000"
                            min="0"
                            value="<?= htmlspecialchars($_POST['max_speed'] ?? '2000') ?>"
                        >
                    </div>
                    <div>
                        <label>Precio (MXN)</label>
                        <input
                            type="number"
                            name="price"
                            placeholder="5000000"
                            min="0"
                            step="0.01"
                            value="<?= htmlspecialchars($_POST['price'] ?? '5000000') ?>"
                        >
                    </div>
                </div>

                <hr class="divider">

                <div class="btn-row">
                    <a href="dashboard.php" class="btn-cancel">Cancelar</a>
                    <button type="submit" class="btn">🚀 Crear nave</button>
                </div>

            </form>
        </div>
    </main>

    <script>
        // Preview de imagen antes de subir
        const input     = document.getElementById('photo-input');
        const preview   = document.getElementById('preview-img');
        const container = document.getElementById('preview-container');
        const area      = document.getElementById('upload-area');

        input.addEventListener('change', function () {
            const file = this.files[0];
            if (!file) return;

            const reader = new FileReader();
            reader.onload = function (e) {
                preview.src       = e.target.result;
                container.style.display = 'block';
                area.style.borderColor  = '#4ade80';
            };
            reader.readAsDataURL(file);
        });
    </script>

</body>
</html>