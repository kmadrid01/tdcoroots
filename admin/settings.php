<?php
$adminActive = 'settings';
$adminPageTitle = 'Settings';
require_once __DIR__ . '/includes/admin-header.php';

$db = getDB();

// Initialize settings with defaults if table doesn't exist
$settings = [
    'site_email' => 'tdcoroots@gmail.com',
    'site_whatsapp' => '15189510159',
    'site_whatsapp_display' => '+1 (518) 951-0159',
    'site_telegram_username' => 'Tdcoroots',
    'site_telegram_url' => 'https://t.me/Tdcoroots',
    'site_facebook_url' => '',
    'site_instagram_url' => ''
];

// Try to load settings from database
try {
    $stmt = $db->query("SELECT setting_key, setting_value FROM site_settings");
    while ($row = $stmt->fetch()) {
        $settings[$row['setting_key']] = $row['setting_value'];
    }
} catch (Exception $e) {
    // Table might not exist yet, will use defaults
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verify_csrf($_POST['csrf_token'] ?? '')) {
    $siteEmail = clean_input($_POST['site_email'] ?? '');
    $siteWhatsapp = clean_input($_POST['site_whatsapp'] ?? '');
    $siteWhatsappDisplay = clean_input($_POST['site_whatsapp_display'] ?? '');
    $siteTelegramUsername = clean_input($_POST['site_telegram_username'] ?? '');
    $siteTelegramUrl = clean_input($_POST['site_telegram_url'] ?? '');
    $siteFacebookUrl = clean_input($_POST['site_facebook_url'] ?? '');
    $siteInstagramUrl = clean_input($_POST['site_instagram_url'] ?? '');
    
    // Create table if it doesn't exist
    $db->exec("CREATE TABLE IF NOT EXISTS site_settings (
        id INT AUTO_INCREMENT PRIMARY KEY,
        setting_key VARCHAR(100) NOT NULL UNIQUE,
        setting_value TEXT,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
    
    // Update or insert each setting
    $stmt = $db->prepare("INSERT INTO site_settings (setting_key, setting_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE setting_value=VALUES(setting_value)");
    
    $stmt->execute(['site_email', $siteEmail]);
    $stmt->execute(['site_whatsapp', $siteWhatsapp]);
    $stmt->execute(['site_whatsapp_display', $siteWhatsappDisplay]);
    $stmt->execute(['site_telegram_username', $siteTelegramUsername]);
    $stmt->execute(['site_telegram_url', $siteTelegramUrl]);
    $stmt->execute(['site_facebook_url', $siteFacebookUrl]);
    $stmt->execute(['site_instagram_url', $siteInstagramUrl]);
    
    // Update local settings array
    $settings['site_email'] = $siteEmail;
    $settings['site_whatsapp'] = $siteWhatsapp;
    $settings['site_whatsapp_display'] = $siteWhatsappDisplay;
    $settings['site_telegram_username'] = $siteTelegramUsername;
    $settings['site_telegram_url'] = $siteTelegramUrl;
    $settings['site_facebook_url'] = $siteFacebookUrl;
    $settings['site_instagram_url'] = $siteInstagramUrl;
    
    $successMessage = "Settings updated successfully!";
}
?>

<div class="row justify-content-center">
  <div class="col-lg-8">
    <div class="adm-card">
      <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="mb-0">Contact Settings</h5>
      </div>
      
      <?php if (isset($successMessage)): ?>
      <div class="alert alert-success alert-dismissible fade show" role="alert">
        <?= h($successMessage) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
      </div>
      <?php endif; ?>
      
      <form method="post">
        <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
        
        <div class="mb-4">
          <label class="adm-form-label">Email Address</label>
          <input type="email" name="site_email" class="adm-input" value="<?= h($settings['site_email']) ?>" required>
          <small class="text-muted">Used for contact forms and customer inquiries</small>
        </div>
        
        <div class="row">
          <div class="col-md-6 mb-4">
            <label class="adm-form-label">WhatsApp Number (digits only)</label>
            <input type="text" name="site_whatsapp" class="adm-input" value="<?= h($settings['site_whatsapp']) ?>" required>
            <small class="text-muted">For wa.me links (e.g., 15189510159)</small>
          </div>
          <div class="col-md-6 mb-4">
            <label class="adm-form-label">WhatsApp Display Format</label>
            <input type="text" name="site_whatsapp_display" class="adm-input" value="<?= h($settings['site_whatsapp_display']) ?>" required>
            <small class="text-muted">For display (e.g., +1 (518) 951-0159)</small>
          </div>
        </div>
        
        <div class="row">
          <div class="col-md-6 mb-4">
            <label class="adm-form-label">Telegram Username</label>
            <input type="text" name="site_telegram_username" class="adm-input" value="<?= h($settings['site_telegram_username']) ?>" required>
            <small class="text-muted">Without @ symbol</small>
          </div>
          <div class="col-md-6 mb-4">
            <label class="adm-form-label">Telegram URL</label>
            <input type="url" name="site_telegram_url" class="adm-input" value="<?= h($settings['site_telegram_url']) ?>" required>
            <small class="text-muted">Full Telegram profile URL</small>
          </div>
        </div>
        
        <div class="row">
          <div class="col-md-6 mb-4">
            <label class="adm-form-label">Facebook URL</label>
            <input type="url" name="site_facebook_url" class="adm-input" value="<?= h($settings['site_facebook_url']) ?>">
            <small class="text-muted">Your Facebook page URL</small>
          </div>
          <div class="col-md-6 mb-4">
            <label class="adm-form-label">Instagram URL</label>
            <input type="url" name="site_instagram_url" class="adm-input" value="<?= h($settings['site_instagram_url']) ?>">
            <small class="text-muted">Your Instagram profile URL</small>
          </div>
        </div>
        
        <div class="d-flex justify-content-end gap-2">
          <button type="submit" class="adm-btn adm-btn-primary"><i class="bi bi-check-lg"></i> Save Settings</button>
        </div>
      </form>
    </div>
    
    <div class="adm-card mt-4">
      <h5 class="mb-3">Preview</h5>
      <div class="table-responsive">
        <table class="adm-table">
          <thead><tr><th>Setting</th><th>Current Value</th></tr></thead>
          <tbody>
            <tr>
              <td><strong>Email</strong></td>
              <td><?= h($settings['site_email']) ?></td>
            </tr>
            <tr>
              <td><strong>WhatsApp (API)</strong></td>
              <td><?= h($settings['site_whatsapp']) ?></td>
            </tr>
            <tr>
              <td><strong>WhatsApp (Display)</strong></td>
              <td><?= h($settings['site_whatsapp_display']) ?></td>
            </tr>
            <tr>
              <td><strong>Telegram Username</strong></td>
              <td><?= h($settings['site_telegram_username']) ?></td>
            </tr>
            <tr>
              <td><strong>Telegram URL</strong></td>
              <td><a href="<?= h($settings['site_telegram_url']) ?>" target="_blank"><?= h($settings['site_telegram_url']) ?></a></td>
            </tr>
            <tr>
              <td><strong>Facebook URL</strong></td>
              <td><?php if ($settings['site_facebook_url']): ?><a href="<?= h($settings['site_facebook_url']) ?>" target="_blank"><?= h($settings['site_facebook_url']) ?></a><?php else: ?><em class="text-muted">Not set</em><?php endif; ?></td>
            </tr>
            <tr>
              <td><strong>Instagram URL</strong></td>
              <td><?php if ($settings['site_instagram_url']): ?><a href="<?= h($settings['site_instagram_url']) ?>" target="_blank"><?= h($settings['site_instagram_url']) ?></a><?php else: ?><em class="text-muted">Not set</em><?php endif; ?></td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<?php require_once __DIR__ . '/includes/admin-footer.php'; ?>
