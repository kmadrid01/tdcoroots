-- Create site_settings table for storing configurable contact information
CREATE TABLE IF NOT EXISTS site_settings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    setting_key VARCHAR(100) NOT NULL UNIQUE,
    setting_value TEXT,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert default settings from config.php
INSERT INTO site_settings (setting_key, setting_value) VALUES
('site_email', 'tdcoroots@gmail.com'),
('site_whatsapp', '15189510159'),
('site_whatsapp_display', '+1 (518) 951-0159'),
('site_telegram_username', 'Tdcoroots'),
('site_telegram_url', 'https://t.me/Tdcoroots')
ON DUPLICATE KEY UPDATE setting_value=VALUES(setting_value);
