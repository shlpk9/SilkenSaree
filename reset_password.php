<?php
// ============================================================
//  EZEE RACKS — Admin Password Reset
//  URL: http://localhost/ezee-racks-v2/reset_password.php
//  DELETE THIS FILE after use!
// ============================================================

// Lock after use
$lock = __DIR__ . '/reset.lock';
if (file_exists($lock)) {
    die('<div style="font-family:sans-serif;padding:2rem;text-align:center;background:#fee2e2;color:#991b1b;border-radius:8px;max-width:500px;margin:3rem auto">
        <h2>⚠ Already Used</h2><p>This reset script has already been run. Delete <code>reset_password.php</code> from your server.</p>
    </div>');
}

require_once __DIR__ . '/includes/db.php';

$done  = false;
$error = '';
$newHash = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user    = trim($_POST['username'] ?? 'admin');
    $newPass = $_POST['new_password'] ?? '';
    $confirm = $_POST['confirm'] ?? '';

    if (strlen($newPass) < 6) {
        $error = 'Password must be at least 6 characters.';
    } elseif ($newPass !== $confirm) {
        $error = 'Passwords do not match.';
    } else {
        $hash = password_hash($newPass, PASSWORD_DEFAULT);

        // Check if user exists
        $existing = db_row('SELECT id FROM admin_users WHERE username=?', [$user]);

        if ($existing) {
            db_exec('UPDATE admin_users SET password_hash=?, is_active=1 WHERE username=?', [$hash, $user]);
        } else {
            // Create admin user fresh
            db_exec('INSERT INTO admin_users (username, password_hash, email, is_active) VALUES (?,?,?,1)',
                [$user, $hash, 'admin@ezeeracks.com']);
        }

        // Lock the script
        file_put_contents($lock, date('Y-m-d H:i:s') . ' — reset by IP: ' . ($_SERVER['REMOTE_ADDR'] ?? ''));
        $done = true;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Reset Admin Password — Ezee Racks</title>
<style>
*{margin:0;padding:0;box-sizing:border-box}
body{font-family:Segoe UI,sans-serif;background:#f4f5f7;min-height:100vh;display:flex;align-items:center;justify-content:center;padding:1.5rem}
.box{background:#fff;border-radius:14px;box-shadow:0 8px 40px rgba(0,0,0,.12);width:100%;max-width:460px;overflow:hidden}
.top{background:linear-gradient(135deg,#922b21,#c0392b);padding:1.8rem 2rem;text-align:center;color:#fff}
.top h1{font-size:1.3rem;font-weight:700}
.top p{font-size:.8rem;opacity:.7;margin-top:.3rem}
.body{padding:2rem}
.fg{margin-bottom:1rem}
.fg label{display:block;font-size:.72rem;font-weight:700;letter-spacing:.5px;text-transform:uppercase;color:#374151;margin-bottom:.4rem}
.fg input{width:100%;padding:.7rem .9rem;border:1.5px solid #e5e7eb;border-radius:6px;font-size:.9rem;outline:none;transition:border-color .2s;font-family:inherit}
.fg input:focus{border-color:#c0392b;box-shadow:0 0 0 3px rgba(192,57,43,.1)}
.btn{width:100%;background:#c0392b;color:#fff;border:none;border-radius:6px;padding:.85rem;font-size:.95rem;font-weight:700;cursor:pointer;transition:background .2s;font-family:inherit;margin-top:.5rem}
.btn:hover{background:#922b21}
.err{background:#fee2e2;border:1px solid #fca5a5;color:#991b1b;padding:.75rem;border-radius:6px;font-size:.85rem;margin-bottom:1rem;font-weight:600}
.ok{background:#d1fae5;border:1px solid #6ee7b7;color:#065f46;padding:1.2rem;border-radius:8px;font-size:.9rem;text-align:center}
.ok h2{font-size:1.1rem;margin-bottom:.5rem}
.ok a{display:inline-block;margin-top:1rem;background:#c0392b;color:#fff;padding:.7rem 1.6rem;border-radius:6px;font-weight:700;text-decoration:none}
.warn{background:#fef9c3;border:1px solid #fde68a;color:#854d0e;padding:.75rem;border-radius:6px;font-size:.8rem;margin-top:1rem}
code{background:#f3f4f6;padding:.1rem .4rem;border-radius:3px;font-size:.82rem}
</style>
</head>
<body>
<div class="box">
  <div class="top">
    <h1>🔑 Reset Admin Password</h1>
    <p>Set a new password for the Ezee Racks admin panel</p>
  </div>
  <div class="body">

    <?php if ($done): ?>
      <div class="ok">
        <h2>✅ Password Reset Successfully!</h2>
        <p>Your admin password has been updated. You can now log in to the admin panel.</p>
        <a href="admin/index.php">Go to Admin Login →</a>
      </div>
      <div class="warn">⚠ <strong>Delete this file now!</strong> Remove <code>reset_password.php</code> from your server — it has been locked but should be deleted for security.</div>

    <?php else: ?>
      <?php if ($error): ?><div class="err">⚠ <?= htmlspecialchars($error) ?></div><?php endif; ?>

      <p style="font-size:.85rem;color:#555;margin-bottom:1.3rem;line-height:1.6">
        Enter a new password for the admin account. This will update the password in the database immediately.
      </p>

      <form method="POST">
        <div class="fg">
          <label>Admin Username</label>
          <input type="text" name="username" value="admin" required>
        </div>
        <div class="fg">
          <label>New Password</label>
          <input type="password" name="new_password" placeholder="Enter new password (min 6 chars)" required autofocus>
        </div>
        <div class="fg">
          <label>Confirm Password</label>
          <input type="password" name="confirm" placeholder="Repeat new password" required>
        </div>
        <button type="submit" class="btn">🔐 Reset Password Now</button>
      </form>

      <div class="warn" style="margin-top:1.2rem">
        ⚠ <strong>Security:</strong> Delete <code>reset_password.php</code> immediately after use. This file will auto-lock after one successful reset.
      </div>
    <?php endif; ?>

  </div>
</div>
</body>
</html>
