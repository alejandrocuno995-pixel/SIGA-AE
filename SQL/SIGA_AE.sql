-- SIGA-AE: estructura y datos de demostracion.
CREATE DATABASE IF NOT EXISTS `siga_ae_presentacion` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `siga_ae_presentacion`;

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS=0;

CREATE TABLE `attendance_records` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `attendance_session_id` bigint(20) unsigned NOT NULL,
  `enrollment_id` bigint(20) unsigned NOT NULL,
  `status` varchar(2) NOT NULL DEFAULT 'P',
  `justification` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `justification_document_number` varchar(80) DEFAULT NULL,
  `justified_by` bigint(20) unsigned DEFAULT NULL,
  `justified_at` timestamp NULL DEFAULT NULL,
  `justification_attachment_path` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `attendance_record_unique` (`attendance_session_id`,`enrollment_id`),
  KEY `attendance_records_enrollment_id_foreign` (`enrollment_id`),
  KEY `attendance_records_justified_by_foreign` (`justified_by`),
  CONSTRAINT `attendance_records_attendance_session_id_foreign` FOREIGN KEY (`attendance_session_id`) REFERENCES `attendance_sessions` (`id`) ON DELETE CASCADE,
  CONSTRAINT `attendance_records_enrollment_id_foreign` FOREIGN KEY (`enrollment_id`) REFERENCES `enrollments` (`id`) ON DELETE CASCADE,
  CONSTRAINT `attendance_records_justified_by_foreign` FOREIGN KEY (`justified_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=81 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `attendance_records` (`id`, `attendance_session_id`, `enrollment_id`, `status`, `justification`, `created_at`, `updated_at`, `justification_document_number`, `justified_by`, `justified_at`, `justification_attachment_path`) VALUES ('1', '1', '1', 'P', NULL, '2026-12-10 20:28:02', '2026-12-10 20:28:02', NULL, NULL, NULL, NULL);
INSERT INTO `attendance_records` (`id`, `attendance_session_id`, `enrollment_id`, `status`, `justification`, `created_at`, `updated_at`, `justification_document_number`, `justified_by`, `justified_at`, `justification_attachment_path`) VALUES ('2', '2', '1', 'P', NULL, '2026-12-10 20:28:02', '2026-12-10 20:28:02', NULL, NULL, NULL, NULL);
INSERT INTO `attendance_records` (`id`, `attendance_session_id`, `enrollment_id`, `status`, `justification`, `created_at`, `updated_at`, `justification_document_number`, `justified_by`, `justified_at`, `justification_attachment_path`) VALUES ('3', '3', '1', 'T', NULL, '2026-12-10 20:28:02', '2026-12-10 20:28:02', NULL, NULL, NULL, NULL);
INSERT INTO `attendance_records` (`id`, `attendance_session_id`, `enrollment_id`, `status`, `justification`, `created_at`, `updated_at`, `justification_document_number`, `justified_by`, `justified_at`, `justification_attachment_path`) VALUES ('4', '4', '1', 'P', NULL, '2026-12-10 20:28:02', '2026-12-10 20:28:02', NULL, NULL, NULL, NULL);
INSERT INTO `attendance_records` (`id`, `attendance_session_id`, `enrollment_id`, `status`, `justification`, `created_at`, `updated_at`, `justification_document_number`, `justified_by`, `justified_at`, `justification_attachment_path`) VALUES ('5', '5', '1', 'P', NULL, '2026-12-10 20:28:02', '2026-12-10 20:28:02', NULL, NULL, NULL, NULL);
INSERT INTO `attendance_records` (`id`, `attendance_session_id`, `enrollment_id`, `status`, `justification`, `created_at`, `updated_at`, `justification_document_number`, `justified_by`, `justified_at`, `justification_attachment_path`) VALUES ('6', '6', '1', 'P', NULL, '2026-12-10 20:28:02', '2026-12-10 20:28:02', NULL, NULL, NULL, NULL);
INSERT INTO `attendance_records` (`id`, `attendance_session_id`, `enrollment_id`, `status`, `justification`, `created_at`, `updated_at`, `justification_document_number`, `justified_by`, `justified_at`, `justification_attachment_path`) VALUES ('7', '7', '1', 'FI', NULL, '2026-12-10 20:28:02', '2026-12-10 20:28:02', NULL, NULL, NULL, NULL);
INSERT INTO `attendance_records` (`id`, `attendance_session_id`, `enrollment_id`, `status`, `justification`, `created_at`, `updated_at`, `justification_document_number`, `justified_by`, `justified_at`, `justification_attachment_path`) VALUES ('8', '8', '1', 'P', NULL, '2026-12-10 20:28:02', '2026-12-10 20:28:02', NULL, NULL, NULL, NULL);
INSERT INTO `attendance_records` (`id`, `attendance_session_id`, `enrollment_id`, `status`, `justification`, `created_at`, `updated_at`, `justification_document_number`, `justified_by`, `justified_at`, `justification_attachment_path`) VALUES ('9', '9', '1', 'P', NULL, '2026-12-10 20:28:02', '2026-12-10 20:28:02', NULL, NULL, NULL, NULL);
INSERT INTO `attendance_records` (`id`, `attendance_session_id`, `enrollment_id`, `status`, `justification`, `created_at`, `updated_at`, `justification_document_number`, `justified_by`, `justified_at`, `justification_attachment_path`) VALUES ('10', '10', '1', 'P', NULL, '2026-12-10 20:28:02', '2026-12-10 20:28:02', NULL, NULL, NULL, NULL);
INSERT INTO `attendance_records` (`id`, `attendance_session_id`, `enrollment_id`, `status`, `justification`, `created_at`, `updated_at`, `justification_document_number`, `justified_by`, `justified_at`, `justification_attachment_path`) VALUES ('11', '11', '1', 'P', NULL, '2026-12-10 20:28:02', '2026-12-10 20:28:02', NULL, NULL, NULL, NULL);
INSERT INTO `attendance_records` (`id`, `attendance_session_id`, `enrollment_id`, `status`, `justification`, `created_at`, `updated_at`, `justification_document_number`, `justified_by`, `justified_at`, `justification_attachment_path`) VALUES ('12', '12', '1', 'P', NULL, '2026-12-10 20:28:02', '2026-12-10 20:28:02', NULL, NULL, NULL, NULL);
INSERT INTO `attendance_records` (`id`, `attendance_session_id`, `enrollment_id`, `status`, `justification`, `created_at`, `updated_at`, `justification_document_number`, `justified_by`, `justified_at`, `justification_attachment_path`) VALUES ('13', '13', '1', 'P', NULL, '2026-12-10 20:28:02', '2026-12-10 20:28:02', NULL, NULL, NULL, NULL);
INSERT INTO `attendance_records` (`id`, `attendance_session_id`, `enrollment_id`, `status`, `justification`, `created_at`, `updated_at`, `justification_document_number`, `justified_by`, `justified_at`, `justification_attachment_path`) VALUES ('14', '14', '1', 'P', NULL, '2026-12-10 20:28:02', '2026-12-10 20:28:02', NULL, NULL, NULL, NULL);
INSERT INTO `attendance_records` (`id`, `attendance_session_id`, `enrollment_id`, `status`, `justification`, `created_at`, `updated_at`, `justification_document_number`, `justified_by`, `justified_at`, `justification_attachment_path`) VALUES ('15', '15', '1', 'P', NULL, '2026-12-10 20:28:02', '2026-12-10 20:28:02', NULL, NULL, NULL, NULL);
INSERT INTO `attendance_records` (`id`, `attendance_session_id`, `enrollment_id`, `status`, `justification`, `created_at`, `updated_at`, `justification_document_number`, `justified_by`, `justified_at`, `justification_attachment_path`) VALUES ('16', '16', '1', 'P', NULL, '2026-12-10 20:28:02', '2026-12-10 20:28:02', NULL, NULL, NULL, NULL);
INSERT INTO `attendance_records` (`id`, `attendance_session_id`, `enrollment_id`, `status`, `justification`, `created_at`, `updated_at`, `justification_document_number`, `justified_by`, `justified_at`, `justification_attachment_path`) VALUES ('17', '1', '2', 'P', NULL, '2026-12-10 20:28:02', '2026-12-10 20:28:02', NULL, NULL, NULL, NULL);
INSERT INTO `attendance_records` (`id`, `attendance_session_id`, `enrollment_id`, `status`, `justification`, `created_at`, `updated_at`, `justification_document_number`, `justified_by`, `justified_at`, `justification_attachment_path`) VALUES ('18', '2', '2', 'P', NULL, '2026-12-10 20:28:02', '2026-12-10 20:28:02', NULL, NULL, NULL, NULL);
INSERT INTO `attendance_records` (`id`, `attendance_session_id`, `enrollment_id`, `status`, `justification`, `created_at`, `updated_at`, `justification_document_number`, `justified_by`, `justified_at`, `justification_attachment_path`) VALUES ('19', '3', '2', 'T', NULL, '2026-12-10 20:28:02', '2026-12-10 20:28:02', NULL, NULL, NULL, NULL);
INSERT INTO `attendance_records` (`id`, `attendance_session_id`, `enrollment_id`, `status`, `justification`, `created_at`, `updated_at`, `justification_document_number`, `justified_by`, `justified_at`, `justification_attachment_path`) VALUES ('20', '4', '2', 'P', NULL, '2026-12-10 20:28:02', '2026-12-10 20:28:02', NULL, NULL, NULL, NULL);
INSERT INTO `attendance_records` (`id`, `attendance_session_id`, `enrollment_id`, `status`, `justification`, `created_at`, `updated_at`, `justification_document_number`, `justified_by`, `justified_at`, `justification_attachment_path`) VALUES ('21', '5', '2', 'P', NULL, '2026-12-10 20:28:02', '2026-12-10 20:28:02', NULL, NULL, NULL, NULL);
INSERT INTO `attendance_records` (`id`, `attendance_session_id`, `enrollment_id`, `status`, `justification`, `created_at`, `updated_at`, `justification_document_number`, `justified_by`, `justified_at`, `justification_attachment_path`) VALUES ('22', '6', '2', 'P', NULL, '2026-12-10 20:28:02', '2026-12-10 20:28:02', NULL, NULL, NULL, NULL);
INSERT INTO `attendance_records` (`id`, `attendance_session_id`, `enrollment_id`, `status`, `justification`, `created_at`, `updated_at`, `justification_document_number`, `justified_by`, `justified_at`, `justification_attachment_path`) VALUES ('23', '7', '2', 'P', NULL, '2026-12-10 20:28:02', '2026-12-10 20:28:02', NULL, NULL, NULL, NULL);
INSERT INTO `attendance_records` (`id`, `attendance_session_id`, `enrollment_id`, `status`, `justification`, `created_at`, `updated_at`, `justification_document_number`, `justified_by`, `justified_at`, `justification_attachment_path`) VALUES ('24', '8', '2', 'P', NULL, '2026-12-10 20:28:02', '2026-12-10 20:28:02', NULL, NULL, NULL, NULL);
INSERT INTO `attendance_records` (`id`, `attendance_session_id`, `enrollment_id`, `status`, `justification`, `created_at`, `updated_at`, `justification_document_number`, `justified_by`, `justified_at`, `justification_attachment_path`) VALUES ('25', '9', '2', 'P', NULL, '2026-12-10 20:28:02', '2026-12-10 20:28:02', NULL, NULL, NULL, NULL);
INSERT INTO `attendance_records` (`id`, `attendance_session_id`, `enrollment_id`, `status`, `justification`, `created_at`, `updated_at`, `justification_document_number`, `justified_by`, `justified_at`, `justification_attachment_path`) VALUES ('26', '10', '2', 'P', NULL, '2026-12-10 20:28:02', '2026-12-10 20:28:02', NULL, NULL, NULL, NULL);
INSERT INTO `attendance_records` (`id`, `attendance_session_id`, `enrollment_id`, `status`, `justification`, `created_at`, `updated_at`, `justification_document_number`, `justified_by`, `justified_at`, `justification_attachment_path`) VALUES ('27', '11', '2', 'FI', NULL, '2026-12-10 20:28:02', '2026-12-10 20:28:02', NULL, NULL, NULL, NULL);
INSERT INTO `attendance_records` (`id`, `attendance_session_id`, `enrollment_id`, `status`, `justification`, `created_at`, `updated_at`, `justification_document_number`, `justified_by`, `justified_at`, `justification_attachment_path`) VALUES ('28', '12', '2', 'P', NULL, '2026-12-10 20:28:02', '2026-12-10 20:28:02', NULL, NULL, NULL, NULL);
INSERT INTO `attendance_records` (`id`, `attendance_session_id`, `enrollment_id`, `status`, `justification`, `created_at`, `updated_at`, `justification_document_number`, `justified_by`, `justified_at`, `justification_attachment_path`) VALUES ('29', '13', '2', 'P', NULL, '2026-12-10 20:28:02', '2026-12-10 20:28:02', NULL, NULL, NULL, NULL);
INSERT INTO `attendance_records` (`id`, `attendance_session_id`, `enrollment_id`, `status`, `justification`, `created_at`, `updated_at`, `justification_document_number`, `justified_by`, `justified_at`, `justification_attachment_path`) VALUES ('30', '14', '2', 'P', NULL, '2026-12-10 20:28:02', '2026-12-10 20:28:02', NULL, NULL, NULL, NULL);
INSERT INTO `attendance_records` (`id`, `attendance_session_id`, `enrollment_id`, `status`, `justification`, `created_at`, `updated_at`, `justification_document_number`, `justified_by`, `justified_at`, `justification_attachment_path`) VALUES ('31', '15', '2', 'FJ', 'Justificación presentada ante coordinación académica.', '2026-12-10 20:28:02', '2026-12-10 20:28:02', NULL, NULL, NULL, NULL);
INSERT INTO `attendance_records` (`id`, `attendance_session_id`, `enrollment_id`, `status`, `justification`, `created_at`, `updated_at`, `justification_document_number`, `justified_by`, `justified_at`, `justification_attachment_path`) VALUES ('32', '16', '2', 'P', NULL, '2026-12-10 20:28:02', '2026-12-10 20:28:02', NULL, NULL, NULL, NULL);
INSERT INTO `attendance_records` (`id`, `attendance_session_id`, `enrollment_id`, `status`, `justification`, `created_at`, `updated_at`, `justification_document_number`, `justified_by`, `justified_at`, `justification_attachment_path`) VALUES ('33', '1', '3', 'P', NULL, '2026-12-10 20:28:02', '2026-12-10 20:28:02', NULL, NULL, NULL, NULL);
INSERT INTO `attendance_records` (`id`, `attendance_session_id`, `enrollment_id`, `status`, `justification`, `created_at`, `updated_at`, `justification_document_number`, `justified_by`, `justified_at`, `justification_attachment_path`) VALUES ('34', '2', '3', 'P', NULL, '2026-12-10 20:28:02', '2026-12-10 20:28:02', NULL, NULL, NULL, NULL);
INSERT INTO `attendance_records` (`id`, `attendance_session_id`, `enrollment_id`, `status`, `justification`, `created_at`, `updated_at`, `justification_document_number`, `justified_by`, `justified_at`, `justification_attachment_path`) VALUES ('35', '3', '3', 'T', NULL, '2026-12-10 20:28:02', '2026-12-10 20:28:02', NULL, NULL, NULL, NULL);
INSERT INTO `attendance_records` (`id`, `attendance_session_id`, `enrollment_id`, `status`, `justification`, `created_at`, `updated_at`, `justification_document_number`, `justified_by`, `justified_at`, `justification_attachment_path`) VALUES ('36', '4', '3', 'P', NULL, '2026-12-10 20:28:02', '2026-12-10 20:28:02', NULL, NULL, NULL, NULL);
INSERT INTO `attendance_records` (`id`, `attendance_session_id`, `enrollment_id`, `status`, `justification`, `created_at`, `updated_at`, `justification_document_number`, `justified_by`, `justified_at`, `justification_attachment_path`) VALUES ('37', '5', '3', 'P', NULL, '2026-12-10 20:28:02', '2026-12-10 20:28:02', NULL, NULL, NULL, NULL);
INSERT INTO `attendance_records` (`id`, `attendance_session_id`, `enrollment_id`, `status`, `justification`, `created_at`, `updated_at`, `justification_document_number`, `justified_by`, `justified_at`, `justification_attachment_path`) VALUES ('38', '6', '3', 'P', NULL, '2026-12-10 20:28:02', '2026-12-10 20:28:02', NULL, NULL, NULL, NULL);
INSERT INTO `attendance_records` (`id`, `attendance_session_id`, `enrollment_id`, `status`, `justification`, `created_at`, `updated_at`, `justification_document_number`, `justified_by`, `justified_at`, `justification_attachment_path`) VALUES ('39', '7', '3', 'P', NULL, '2026-12-10 20:28:02', '2026-12-10 20:28:02', NULL, NULL, NULL, NULL);
INSERT INTO `attendance_records` (`id`, `attendance_session_id`, `enrollment_id`, `status`, `justification`, `created_at`, `updated_at`, `justification_document_number`, `justified_by`, `justified_at`, `justification_attachment_path`) VALUES ('40', '8', '3', 'P', NULL, '2026-12-10 20:28:02', '2026-12-10 20:28:02', NULL, NULL, NULL, NULL);
INSERT INTO `attendance_records` (`id`, `attendance_session_id`, `enrollment_id`, `status`, `justification`, `created_at`, `updated_at`, `justification_document_number`, `justified_by`, `justified_at`, `justification_attachment_path`) VALUES ('41', '9', '3', 'P', NULL, '2026-12-10 20:28:02', '2026-12-10 20:28:02', NULL, NULL, NULL, NULL);
INSERT INTO `attendance_records` (`id`, `attendance_session_id`, `enrollment_id`, `status`, `justification`, `created_at`, `updated_at`, `justification_document_number`, `justified_by`, `justified_at`, `justification_attachment_path`) VALUES ('42', '10', '3', 'P', NULL, '2026-12-10 20:28:02', '2026-12-10 20:28:02', NULL, NULL, NULL, NULL);
INSERT INTO `attendance_records` (`id`, `attendance_session_id`, `enrollment_id`, `status`, `justification`, `created_at`, `updated_at`, `justification_document_number`, `justified_by`, `justified_at`, `justification_attachment_path`) VALUES ('43', '11', '3', 'P', NULL, '2026-12-10 20:28:02', '2026-12-10 20:28:02', NULL, NULL, NULL, NULL);
INSERT INTO `attendance_records` (`id`, `attendance_session_id`, `enrollment_id`, `status`, `justification`, `created_at`, `updated_at`, `justification_document_number`, `justified_by`, `justified_at`, `justification_attachment_path`) VALUES ('44', '12', '3', 'P', NULL, '2026-12-10 20:28:02', '2026-12-10 20:28:02', NULL, NULL, NULL, NULL);
INSERT INTO `attendance_records` (`id`, `attendance_session_id`, `enrollment_id`, `status`, `justification`, `created_at`, `updated_at`, `justification_document_number`, `justified_by`, `justified_at`, `justification_attachment_path`) VALUES ('45', '13', '3', 'P', NULL, '2026-12-10 20:28:02', '2026-12-10 20:28:02', NULL, NULL, NULL, NULL);
INSERT INTO `attendance_records` (`id`, `attendance_session_id`, `enrollment_id`, `status`, `justification`, `created_at`, `updated_at`, `justification_document_number`, `justified_by`, `justified_at`, `justification_attachment_path`) VALUES ('46', '14', '3', 'P', NULL, '2026-12-10 20:28:02', '2026-12-10 20:28:02', NULL, NULL, NULL, NULL);
INSERT INTO `attendance_records` (`id`, `attendance_session_id`, `enrollment_id`, `status`, `justification`, `created_at`, `updated_at`, `justification_document_number`, `justified_by`, `justified_at`, `justification_attachment_path`) VALUES ('47', '15', '3', 'P', NULL, '2026-12-10 20:28:02', '2026-12-10 20:28:02', NULL, NULL, NULL, NULL);
INSERT INTO `attendance_records` (`id`, `attendance_session_id`, `enrollment_id`, `status`, `justification`, `created_at`, `updated_at`, `justification_document_number`, `justified_by`, `justified_at`, `justification_attachment_path`) VALUES ('48', '16', '3', 'P', NULL, '2026-12-10 20:28:02', '2026-12-10 20:28:02', NULL, NULL, NULL, NULL);
INSERT INTO `attendance_records` (`id`, `attendance_session_id`, `enrollment_id`, `status`, `justification`, `created_at`, `updated_at`, `justification_document_number`, `justified_by`, `justified_at`, `justification_attachment_path`) VALUES ('49', '1', '4', 'P', NULL, '2026-12-10 20:28:02', '2026-12-10 20:28:02', NULL, NULL, NULL, NULL);
INSERT INTO `attendance_records` (`id`, `attendance_session_id`, `enrollment_id`, `status`, `justification`, `created_at`, `updated_at`, `justification_document_number`, `justified_by`, `justified_at`, `justification_attachment_path`) VALUES ('50', '2', '4', 'FI', NULL, '2026-12-10 20:28:02', '2026-12-10 20:28:02', NULL, NULL, NULL, NULL);
INSERT INTO `attendance_records` (`id`, `attendance_session_id`, `enrollment_id`, `status`, `justification`, `created_at`, `updated_at`, `justification_document_number`, `justified_by`, `justified_at`, `justification_attachment_path`) VALUES ('51', '3', '4', 'P', NULL, '2026-12-10 20:28:02', '2026-12-10 20:28:02', NULL, NULL, NULL, NULL);
INSERT INTO `attendance_records` (`id`, `attendance_session_id`, `enrollment_id`, `status`, `justification`, `created_at`, `updated_at`, `justification_document_number`, `justified_by`, `justified_at`, `justification_attachment_path`) VALUES ('52', '4', '4', 'P', NULL, '2026-12-10 20:28:02', '2026-12-10 20:28:02', NULL, NULL, NULL, NULL);
INSERT INTO `attendance_records` (`id`, `attendance_session_id`, `enrollment_id`, `status`, `justification`, `created_at`, `updated_at`, `justification_document_number`, `justified_by`, `justified_at`, `justification_attachment_path`) VALUES ('53', '5', '4', 'FI', NULL, '2026-12-10 20:28:02', '2026-12-10 20:28:02', NULL, NULL, NULL, NULL);
INSERT INTO `attendance_records` (`id`, `attendance_session_id`, `enrollment_id`, `status`, `justification`, `created_at`, `updated_at`, `justification_document_number`, `justified_by`, `justified_at`, `justification_attachment_path`) VALUES ('54', '6', '4', 'P', NULL, '2026-12-10 20:28:02', '2026-12-10 20:28:02', NULL, NULL, NULL, NULL);
INSERT INTO `attendance_records` (`id`, `attendance_session_id`, `enrollment_id`, `status`, `justification`, `created_at`, `updated_at`, `justification_document_number`, `justified_by`, `justified_at`, `justification_attachment_path`) VALUES ('55', '7', '4', 'P', NULL, '2026-12-10 20:28:02', '2026-12-10 20:28:02', NULL, NULL, NULL, NULL);
INSERT INTO `attendance_records` (`id`, `attendance_session_id`, `enrollment_id`, `status`, `justification`, `created_at`, `updated_at`, `justification_document_number`, `justified_by`, `justified_at`, `justification_attachment_path`) VALUES ('56', '8', '4', 'P', NULL, '2026-12-10 20:28:02', '2026-12-10 20:28:02', NULL, NULL, NULL, NULL);
INSERT INTO `attendance_records` (`id`, `attendance_session_id`, `enrollment_id`, `status`, `justification`, `created_at`, `updated_at`, `justification_document_number`, `justified_by`, `justified_at`, `justification_attachment_path`) VALUES ('57', '9', '4', 'FI', NULL, '2026-12-10 20:28:02', '2026-12-10 20:28:02', NULL, NULL, NULL, NULL);
INSERT INTO `attendance_records` (`id`, `attendance_session_id`, `enrollment_id`, `status`, `justification`, `created_at`, `updated_at`, `justification_document_number`, `justified_by`, `justified_at`, `justification_attachment_path`) VALUES ('58', '10', '4', 'P', NULL, '2026-12-10 20:28:02', '2026-12-10 20:28:02', NULL, NULL, NULL, NULL);
INSERT INTO `attendance_records` (`id`, `attendance_session_id`, `enrollment_id`, `status`, `justification`, `created_at`, `updated_at`, `justification_document_number`, `justified_by`, `justified_at`, `justification_attachment_path`) VALUES ('59', '11', '4', 'P', NULL, '2026-12-10 20:28:02', '2026-12-10 20:28:02', NULL, NULL, NULL, NULL);
INSERT INTO `attendance_records` (`id`, `attendance_session_id`, `enrollment_id`, `status`, `justification`, `created_at`, `updated_at`, `justification_document_number`, `justified_by`, `justified_at`, `justification_attachment_path`) VALUES ('60', '12', '4', 'FJ', 'Justificación presentada ante coordinación académica.', '2026-12-10 20:28:02', '2026-12-10 20:28:02', NULL, NULL, NULL, NULL);
INSERT INTO `attendance_records` (`id`, `attendance_session_id`, `enrollment_id`, `status`, `justification`, `created_at`, `updated_at`, `justification_document_number`, `justified_by`, `justified_at`, `justification_attachment_path`) VALUES ('61', '13', '4', 'FI', NULL, '2026-12-10 20:28:02', '2026-12-10 20:28:02', NULL, NULL, NULL, NULL);
INSERT INTO `attendance_records` (`id`, `attendance_session_id`, `enrollment_id`, `status`, `justification`, `created_at`, `updated_at`, `justification_document_number`, `justified_by`, `justified_at`, `justification_attachment_path`) VALUES ('62', '14', '4', 'P', NULL, '2026-12-10 20:28:02', '2026-12-10 20:28:02', NULL, NULL, NULL, NULL);
INSERT INTO `attendance_records` (`id`, `attendance_session_id`, `enrollment_id`, `status`, `justification`, `created_at`, `updated_at`, `justification_document_number`, `justified_by`, `justified_at`, `justification_attachment_path`) VALUES ('63', '15', '4', 'FI', NULL, '2026-12-10 20:28:02', '2026-12-10 20:28:02', NULL, NULL, NULL, NULL);
INSERT INTO `attendance_records` (`id`, `attendance_session_id`, `enrollment_id`, `status`, `justification`, `created_at`, `updated_at`, `justification_document_number`, `justified_by`, `justified_at`, `justification_attachment_path`) VALUES ('64', '16', '4', 'P', NULL, '2026-12-10 20:28:02', '2026-12-10 20:28:02', NULL, NULL, NULL, NULL);
INSERT INTO `attendance_records` (`id`, `attendance_session_id`, `enrollment_id`, `status`, `justification`, `created_at`, `updated_at`, `justification_document_number`, `justified_by`, `justified_at`, `justification_attachment_path`) VALUES ('65', '1', '5', 'P', NULL, '2026-12-10 20:28:02', '2026-12-10 20:28:02', NULL, NULL, NULL, NULL);
INSERT INTO `attendance_records` (`id`, `attendance_session_id`, `enrollment_id`, `status`, `justification`, `created_at`, `updated_at`, `justification_document_number`, `justified_by`, `justified_at`, `justification_attachment_path`) VALUES ('66', '2', '5', 'P', NULL, '2026-12-10 20:28:02', '2026-12-10 20:28:02', NULL, NULL, NULL, NULL);
INSERT INTO `attendance_records` (`id`, `attendance_session_id`, `enrollment_id`, `status`, `justification`, `created_at`, `updated_at`, `justification_document_number`, `justified_by`, `justified_at`, `justification_attachment_path`) VALUES ('67', '3', '5', 'T', NULL, '2026-12-10 20:28:02', '2026-12-10 20:28:02', NULL, NULL, NULL, NULL);
INSERT INTO `attendance_records` (`id`, `attendance_session_id`, `enrollment_id`, `status`, `justification`, `created_at`, `updated_at`, `justification_document_number`, `justified_by`, `justified_at`, `justification_attachment_path`) VALUES ('68', '4', '5', 'FI', NULL, '2026-12-10 20:28:02', '2026-12-10 20:28:02', NULL, NULL, NULL, NULL);
INSERT INTO `attendance_records` (`id`, `attendance_session_id`, `enrollment_id`, `status`, `justification`, `created_at`, `updated_at`, `justification_document_number`, `justified_by`, `justified_at`, `justification_attachment_path`) VALUES ('69', '5', '5', 'P', NULL, '2026-12-10 20:28:02', '2026-12-10 20:28:02', NULL, NULL, NULL, NULL);
INSERT INTO `attendance_records` (`id`, `attendance_session_id`, `enrollment_id`, `status`, `justification`, `created_at`, `updated_at`, `justification_document_number`, `justified_by`, `justified_at`, `justification_attachment_path`) VALUES ('70', '6', '5', 'P', NULL, '2026-12-10 20:28:02', '2026-12-10 20:28:02', NULL, NULL, NULL, NULL);
INSERT INTO `attendance_records` (`id`, `attendance_session_id`, `enrollment_id`, `status`, `justification`, `created_at`, `updated_at`, `justification_document_number`, `justified_by`, `justified_at`, `justification_attachment_path`) VALUES ('71', '7', '5', 'P', NULL, '2026-12-10 20:28:02', '2026-12-10 20:28:02', NULL, NULL, NULL, NULL);
INSERT INTO `attendance_records` (`id`, `attendance_session_id`, `enrollment_id`, `status`, `justification`, `created_at`, `updated_at`, `justification_document_number`, `justified_by`, `justified_at`, `justification_attachment_path`) VALUES ('72', '8', '5', 'FI', NULL, '2026-12-10 20:28:02', '2026-12-10 20:28:02', NULL, NULL, NULL, NULL);
INSERT INTO `attendance_records` (`id`, `attendance_session_id`, `enrollment_id`, `status`, `justification`, `created_at`, `updated_at`, `justification_document_number`, `justified_by`, `justified_at`, `justification_attachment_path`) VALUES ('73', '9', '5', 'P', NULL, '2026-12-10 20:28:02', '2026-12-10 20:28:02', NULL, NULL, NULL, NULL);
INSERT INTO `attendance_records` (`id`, `attendance_session_id`, `enrollment_id`, `status`, `justification`, `created_at`, `updated_at`, `justification_document_number`, `justified_by`, `justified_at`, `justification_attachment_path`) VALUES ('74', '10', '5', 'P', NULL, '2026-12-10 20:28:02', '2026-12-10 20:28:02', NULL, NULL, NULL, NULL);
INSERT INTO `attendance_records` (`id`, `attendance_session_id`, `enrollment_id`, `status`, `justification`, `created_at`, `updated_at`, `justification_document_number`, `justified_by`, `justified_at`, `justification_attachment_path`) VALUES ('75', '11', '5', 'P', NULL, '2026-12-10 20:28:02', '2026-12-10 20:28:02', NULL, NULL, NULL, NULL);
INSERT INTO `attendance_records` (`id`, `attendance_session_id`, `enrollment_id`, `status`, `justification`, `created_at`, `updated_at`, `justification_document_number`, `justified_by`, `justified_at`, `justification_attachment_path`) VALUES ('76', '12', '5', 'P', NULL, '2026-12-10 20:28:02', '2026-12-10 20:28:02', NULL, NULL, NULL, NULL);
INSERT INTO `attendance_records` (`id`, `attendance_session_id`, `enrollment_id`, `status`, `justification`, `created_at`, `updated_at`, `justification_document_number`, `justified_by`, `justified_at`, `justification_attachment_path`) VALUES ('77', '13', '5', 'P', NULL, '2026-12-10 20:28:02', '2026-12-10 20:28:02', NULL, NULL, NULL, NULL);
INSERT INTO `attendance_records` (`id`, `attendance_session_id`, `enrollment_id`, `status`, `justification`, `created_at`, `updated_at`, `justification_document_number`, `justified_by`, `justified_at`, `justification_attachment_path`) VALUES ('78', '14', '5', 'FI', NULL, '2026-12-10 20:28:02', '2026-12-10 20:28:02', NULL, NULL, NULL, NULL);
INSERT INTO `attendance_records` (`id`, `attendance_session_id`, `enrollment_id`, `status`, `justification`, `created_at`, `updated_at`, `justification_document_number`, `justified_by`, `justified_at`, `justification_attachment_path`) VALUES ('79', '15', '5', 'P', NULL, '2026-12-10 20:28:02', '2026-12-10 20:28:02', NULL, NULL, NULL, NULL);
INSERT INTO `attendance_records` (`id`, `attendance_session_id`, `enrollment_id`, `status`, `justification`, `created_at`, `updated_at`, `justification_document_number`, `justified_by`, `justified_at`, `justification_attachment_path`) VALUES ('80', '16', '5', 'P', NULL, '2026-12-10 20:28:02', '2026-12-10 20:28:02', NULL, NULL, NULL, NULL);

CREATE TABLE `attendance_sessions` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `course_offering_id` bigint(20) unsigned NOT NULL,
  `number` smallint(5) unsigned NOT NULL,
  `date` date NOT NULL,
  `topic` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `attendance_sessions_course_offering_id_number_unique` (`course_offering_id`,`number`),
  CONSTRAINT `attendance_sessions_course_offering_id_foreign` FOREIGN KEY (`course_offering_id`) REFERENCES `course_offerings` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `attendance_sessions` (`id`, `course_offering_id`, `number`, `date`, `topic`, `created_at`, `updated_at`) VALUES ('1', '1', '1', '2026-08-03', 'Introducción a las bases de datos', '2026-12-10 20:28:02', '2026-12-10 20:28:02');
INSERT INTO `attendance_sessions` (`id`, `course_offering_id`, `number`, `date`, `topic`, `created_at`, `updated_at`) VALUES ('2', '1', '2', '2026-08-10', 'Modelo entidad-relación', '2026-12-10 20:28:02', '2026-12-10 20:28:02');
INSERT INTO `attendance_sessions` (`id`, `course_offering_id`, `number`, `date`, `topic`, `created_at`, `updated_at`) VALUES ('3', '1', '3', '2026-08-17', 'Modelo relacional', '2026-12-10 20:28:02', '2026-12-10 20:28:02');
INSERT INTO `attendance_sessions` (`id`, `course_offering_id`, `number`, `date`, `topic`, `created_at`, `updated_at`) VALUES ('4', '1', '4', '2026-08-24', 'Álgebra relacional', '2026-12-10 20:28:02', '2026-12-10 20:28:02');
INSERT INTO `attendance_sessions` (`id`, `course_offering_id`, `number`, `date`, `topic`, `created_at`, `updated_at`) VALUES ('5', '1', '5', '2026-08-31', 'SQL: definición de datos', '2026-12-10 20:28:02', '2026-12-10 20:28:02');
INSERT INTO `attendance_sessions` (`id`, `course_offering_id`, `number`, `date`, `topic`, `created_at`, `updated_at`) VALUES ('6', '1', '6', '2026-09-07', 'SQL: manipulación de datos', '2026-12-10 20:28:02', '2026-12-10 20:28:02');
INSERT INTO `attendance_sessions` (`id`, `course_offering_id`, `number`, `date`, `topic`, `created_at`, `updated_at`) VALUES ('7', '1', '7', '2026-09-14', 'Normalización: 1FN y 2FN', '2026-12-10 20:28:02', '2026-12-10 20:28:02');
INSERT INTO `attendance_sessions` (`id`, `course_offering_id`, `number`, `date`, `topic`, `created_at`, `updated_at`) VALUES ('8', '1', '8', '2026-09-21', 'Normalización: 3FN y FNBC', '2026-12-10 20:28:02', '2026-12-10 20:28:02');
INSERT INTO `attendance_sessions` (`id`, `course_offering_id`, `number`, `date`, `topic`, `created_at`, `updated_at`) VALUES ('9', '1', '9', '2026-09-28', 'Consultas con JOIN', '2026-12-10 20:28:02', '2026-12-10 20:28:02');
INSERT INTO `attendance_sessions` (`id`, `course_offering_id`, `number`, `date`, `topic`, `created_at`, `updated_at`) VALUES ('10', '1', '10', '2026-10-05', 'Subconsultas y vistas', '2026-12-10 20:28:02', '2026-12-10 20:28:02');
INSERT INTO `attendance_sessions` (`id`, `course_offering_id`, `number`, `date`, `topic`, `created_at`, `updated_at`) VALUES ('11', '1', '11', '2026-10-12', 'Índices y optimización', '2026-12-10 20:28:02', '2026-12-10 20:28:02');
INSERT INTO `attendance_sessions` (`id`, `course_offering_id`, `number`, `date`, `topic`, `created_at`, `updated_at`) VALUES ('12', '1', '12', '2026-10-19', 'Transacciones y propiedades ACID', '2026-12-10 20:28:02', '2026-12-10 20:28:02');
INSERT INTO `attendance_sessions` (`id`, `course_offering_id`, `number`, `date`, `topic`, `created_at`, `updated_at`) VALUES ('13', '1', '13', '2026-10-26', 'Procedimientos almacenados', '2026-12-10 20:28:02', '2026-12-10 20:28:02');
INSERT INTO `attendance_sessions` (`id`, `course_offering_id`, `number`, `date`, `topic`, `created_at`, `updated_at`) VALUES ('14', '1', '14', '2026-11-02', 'Disparadores y seguridad', '2026-12-10 20:28:02', '2026-12-10 20:28:02');
INSERT INTO `attendance_sessions` (`id`, `course_offering_id`, `number`, `date`, `topic`, `created_at`, `updated_at`) VALUES ('15', '1', '15', '2026-11-09', 'Repaso integrador', '2026-12-10 20:28:02', '2026-12-10 20:28:02');
INSERT INTO `attendance_sessions` (`id`, `course_offering_id`, `number`, `date`, `topic`, `created_at`, `updated_at`) VALUES ('16', '1', '16', '2026-11-16', 'Evaluación de cierre', '2026-12-10 20:28:02', '2026-12-10 20:28:02');

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `course_offerings` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `course_id` bigint(20) unsigned NOT NULL,
  `period_id` bigint(20) unsigned NOT NULL,
  `teacher_id` bigint(20) unsigned NOT NULL,
  `semester` varchar(255) NOT NULL,
  `section` varchar(255) NOT NULL,
  `turn` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `grading_enabled` tinyint(1) NOT NULL DEFAULT 1,
  `grading_starts_on` date DEFAULT NULL,
  `grading_ends_on` date DEFAULT NULL,
  `grading_admin_ends_on` date DEFAULT NULL,
  `grading_teacher_extended_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `course_offerings_course_id_period_id_section_unique` (`course_id`,`period_id`,`section`),
  KEY `course_offerings_period_id_foreign` (`period_id`),
  KEY `course_offerings_teacher_id_foreign` (`teacher_id`),
  CONSTRAINT `course_offerings_course_id_foreign` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE,
  CONSTRAINT `course_offerings_period_id_foreign` FOREIGN KEY (`period_id`) REFERENCES `periods` (`id`) ON DELETE CASCADE,
  CONSTRAINT `course_offerings_teacher_id_foreign` FOREIGN KEY (`teacher_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `course_offerings` (`id`, `course_id`, `period_id`, `teacher_id`, `semester`, `section`, `turn`, `created_at`, `updated_at`, `grading_enabled`, `grading_starts_on`, `grading_ends_on`, `grading_admin_ends_on`, `grading_teacher_extended_at`) VALUES ('1', '1', '2', '2', 'IV', 'Única', 'Noche', '2026-12-10 20:28:01', '2026-12-10 20:28:01', '1', NULL, NULL, NULL, NULL);

CREATE TABLE `courses` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `program_id` bigint(20) unsigned NOT NULL,
  `name` varchar(255) NOT NULL,
  `code` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `total_hours` smallint(5) unsigned NOT NULL DEFAULT 0,
  `credits` tinyint(3) unsigned NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  UNIQUE KEY `courses_program_id_code_unique` (`program_id`,`code`),
  CONSTRAINT `courses_program_id_foreign` FOREIGN KEY (`program_id`) REFERENCES `programs` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `courses` (`id`, `program_id`, `name`, `code`, `created_at`, `updated_at`, `total_hours`, `credits`) VALUES ('1', '1', 'Base de Datos', 'BD-401', '2026-12-10 20:28:01', '2026-12-10 20:28:01', '0', '0');

CREATE TABLE `enrollments` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `course_offering_id` bigint(20) unsigned NOT NULL,
  `student_id` bigint(20) unsigned NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'matriculado',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `enrollments_course_offering_id_student_id_unique` (`course_offering_id`,`student_id`),
  KEY `enrollments_student_id_foreign` (`student_id`),
  CONSTRAINT `enrollments_course_offering_id_foreign` FOREIGN KEY (`course_offering_id`) REFERENCES `course_offerings` (`id`) ON DELETE CASCADE,
  CONSTRAINT `enrollments_student_id_foreign` FOREIGN KEY (`student_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `enrollments` (`id`, `course_offering_id`, `student_id`, `status`, `created_at`, `updated_at`) VALUES ('1', '1', '3', 'matriculado', '2026-12-10 20:28:01', '2026-12-10 20:28:01');
INSERT INTO `enrollments` (`id`, `course_offering_id`, `student_id`, `status`, `created_at`, `updated_at`) VALUES ('2', '1', '4', 'matriculado', '2026-12-10 20:28:01', '2026-12-10 20:28:01');
INSERT INTO `enrollments` (`id`, `course_offering_id`, `student_id`, `status`, `created_at`, `updated_at`) VALUES ('3', '1', '5', 'matriculado', '2026-12-10 20:28:01', '2026-12-10 20:28:01');
INSERT INTO `enrollments` (`id`, `course_offering_id`, `student_id`, `status`, `created_at`, `updated_at`) VALUES ('4', '1', '6', 'matriculado', '2026-12-10 20:28:01', '2026-12-10 20:28:01');
INSERT INTO `enrollments` (`id`, `course_offering_id`, `student_id`, `status`, `created_at`, `updated_at`) VALUES ('5', '1', '7', 'matriculado', '2026-12-10 20:28:01', '2026-12-10 20:28:01');

CREATE TABLE `evaluations` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `course_offering_id` bigint(20) unsigned NOT NULL,
  `name` varchar(255) NOT NULL,
  `weight` decimal(5,2) NOT NULL,
  `sort_order` smallint(5) unsigned NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `type` varchar(30) NOT NULL DEFAULT 'EVALUACION_CONTINUA',
  `indicator_number` tinyint(3) unsigned DEFAULT NULL,
  `grade_number` tinyint(3) unsigned DEFAULT NULL,
  `is_gradable` tinyint(1) NOT NULL DEFAULT 1,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`),
  KEY `evaluations_course_offering_id_foreign` (`course_offering_id`),
  CONSTRAINT `evaluations_course_offering_id_foreign` FOREIGN KEY (`course_offering_id`) REFERENCES `course_offerings` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `evaluations` (`id`, `course_offering_id`, `name`, `weight`, `sort_order`, `created_at`, `updated_at`, `type`, `indicator_number`, `grade_number`, `is_gradable`, `is_active`) VALUES ('1', '1', 'Parcial 1', '30.00', '1', '2026-12-10 20:28:01', '2026-12-10 20:28:01', 'EVALUACION_CONTINUA', NULL, NULL, '1', '1');
INSERT INTO `evaluations` (`id`, `course_offering_id`, `name`, `weight`, `sort_order`, `created_at`, `updated_at`, `type`, `indicator_number`, `grade_number`, `is_gradable`, `is_active`) VALUES ('2', '1', 'Parcial 2', '40.00', '2', '2026-12-10 20:28:01', '2026-12-10 20:28:01', 'EVALUACION_CONTINUA', NULL, NULL, '1', '1');
INSERT INTO `evaluations` (`id`, `course_offering_id`, `name`, `weight`, `sort_order`, `created_at`, `updated_at`, `type`, `indicator_number`, `grade_number`, `is_gradable`, `is_active`) VALUES ('3', '1', 'Final', '30.00', '3', '2026-12-10 20:28:01', '2026-12-10 20:28:01', 'EVALUACION_CONTINUA', NULL, NULL, '1', '1');

CREATE TABLE `failed_jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `grades` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `enrollment_id` bigint(20) unsigned NOT NULL,
  `evaluation_id` bigint(20) unsigned NOT NULL,
  `score` decimal(5,2) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `grades_enrollment_id_evaluation_id_unique` (`enrollment_id`,`evaluation_id`),
  KEY `grades_evaluation_id_foreign` (`evaluation_id`),
  CONSTRAINT `grades_enrollment_id_foreign` FOREIGN KEY (`enrollment_id`) REFERENCES `enrollments` (`id`) ON DELETE CASCADE,
  CONSTRAINT `grades_evaluation_id_foreign` FOREIGN KEY (`evaluation_id`) REFERENCES `evaluations` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `grades` (`id`, `enrollment_id`, `evaluation_id`, `score`, `created_at`, `updated_at`) VALUES ('1', '1', '1', '15.00', '2026-12-10 20:28:01', '2026-12-10 20:28:01');
INSERT INTO `grades` (`id`, `enrollment_id`, `evaluation_id`, `score`, `created_at`, `updated_at`) VALUES ('2', '1', '2', '17.00', '2026-12-10 20:28:01', '2026-12-10 20:28:01');
INSERT INTO `grades` (`id`, `enrollment_id`, `evaluation_id`, `score`, `created_at`, `updated_at`) VALUES ('3', '1', '3', '18.00', '2026-12-10 20:28:01', '2026-12-10 20:28:01');
INSERT INTO `grades` (`id`, `enrollment_id`, `evaluation_id`, `score`, `created_at`, `updated_at`) VALUES ('4', '2', '1', '14.00', '2026-12-10 20:28:01', '2026-12-10 20:28:01');
INSERT INTO `grades` (`id`, `enrollment_id`, `evaluation_id`, `score`, `created_at`, `updated_at`) VALUES ('5', '2', '2', '15.00', '2026-12-10 20:28:01', '2026-12-10 20:28:01');
INSERT INTO `grades` (`id`, `enrollment_id`, `evaluation_id`, `score`, `created_at`, `updated_at`) VALUES ('6', '2', '3', '16.00', '2026-12-10 20:28:01', '2026-12-10 20:28:01');
INSERT INTO `grades` (`id`, `enrollment_id`, `evaluation_id`, `score`, `created_at`, `updated_at`) VALUES ('7', '3', '1', '18.00', '2026-12-10 20:28:01', '2026-12-10 20:28:01');
INSERT INTO `grades` (`id`, `enrollment_id`, `evaluation_id`, `score`, `created_at`, `updated_at`) VALUES ('8', '3', '2', '18.00', '2026-12-10 20:28:01', '2026-12-10 20:28:01');
INSERT INTO `grades` (`id`, `enrollment_id`, `evaluation_id`, `score`, `created_at`, `updated_at`) VALUES ('9', '3', '3', '19.00', '2026-12-10 20:28:01', '2026-12-10 20:28:01');
INSERT INTO `grades` (`id`, `enrollment_id`, `evaluation_id`, `score`, `created_at`, `updated_at`) VALUES ('10', '4', '1', '12.00', '2026-12-10 20:28:01', '2026-12-10 20:28:01');
INSERT INTO `grades` (`id`, `enrollment_id`, `evaluation_id`, `score`, `created_at`, `updated_at`) VALUES ('11', '4', '2', '13.00', '2026-12-10 20:28:01', '2026-12-10 20:28:01');
INSERT INTO `grades` (`id`, `enrollment_id`, `evaluation_id`, `score`, `created_at`, `updated_at`) VALUES ('12', '4', '3', '14.00', '2026-12-10 20:28:01', '2026-12-10 20:28:01');
INSERT INTO `grades` (`id`, `enrollment_id`, `evaluation_id`, `score`, `created_at`, `updated_at`) VALUES ('13', '5', '1', '9.00', '2026-12-10 20:28:01', '2026-12-10 20:28:01');
INSERT INTO `grades` (`id`, `enrollment_id`, `evaluation_id`, `score`, `created_at`, `updated_at`) VALUES ('14', '5', '2', '11.00', '2026-12-10 20:28:01', '2026-12-10 20:28:01');
INSERT INTO `grades` (`id`, `enrollment_id`, `evaluation_id`, `score`, `created_at`, `updated_at`) VALUES ('15', '5', '3', '12.00', '2026-12-10 20:28:01', '2026-12-10 20:28:01');

CREATE TABLE `grading_deadline_events` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `course_offering_id` bigint(20) unsigned NOT NULL,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `action` varchar(40) NOT NULL,
  `previous_starts_on` date DEFAULT NULL,
  `starts_on` date DEFAULT NULL,
  `previous_ends_on` date DEFAULT NULL,
  `ends_on` date DEFAULT NULL,
  `was_enabled` tinyint(1) NOT NULL,
  `is_enabled` tinyint(1) NOT NULL,
  `reason` varchar(500) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `grading_deadline_events_course_offering_id_foreign` (`course_offering_id`),
  KEY `grading_deadline_events_user_id_foreign` (`user_id`),
  CONSTRAINT `grading_deadline_events_course_offering_id_foreign` FOREIGN KEY (`course_offering_id`) REFERENCES `course_offerings` (`id`) ON DELETE CASCADE,
  CONSTRAINT `grading_deadline_events_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


CREATE TABLE `grading_extension_requests` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `course_offering_id` bigint(20) unsigned NOT NULL,
  `teacher_id` bigint(20) unsigned NOT NULL,
  `base_ends_on` date NOT NULL,
  `requested_ends_on` date NOT NULL,
  `reason` varchar(500) NOT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'pendiente',
  `resolved_by` bigint(20) unsigned DEFAULT NULL,
  `resolved_at` timestamp NULL DEFAULT NULL,
  `admin_comment` varchar(500) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `grading_extension_requests_teacher_id_foreign` (`teacher_id`),
  KEY `grading_extension_requests_resolved_by_foreign` (`resolved_by`),
  KEY `grading_extension_requests_course_offering_id_status_index` (`course_offering_id`,`status`),
  CONSTRAINT `grading_extension_requests_course_offering_id_foreign` FOREIGN KEY (`course_offering_id`) REFERENCES `course_offerings` (`id`) ON DELETE CASCADE,
  CONSTRAINT `grading_extension_requests_resolved_by_foreign` FOREIGN KEY (`resolved_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `grading_extension_requests_teacher_id_foreign` FOREIGN KEY (`teacher_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) unsigned NOT NULL,
  `reserved_at` int(10) unsigned DEFAULT NULL,
  `available_at` int(10) unsigned NOT NULL,
  `created_at` int(10) unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `migrations` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('1', '0001_01_01_000000_create_users_table', '1');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('2', '0001_01_01_000001_create_cache_table', '1');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('3', '0001_01_01_000002_create_jobs_table', '1');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('4', '2026_01_10_000001_create_roles_and_permissions_tables', '1');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('5', '2026_01_10_000002_create_academic_tables', '1');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('6', '2026_01_10_000003_create_evaluation_tables', '1');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('7', '2026_01_10_000004_create_attendance_tables', '1');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('8', '2026_12_07_180430_add_hours_and_credits_to_courses_table', '1');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('9', '2026_12_09_120000_extend_evaluations_for_module_four', '1');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('10', '2026_12_09_150000_complete_attendance_and_grading_controls', '1');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('11', '2026_12_09_160000_add_private_justification_attachment', '1');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('12', '2026_12_10_120000_add_identification_and_grading_extensions', '1');

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `periods` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `starts_on` date NOT NULL,
  `ends_on` date NOT NULL,
  `is_current` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `periods_name_unique` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `periods` (`id`, `name`, `starts_on`, `ends_on`, `is_current`, `created_at`, `updated_at`) VALUES ('1', '2026-I', '2026-03-30', '2026-07-17', '0', '2026-12-10 20:28:01', '2026-12-10 20:28:01');
INSERT INTO `periods` (`id`, `name`, `starts_on`, `ends_on`, `is_current`, `created_at`, `updated_at`) VALUES ('2', '2026-II', '2026-08-03', '2026-11-27', '1', '2026-12-10 20:28:01', '2026-12-10 20:28:01');

CREATE TABLE `permission_role` (
  `role_id` bigint(20) unsigned NOT NULL,
  `permission_id` bigint(20) unsigned NOT NULL,
  PRIMARY KEY (`role_id`,`permission_id`),
  KEY `permission_role_permission_id_foreign` (`permission_id`),
  CONSTRAINT `permission_role_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE,
  CONSTRAINT `permission_role_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `permission_role` (`role_id`, `permission_id`) VALUES ('1', '1');
INSERT INTO `permission_role` (`role_id`, `permission_id`) VALUES ('1', '2');
INSERT INTO `permission_role` (`role_id`, `permission_id`) VALUES ('1', '3');
INSERT INTO `permission_role` (`role_id`, `permission_id`) VALUES ('1', '4');
INSERT INTO `permission_role` (`role_id`, `permission_id`) VALUES ('1', '5');
INSERT INTO `permission_role` (`role_id`, `permission_id`) VALUES ('1', '6');
INSERT INTO `permission_role` (`role_id`, `permission_id`) VALUES ('2', '1');
INSERT INTO `permission_role` (`role_id`, `permission_id`) VALUES ('2', '2');
INSERT INTO `permission_role` (`role_id`, `permission_id`) VALUES ('2', '3');
INSERT INTO `permission_role` (`role_id`, `permission_id`) VALUES ('2', '4');
INSERT INTO `permission_role` (`role_id`, `permission_id`) VALUES ('2', '5');

CREATE TABLE `permissions` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `sort_order` smallint(5) unsigned NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `permissions_slug_unique` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `permissions` (`id`, `name`, `slug`, `description`, `sort_order`, `created_at`, `updated_at`) VALUES ('1', 'Consultar mis cursos', 'cursos.consultar', 'Ver las unidades didácticas asignadas al docente.', '1', '2026-12-10 20:27:59', '2026-12-10 20:27:59');
INSERT INTO `permissions` (`id`, `name`, `slug`, `description`, `sort_order`, `created_at`, `updated_at`) VALUES ('2', 'Registrar asistencia', 'asistencia.registrar', 'Registrar la asistencia de las sesiones de clase.', '2', '2026-12-10 20:27:59', '2026-12-10 20:27:59');
INSERT INTO `permissions` (`id`, `name`, `slug`, `description`, `sort_order`, `created_at`, `updated_at`) VALUES ('3', 'Justificar faltas', 'faltas.justificar', 'Convertir una falta injustificada en justificada.', '3', '2026-12-10 20:27:59', '2026-12-10 20:27:59');
INSERT INTO `permissions` (`id`, `name`, `slug`, `description`, `sort_order`, `created_at`, `updated_at`) VALUES ('4', 'Registrar calificaciones', 'notas.registrar', 'Registrar las notas de las evaluaciones del curso.', '4', '2026-12-10 20:27:59', '2026-12-10 20:27:59');
INSERT INTO `permissions` (`id`, `name`, `slug`, `description`, `sort_order`, `created_at`, `updated_at`) VALUES ('5', 'Generar reportes de mis cursos', 'reportes.generar', 'Consultar y descargar los reportes de sus cursos.', '5', '2026-12-10 20:27:59', '2026-12-10 20:27:59');
INSERT INTO `permissions` (`id`, `name`, `slug`, `description`, `sort_order`, `created_at`, `updated_at`) VALUES ('6', 'Administrar usuarios', 'usuarios.administrar', 'Crear, editar y bloquear cuentas de acceso.', '6', '2026-12-10 20:27:59', '2026-12-10 20:27:59');

CREATE TABLE `programs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `code` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `programs_name_unique` (`name`),
  UNIQUE KEY `programs_code_unique` (`code`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `programs` (`id`, `name`, `code`, `created_at`, `updated_at`) VALUES ('1', 'Desarrollo de Sistemas de Información', 'DSI', '2026-12-10 20:28:01', '2026-12-10 20:28:01');

CREATE TABLE `role_user` (
  `role_id` bigint(20) unsigned NOT NULL,
  `user_id` bigint(20) unsigned NOT NULL,
  PRIMARY KEY (`role_id`,`user_id`),
  KEY `role_user_user_id_foreign` (`user_id`),
  CONSTRAINT `role_user_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE,
  CONSTRAINT `role_user_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `role_user` (`role_id`, `user_id`) VALUES ('1', '1');
INSERT INTO `role_user` (`role_id`, `user_id`) VALUES ('2', '2');
INSERT INTO `role_user` (`role_id`, `user_id`) VALUES ('3', '3');
INSERT INTO `role_user` (`role_id`, `user_id`) VALUES ('3', '4');
INSERT INTO `role_user` (`role_id`, `user_id`) VALUES ('3', '5');
INSERT INTO `role_user` (`role_id`, `user_id`) VALUES ('3', '6');
INSERT INTO `role_user` (`role_id`, `user_id`) VALUES ('3', '7');

CREATE TABLE `roles` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `roles_name_unique` (`name`),
  UNIQUE KEY `roles_slug_unique` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `roles` (`id`, `name`, `slug`, `description`, `created_at`, `updated_at`) VALUES ('1', 'Administrador', 'admin', 'Acceso total al sistema y a la información académica.', '2026-12-10 20:27:59', '2026-12-10 20:27:59');
INSERT INTO `roles` (`id`, `name`, `slug`, `description`, `created_at`, `updated_at`) VALUES ('2', 'Docente', 'docente', 'Gestiona la asistencia y las calificaciones de sus cursos.', '2026-12-10 20:27:59', '2026-12-10 20:27:59');
INSERT INTO `roles` (`id`, `name`, `slug`, `description`, `created_at`, `updated_at`) VALUES ('3', 'Estudiante', 'estudiante', 'Consulta su información académica y su boleta de notas.', '2026-12-10 20:27:59', '2026-12-10 20:27:59');

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `users` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `username` varchar(255) NOT NULL,
  `first_name` varchar(255) NOT NULL,
  `last_name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'activo',
  `must_change_password` tinyint(1) NOT NULL DEFAULT 0,
  `last_login_at` timestamp NULL DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `academic_code` varchar(30) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_username_unique` (`username`),
  UNIQUE KEY `users_email_unique` (`email`),
  UNIQUE KEY `users_academic_code_unique` (`academic_code`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `users` (`id`, `username`, `first_name`, `last_name`, `email`, `password`, `status`, `must_change_password`, `last_login_at`, `remember_token`, `created_at`, `updated_at`, `academic_code`) VALUES ('1', 'admin', 'Coordinación', 'académica', 'admin@example.com', '$2y$12$Dk4iv.85iqZOmGyDLj.2hOkGyKIgK.kUKg3oRqFEScQZsp0w1RjKy', 'activo', '0', NULL, NULL, '2026-12-10 20:28:00', '2026-12-10 20:28:00', NULL);
INSERT INTO `users` (`id`, `username`, `first_name`, `last_name`, `email`, `password`, `status`, `must_change_password`, `last_login_at`, `remember_token`, `created_at`, `updated_at`, `academic_code`) VALUES ('2', 'ctorres', 'Carla', 'Torres', 'ctorres@example.com', '$2y$12$DOl1Vhllh1H5nP8mnuU0RuxpjMM3wDN557tuUTzzdnUtvyy6ZP66C', 'activo', '0', NULL, NULL, '2026-12-10 20:28:00', '2026-12-10 20:28:00', NULL);
INSERT INTO `users` (`id`, `username`, `first_name`, `last_name`, `email`, `password`, `status`, `must_change_password`, `last_login_at`, `remember_token`, `created_at`, `updated_at`, `academic_code`) VALUES ('3', '2026001', 'Ana', 'Vargas', '2026001@pedropdiaz.edu.pe', '$2y$12$XEXZ5FIh5WhRQDgURzuW.eItInG5bkdF6zBuXhRl5ZQ0MAVHuT1MG', 'activo', '0', NULL, NULL, '2026-12-10 20:28:00', '2026-12-10 20:28:00', '2026001');
INSERT INTO `users` (`id`, `username`, `first_name`, `last_name`, `email`, `password`, `status`, `must_change_password`, `last_login_at`, `remember_token`, `created_at`, `updated_at`, `academic_code`) VALUES ('4', '2026002', 'Diego', 'Ramos', '2026002@pedropdiaz.edu.pe', '$2y$12$VikhFKo9Q6pvaoxPXGdXs.6q.8LV2XqiKrui9FGbaFFrTo2kxImDC', 'activo', '0', NULL, NULL, '2026-12-10 20:28:01', '2026-12-10 20:28:01', '2026002');
INSERT INTO `users` (`id`, `username`, `first_name`, `last_name`, `email`, `password`, `status`, `must_change_password`, `last_login_at`, `remember_token`, `created_at`, `updated_at`, `academic_code`) VALUES ('5', '2026003', 'Lucía', 'Mamani', '2026003@pedropdiaz.edu.pe', '$2y$12$WWzXi.X4VLU7PYPBVNSyxuzmFwGV72ZSjs.TuFJ2WGnVxisSQFvrS', 'activo', '0', NULL, NULL, '2026-12-10 20:28:01', '2026-12-10 20:28:01', '2026003');
INSERT INTO `users` (`id`, `username`, `first_name`, `last_name`, `email`, `password`, `status`, `must_change_password`, `last_login_at`, `remember_token`, `created_at`, `updated_at`, `academic_code`) VALUES ('6', '2026004', 'Luis', 'Quispe', '2026004@pedropdiaz.edu.pe', '$2y$12$evGhh2WP0TcpsqrP7RjeIeBpwLsmAo8aDVuSJIcxGd25hUGCCCOYC', 'activo', '0', NULL, NULL, '2026-12-10 20:28:01', '2026-12-10 20:28:01', '2026004');
INSERT INTO `users` (`id`, `username`, `first_name`, `last_name`, `email`, `password`, `status`, `must_change_password`, `last_login_at`, `remember_token`, `created_at`, `updated_at`, `academic_code`) VALUES ('7', '2026005', 'María', 'Flores', '2026005@pedropdiaz.edu.pe', '$2y$12$K3BwB8VTkdINMs3rukGvlONUH8ztPkZxPAI4i6WkK8tHo8Xm0AtUG', 'bloqueado', '0', NULL, NULL, '2026-12-10 20:28:01', '2026-12-10 20:28:01', '2026005');

SET FOREIGN_KEY_CHECKS=1;
