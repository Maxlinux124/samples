ALTER TABLE admin_users
    ADD COLUMN role VARCHAR(30) NOT NULL DEFAULT 'admin' AFTER display_name,
    ADD COLUMN last_login_at TIMESTAMP NULL AFTER is_active;

CREATE TABLE admin_login_attempts (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    email VARCHAR(254) NOT NULL,
    ip_address VARCHAR(45) NULL,
    succeeded TINYINT(1) NOT NULL DEFAULT 0,
    attempted_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_admin_login_attempts_email_time (email, attempted_at),
    KEY idx_admin_login_attempts_ip_time (ip_address, attempted_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
