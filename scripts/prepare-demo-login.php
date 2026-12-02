<?php
declare(strict_types=1);

if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
require dirname(__DIR__) . '/includes/config.php';
require dirname(__DIR__) . '/includes/database.php';
require dirname(__DIR__) . '/includes/helpers.php';
if (!demo_login_enabled()) { fwrite(STDERR, "Demo sign-in requires non-production payment demo mode.\n"); exit(1); }
$pdo = db();
$pdo->beginTransaction();
try {
    foreach (['customer' => 'Demo Customer', 'seller' => 'Demo Seller', 'admin' => 'Demo Admin'] as $role => $name) {
        $email = $role . '@workconnect.test';
        $query = $pdo->prepare('SELECT users.*,roles.name AS role FROM users JOIN roles ON roles.id=users.role_id WHERE email=?');
        $query->execute([$email]);
        $existing = $query->fetch();
        if ($existing) {
            if (!(int) $existing['is_demo'] || $existing['role'] !== $role || $existing['status'] !== 'active' || !password_verify('Demo1234!', $existing['password_hash'])) {
                throw new RuntimeException('Existing account conflicts with demo sign-in: ' . $role);
            }
            continue;
        }
        $insert = $pdo->prepare("INSERT INTO users (role_id,name,email,password_hash,status,is_demo,theme,language,text_scale,ui_scale,email_notifications,admin_role) VALUES ((SELECT id FROM roles WHERE name=?),?,?,?,'active',1,?,?,?,?,0,?)");
        $insert->execute([$role,$name,$email,password_hash('Demo1234!', PASSWORD_DEFAULT),default_theme_setting(),default_language_setting(),default_text_scale_setting(),default_ui_scale_setting(),$role === 'admin' ? 'owner' : '']);
    }
    $pdo->commit();
    echo "Three demo sign-in accounts ready. Existing accounts preserved.\n";
} catch (Throwable $error) {
    $pdo->rollBack();
    fwrite(STDERR, $error->getMessage() . "\n");
    exit(1);
}
