<?php
session_start();

// Si ya hay sesión, redirigir al dashboard
if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit;
}

require_once __DIR__ . '/controllers/AuthController.php';

$error   = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $auth   = new AuthController();
    $result = $auth->register(
        $_POST['name']     ?? '',
        $_POST['email']    ?? '',
        $_POST['password'] ?? '',
        $_POST['confirm']  ?? ''
    );

    if ($result['success']) {
        // Iniciamos sesión automáticamente después del registro
        $_SESSION['user_id'] = $result['user_id'];
        $_SESSION['name']    = $_POST['name'];
        header('Location: dashboard.php');
        exit;
    }

    $error = $result['error'];
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro — Spaceship Garage</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            background-color: #0d0d0d;
            color: #e0e0e0;
            font-family: 'Courier New', monospace;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .container {
            width: 100%;
            max-width: 420px;
            padding: 20px;
        }

        .logo {
            text-align: center;
            margin-bottom: 32px;
        }

        .logo h1 {
            font-size: 22px;
            color: #4ade80;
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        .logo p {
            font-size: 12px;
            color: #555;
            margin-top: 6px;
        }

        .card {
            background: #111;
            border: 1px solid #1f1f1f;
            border-radius: 8px;
            padding: 32px;
        }

        .card h2 {
            font-size: 14px;
            color: #4ade80;
            text-transform: uppercase;
            letter-spacing: 2px;
            margin-bottom: 24px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        label {
            display: block;
            font-size: 11px;
            color: #888;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 8px;
        }

        input {
            width: 100%;
            background: #0d0d0d;
            border: 1px solid #2a2a2a;
            border-radius: 4px;
            color: #e0e0e0;
            font-family: 'Courier New', monospace;
            font-size: 14px;
            padding: 10px 14px;
            transition: border-color 0.2s;
            outline: none;
        }

        input:focus {
            border-color: #4ade80;
        }

        .btn {
            width: 100%;
            background: #4ade80;
            color: #0d0d0d;
            border: none;
            border-radius: 4px;
            font-family: 'Courier New', monospace;
            font-size: 13px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 2px;
            padding: 12px;
            cursor: pointer;
            margin-top: 8px;
            transition: background 0.2s;
        }

        .btn:hover { background: #22c55e; }

        .error {
            background: rgba(239, 68, 68, 0.1);
            border: 1px solid #ef4444;
            border-radius: 4px;
            color: #ef4444;
            font-size: 12px;
            padding: 10px 14px;
            margin-bottom: 18px;
        }

        .link {
            text-align: center;
            margin-top: 20px;
            font-size: 12px;
            color: #555;
        }

        .link a {
            color: #4ade80;
            text-decoration: none;
        }

        .link a:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <div class="container">
        <div class="logo">
            <h1>🚀 Spaceship Garage</h1>
            <p>Mission to Mars — Control System</p>
        </div>

        <div class="card">
            <h2>// Crear cuenta</h2>

            <?php if ($error): ?>
                <div class="error">⚠ <?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <form method="POST" action="register.php">
                <div class="form-group">
                    <label>Nombre</label>
                    <input
                        type="text"
                        name="name"
                        placeholder="Tu nombre"
                        value="<?= htmlspecialchars($_POST['name'] ?? '') ?>"
                        required
                    >
                </div>

                <div class="form-group">
                    <label>Correo electrónico</label>
                    <input
                        type="email"
                        name="email"
                        placeholder="tu@correo.com"
                        value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
                        required
                    >
                </div>

                <div class="form-group">
                    <label>Contraseña</label>
                    <input
                        type="password"
                        name="password"
                        placeholder="Mínimo 8 caracteres"
                        required
                    >
                </div>

                <div class="form-group">
                    <label>Confirmar contraseña</label>
                    <input
                        type="password"
                        name="confirm"
                        placeholder="Repite tu contraseña"
                        required
                    >
                </div>

                <button type="submit" class="btn">Crear cuenta</button>
            </form>

            <div class="link">
                ¿Ya tienes cuenta? <a href="login.php">Inicia sesión</a>
            </div>
        </div>
    </div>
</body>
</html>