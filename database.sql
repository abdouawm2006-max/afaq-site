
CREATE TABLE IF NOT EXISTS registrations(
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 first_name VARCHAR(80) NOT NULL,last_name VARCHAR(80) NOT NULL,
 email VARCHAR(190) NOT NULL UNIQUE,phone VARCHAR(20) NOT NULL,
 faculty VARCHAR(120) NOT NULL,academic_year VARCHAR(50) NOT NULL,
 photo_path VARCHAR(255) DEFAULT NULL,
 status ENUM('pending','accepted','rejected') NOT NULL DEFAULT 'pending',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
 INDEX(status),INDEX(created_at)
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS admin_users(
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,username VARCHAR(60) NOT NULL UNIQUE,
 password_hash VARCHAR(255) NOT NULL,created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS site_settings(
 setting_key VARCHAR(80) PRIMARY KEY,setting_value LONGTEXT NOT NULL,
 updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;
INSERT INTO site_settings(setting_key,setting_value) VALUES
('concepts','["الابتكار","ريادة الأعمال","الإبداع","القيادة","المعرفة","التعاون"]'),
('logo_animation','{"enabled":true,"speed":0.28,"mouse_effect":true}')
ON DUPLICATE KEY UPDATE setting_key=VALUES(setting_key);
