<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Solo aceptamos POST — nunca GET para eliminar
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: dashboard.php');
    exit;
}

$id = isset($_POST['id']) ? (int)$_POST['id'] : 0;

if ($id === 0) {
    header('Location: dashboard.php');
    exit;
}

require_once __DIR__ . '/controllers/SpaceshipController.php';

$controller = new SpaceshipController();
$result     = $controller->delete($id, $_SESSION['user_id']);

if ($result['success']) {
    header('Location: dashboard.php?deleted=1');
} else {
    header('Location: dashboard.php?error=1');
}
exit;