-- ── schema.sql ──────────────────────────────────────────────────────────────
-- Run once to set up the database:
--   mysql -u root -p < schema.sql

CREATE DATABASE IF NOT EXISTS task_logger
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE task_logger;

CREATE TABLE IF NOT EXISTS tasks (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title       VARCHAR(255)                        NOT NULL,
    description TEXT                                NULL,
    priority    ENUM('low', 'medium', 'high')       NOT NULL DEFAULT 'medium',
    completed   TINYINT(1)                          NOT NULL DEFAULT 0,
    created_at  TIMESTAMP                           NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at  TIMESTAMP                           NOT NULL DEFAULT CURRENT_TIMESTAMP
                                                             ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Seed data
INSERT INTO tasks (title, description, priority, completed) VALUES
('Design system audit',     'Review all UI components for consistency',   'high',   0),
('Update dependencies',     'Run npm audit and upgrade outdated packages', 'medium', 0),
('Write API documentation', 'Document all endpoints with examples',       'medium', 0),
('Refactor auth module',    'Simplify JWT refresh flow',                  'high',   1),
('Add dark mode toggle',    'Implement user-preference dark mode',        'low',    0);
