<?php
require_once __DIR__ . '/../config/database.php';

class AuthController {

    private PDO $db;

    public function __construct() {
        $this->db = getDB();
    }

    // ─── REGISTRO ───────────────────────────────────────────
    public function register(string $name, string $email, string $password, string $confirm): array {

        // Validaciones
        if (empty($name) || empty($email) || empty($password) || empty($confirm)) {
            return ['success' => false, 'error' => 'Todos los campos son obligatorios.'];
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return ['success' => false, 'error' => 'El correo electrónico no es válido.'];
        }

        if (strlen($password) < 8) {
            return ['success' => false, 'error' => 'La contraseña debe tener al menos 8 caracteres.'];
        }

        if ($password !== $confirm) {
            return ['success' => false, 'error' => 'Las contraseñas no coinciden.'];
        }

        try {
            // Verificar si el email ya existe
            $stmt = $this->db->prepare('SELECT id FROM users WHERE email = :email');
            $stmt->execute(['email' => $email]);

            if ($stmt->fetch()) {
                return ['success' => false, 'error' => 'Este correo ya está registrado.'];
            }

            // Insertar usuario
            $stmt = $this->db->prepare(
                'INSERT INTO users (name, email, password) VALUES (:name, :email, :password)'
            );
            $stmt->execute([
                'name'     => trim($name),
                'email'    => strtolower(trim($email)),
                'password' => password_hash($password, PASSWORD_BCRYPT),
            ]);

            return ['success' => true, 'user_id' => $this->db->lastInsertId()];

        } catch (PDOException $e) {
            error_log($e->getMessage());
            return ['success' => false, 'error' => 'Error interno. Intenta de nuevo.'];
        }
    }

    // ─── LOGIN ───────────────────────────────────────────────
    public function login(string $email, string $password): array {

        // Validaciones
        if (empty($email) || empty($password)) {
            return ['success' => false, 'error' => 'Correo y contraseña son obligatorios.'];
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return ['success' => false, 'error' => 'El correo electrónico no es válido.'];
        }

        try {
            $stmt = $this->db->prepare('SELECT id, name, password FROM users WHERE email = :email');
            $stmt->execute(['email' => strtolower(trim($email))]);
            $user = $stmt->fetch();

            // Mismo mensaje para usuario no encontrado o password incorrecto
            // (no revelar cuál de los dos falló — buena práctica de seguridad)
            if (!$user || !password_verify($password, $user['password'])) {
                return ['success' => false, 'error' => 'Correo o contraseña incorrectos.'];
            }

            return [
                'success' => true,
                'user_id' => $user['id'],
                'name'    => $user['name'],
            ];

        } catch (PDOException $e) {
            error_log($e->getMessage());
            return ['success' => false, 'error' => 'Error interno. Intenta de nuevo.'];
        }
    }
}