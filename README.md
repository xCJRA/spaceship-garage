# 🚀 Spaceship Garage

Sistema de gestión de naves espaciales para misión a Marte.
Desarrollado como prueba técnica para AC Logistics.

## Stack

- PHP puro (sin frameworks)
- MySQL + PDO
- HTML / CSS / JavaScript vanilla

## Requisitos

- PHP 8.0+
- MySQL 5.7+
- Servidor web (Apache/XAMPP)

## Instalación local

1. Clona el repositorio dentro de tu carpeta `htdocs`:

```bash
git clone https://github.com/xCJRA/spaceship-garage.git
```

2. Crea la base de datos ejecutando este SQL en phpMyAdmin:

```sql
CREATE DATABASE IF NOT EXISTS spaceship_garage
CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

3. Importa el archivo `database.sql` incluido en el repo:

```bash
mysql -u root spaceship_garage < database.sql
```

4. Configura tu conexión en `config/database.php` si tu usuario/password de MySQL son diferentes.

5. Da permisos de escritura a la carpeta `uploads/`:

```bash
chmod 755 uploads/
```

6. Entra a `http://localhost/spaceship-garage`

## Estructura del proyecto

```
spaceship-garage/
├── config/
│   └── database.php             # Conexión PDO
├── controllers/
│   ├── AuthController.php       # Login y registro
│   └── SpaceshipController.php  # CRUD de naves
├── uploads/                     # Fotos de naves
├── index.php                    # Punto de entrada
├── login.php                    # Pantalla de login
├── register.php                 # Pantalla de registro
├── dashboard.php                # Panel principal
├── new-spaceship.php            # Crear nueva nave
├── vehicle.php                  # Detalle y edición de nave
├── logout.php                   # Cerrar sesión
├── database.sql                 # Estructura e datos de la BD
└── README.md
```

## Funcionalidades

- Registro e inicio de sesión con validaciones sólidas
- Panel con listado de naves y filtros por nombre, nacionalidad y año
- Creación de naves con subida de foto
- Panel de control estilo Mission Control con datos editables
- Métricas en tiempo real: PPO2, temperatura, presión, CO2 y más
- Estado de conexiones con toggles interactivos
- Diseño oscuro temático espacial

## Niveles implementados

| Sección | Nivel |
|---|---|
| Login / Registro | NORMAL — validaciones, sesión y mensajes de error claros |
| Panel principal | NORMAL — búsqueda y filtros por nombre, nacionalidad y año |
| Nueva nave | EASY — formulario validado con subida de foto |
| Vehicle Overview | EASY + NORMAL — panel editable con gauges y métricas |
| Despliegue | NORMAL — GitHub con README e instrucciones |

## Autor

César José Reyes Alonso — Backend Developer
cesarjreyesa1@gmail.com | +52 55 3867 7369
https://github.com/xCJRA
https://linkedin.com/in/xCJRA