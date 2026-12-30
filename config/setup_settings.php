<?php
/**
 * Setup script to create site_settings table and insert default values
 * Run this file once to set up the database table
 */
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/database.php';

try {
    $db = getDB();
    
    // Create the site_settings table
    $sql = "CREATE TABLE IF NOT EXISTS site_settings (
        id INT AUTO_INCREMENT PRIMARY KEY,
        setting_key VARCHAR(100) NOT NULL UNIQUE,
        setting_value TEXT,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
    
    $db->exec($sql);
    echo "Table 'site_settings' created or already exists.<br>";
    
    // Insert default settings
    $defaults = [
        'site_email' => 'tdcoroots@gmail.com',
        'site_whatsapp' => '15189510159',
        'site_whatsapp_display' => '+1 (518) 951-0159',
        'site_telegram_username' => 'Tdcoroots',
        'site_telegram_url' => 'https://t.me/Tdcoroots',
        'site_facebook_url' => '',
        'site_instagram_url' => ''
    ];
    
    $stmt = $db->prepare("INSERT INTO site_settings (setting_key, setting_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE setting_value=VALUES(setting_value)");
    
    foreach ($defaults as $key => $value) {
        $stmt->execute([$key, $value]);
        echo "Setting '$key' inserted or updated.<br>";
    }
    
    echo "<br>Setup completed successfully!";
    echo "<br><a href='../admin/settings.php'>Go to Settings Page</a>";
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>
