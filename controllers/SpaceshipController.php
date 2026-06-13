<?php
require_once __DIR__ . '/../config/database.php';

class SpaceshipController {

    private PDO $db;

    public function __construct() {
        $this->db = getDB();
    }

    // Obtener todas las naves del usuario con búsqueda y filtros
    public function getAll(int $user_id, array $filters = []): array {
        try {
            $conditions = ['s.user_id = :user_id'];
            $params     = ['user_id' => $user_id];

            // Búsqueda por nombre
            if (!empty($filters['search'])) {
                $conditions[] = 's.name LIKE :search';
                $params['search'] = '%' . $filters['search'] . '%';
            }

            // Filtro por nacionalidad
            if (!empty($filters['nationality'])) {
                $conditions[] = 's.nationality = :nationality';
                $params['nationality'] = $filters['nationality'];
            }

            // Filtro por año
            if (!empty($filters['build_year'])) {
                $conditions[] = 's.build_year = :build_year';
                $params['build_year'] = $filters['build_year'];
            }

            $where = implode(' AND ', $conditions);

            $stmt = $this->db->prepare("
                SELECT id, name, photo, nationality, max_speed, build_year, price, created_at
                FROM spaceships s
                WHERE {$where}
                ORDER BY s.created_at DESC
            ");
            $stmt->execute($params);

            return ['success' => true, 'data' => $stmt->fetchAll()];

        } catch (PDOException $e) {
            error_log($e->getMessage());
            return ['success' => false, 'data' => []];
        }
    }

    // Obtener una nave por ID (verificando que pertenezca al usuario)
    public function getById(int $id, int $user_id): array {
        try {
            $stmt = $this->db->prepare(
                'SELECT * FROM spaceships WHERE id = :id AND user_id = :user_id'
            );
            $stmt->execute(['id' => $id, 'user_id' => $user_id]);
            $spaceship = $stmt->fetch();

            if (!$spaceship) {
                return ['success' => false, 'error' => 'Nave no encontrada.'];
            }

            return ['success' => true, 'data' => $spaceship];

        } catch (PDOException $e) {
            error_log($e->getMessage());
            return ['success' => false, 'error' => 'Error interno.'];
        }
    }

    // Crear nueva nave
    public function create(int $user_id, array $data): array {
        try {
            // Validaciones básicas
            if (empty($data['name'])) {
                return ['success' => false, 'error' => 'El nombre de la nave es obligatorio.'];
            }

            if (!empty($data['build_year'])) {
                if (!is_numeric($data['build_year']) || $data['build_year'] < 1900 || $data['build_year'] > 2100) {
                    return ['success' => false, 'error' => 'Año de construcción inválido.'];
                }
            }

            if (!empty($data['price']) && $data['price'] < 0) {
                return ['success' => false, 'error' => 'El precio no puede ser negativo.'];
            }

            $stmt = $this->db->prepare("
                INSERT INTO spaceships (
                    user_id, name, photo, nationality,
                    max_speed, build_year, price
                ) VALUES (
                    :user_id, :name, :photo, :nationality,
                    :max_speed, :build_year, :price
                )
            ");

            $stmt->execute([
                'user_id'     => $user_id,
                'name'        => trim($data['name']),
                'photo'       => $data['photo'] ?? null,
                'nationality' => $data['nationality'] ?? 'MX',
                'max_speed'   => $data['max_speed'] ?? 2000,
                'build_year'  => $data['build_year'] ?? date('Y'),
                'price'       => $data['price'] ?? 0,
            ]);

            return ['success' => true, 'id' => $this->db->lastInsertId()];

        } catch (PDOException $e) {
            error_log($e->getMessage());
            return ['success' => false, 'error' => 'Error al crear la nave.'];
        }
    }

    // Actualizar datos de una nave
    public function update(int $id, int $user_id, array $data): array {
        try {
            // Verificar que la nave existe y pertenece al usuario
            $check = $this->getById($id, $user_id);
            if (!$check['success']) {
                return $check;
            }

            $stmt = $this->db->prepare("
                UPDATE spaceships SET
                    name              = :name,
                    nationality       = :nationality,
                    max_speed         = :max_speed,
                    build_year        = :build_year,
                    price             = :price,
                    ppo2              = :ppo2,
                    cabin_temp        = :cabin_temp,
                    cabin_pressure    = :cabin_pressure,
                    co2               = :co2,
                    loop_a            = :loop_a,
                    loop_b            = :loop_b,
                    net_pwr1          = :net_pwr1,
                    net_pwr2          = :net_pwr2,
                    inertial_velocity = :inertial_velocity,
                    altitude          = :altitude,
                    apogee            = :apogee,
                    perigee           = :perigee,
                    inclination       = :inclination,
                    range_to_iss      = :range_to_iss,
                    conn_manual_rigs  = :conn_manual_rigs,
                    conn_changing     = :conn_changing,
                    conn_airlock      = :conn_airlock,
                    conn_wing         = :conn_wing
                WHERE id = :id AND user_id = :user_id
            ");

            $stmt->execute([
                'id'               => $id,
                'user_id'          => $user_id,
                'name'             => trim($data['name']),
                'nationality'      => $data['nationality']       ?? 'MX',
                'max_speed'        => $data['max_speed']         ?? 0,
                'build_year'       => $data['build_year']        ?? date('Y'),
                'price'            => $data['price']             ?? 0,
                'ppo2'             => $data['ppo2']              ?? 0,
                'cabin_temp'       => $data['cabin_temp']        ?? 0,
                'cabin_pressure'   => $data['cabin_pressure']    ?? 0,
                'co2'              => $data['co2']               ?? 0,
                'loop_a'           => $data['loop_a']            ?? 0,
                'loop_b'           => $data['loop_b']            ?? 0,
                'net_pwr1'         => $data['net_pwr1']          ?? 0,
                'net_pwr2'         => $data['net_pwr2']          ?? 0,
                'inertial_velocity'=> $data['inertial_velocity'] ?? 0,
                'altitude'         => $data['altitude']          ?? 0,
                'apogee'           => $data['apogee']            ?? 0,
                'perigee'          => $data['perigee']           ?? 0,
                'inclination'      => $data['inclination']       ?? 0,
                'range_to_iss'     => $data['range_to_iss']      ?? 0,
                'conn_manual_rigs' => isset($data['conn_manual_rigs']) ? 1 : 0,
                'conn_changing'    => isset($data['conn_changing'])    ? 1 : 0,
                'conn_airlock'     => isset($data['conn_airlock'])     ? 1 : 0,
                'conn_wing'        => isset($data['conn_wing'])        ? 1 : 0,
            ]);

            return ['success' => true];

        } catch (PDOException $e) {
            error_log($e->getMessage());
            return ['success' => false, 'error' => 'Error al actualizar la nave.'];
        }
    }

    // Eliminar una nave
    public function delete(int $id, int $user_id): array {
        try {
            // Verificar que la nave existe y pertenece al usuario
            $check = $this->getById($id, $user_id);
            if (!$check['success']) {
                return $check;
            }

            // Si tiene foto, eliminarla del servidor
            if (!empty($check['data']['photo'])) {
                $photoPath = __DIR__ . '/../uploads/' . $check['data']['photo'];
                if (file_exists($photoPath)) {
                    unlink($photoPath);
                }
            }

            $stmt = $this->db->prepare(
                'DELETE FROM spaceships WHERE id = :id AND user_id = :user_id'
            );
            $stmt->execute(['id' => $id, 'user_id' => $user_id]);

            return ['success' => true];

        } catch (PDOException $e) {
            error_log($e->getMessage());
            return ['success' => false, 'error' => 'Error al eliminar la nave.'];
        }
    }
}