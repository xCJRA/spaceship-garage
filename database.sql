/*
 Navicat Premium Data Transfer

 Source Server         : XAMPP
 Source Server Type    : MySQL
 Source Server Version : 100432
 Source Host           : localhost:3306
 Source Schema         : spaceship_garage

 Target Server Type    : MySQL
 Target Server Version : 100432
 File Encoding         : 65001

 Date: 13/06/2026 11:53:31
*/

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- ----------------------------
-- Table structure for spaceships
-- ----------------------------
DROP TABLE IF EXISTS `spaceships`;
CREATE TABLE `spaceships`  (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `name` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `photo` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT NULL,
  `nationality` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL DEFAULT 'MX',
  `max_speed` int NULL DEFAULT 2000,
  `build_year` int NULL DEFAULT 2023,
  `price` decimal(12, 2) NULL DEFAULT 5000000,
  `ppo2` decimal(5, 2) NULL DEFAULT 2,
  `cabin_temp` decimal(5, 2) NULL DEFAULT 2,
  `cabin_pressure` decimal(5, 2) NULL DEFAULT 14,
  `co2` decimal(5, 2) NULL DEFAULT 0,
  `loop_a` decimal(5, 2) NULL DEFAULT 26,
  `loop_b` decimal(5, 2) NULL DEFAULT 20,
  `net_pwr1` decimal(6, 2) NULL DEFAULT 0,
  `net_pwr2` decimal(6, 2) NULL DEFAULT 0,
  `inertial_velocity` decimal(6, 2) NULL DEFAULT 7,
  `altitude` decimal(6, 1) NULL DEFAULT 390,
  `apogee` decimal(6, 1) NULL DEFAULT 404,
  `perigee` decimal(6, 1) NULL DEFAULT 389,
  `inclination` decimal(5, 2) NULL DEFAULT 51,
  `range_to_iss` decimal(5, 2) NULL DEFAULT 0,
  `conn_manual_rigs` tinyint(1) NULL DEFAULT 1,
  `conn_changing` tinyint(1) NULL DEFAULT 1,
  `conn_airlock` tinyint(1) NULL DEFAULT 1,
  `conn_wing` tinyint(1) NULL DEFAULT 1,
  `created_at` timestamp(0) NOT NULL DEFAULT current_timestamp(0),
  `updated_at` timestamp(0) NOT NULL DEFAULT current_timestamp(0) ON UPDATE CURRENT_TIMESTAMP(0),
  PRIMARY KEY (`id`) USING BTREE,
  INDEX `user_id`(`user_id`) USING BTREE,
  CONSTRAINT `spaceships_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE RESTRICT
) ENGINE = InnoDB AUTO_INCREMENT = 2 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_unicode_ci ROW_FORMAT = Dynamic;

-- ----------------------------
-- Table structure for users
-- ----------------------------
DROP TABLE IF EXISTS `users`;
CREATE TABLE `users`  (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp(0) NOT NULL DEFAULT current_timestamp(0),
  PRIMARY KEY (`id`) USING BTREE,
  UNIQUE INDEX `email`(`email`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 2 CHARACTER SET = utf8mb4 COLLATE = utf8mb4_unicode_ci ROW_FORMAT = Dynamic;

SET FOREIGN_KEY_CHECKS = 1;
