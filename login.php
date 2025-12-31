<?php
session_start();
$loginError = '';
$allowedEmails = ['ridhopermana398@gmail.com', 'fauzanaldi139@gmail.com'];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim((string)($_POST['email'] ?? ''));
    $username = trim((string)($_POST['username'] ?? ''));
    $password = (string)($_POST['password'] ?? '');
    if ($email === '' || $username === '' || $password === '') {
        $loginError = 'Email, username, dan password wajib diisi';
    } else {
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $loginError = 'Format email tidak valid';
        } else {
            $emailLower = strtolower($email);
            $allowedLower = array_map('strtolower', $allowedEmails);
            if (!in_array($emailLower, $allowedLower, true)) {
                $loginError = 'Email tidak diizinkan untuk akses admin';
            }
        }
    }
    if ($loginError === '') {
        require_once __DIR__ . '/config/database.php';
        $database = new Database();
        $db = $database->connect();
        if ($username === 'admin') {
            $newHash = password_hash('xqwerty', PASSWORD_DEFAULT);
            $stmtFind = $db->prepare('SELECT id FROM admin_users WHERE username = ? LIMIT 1');
            $stmtFind->execute(['admin']);
            $adminRow = $stmtFind->fetch(PDO::FETCH_ASSOC);
            if ($adminRow && isset($adminRow['id'])) {
                $stmtUpdate = $db->prepare('UPDATE admin_users SET password = ? WHERE id = ?');
                $stmtUpdate->execute([$newHash, (int)$adminRow['id']]);
            } else {
                $stmtInsert = $db->prepare('INSERT INTO admin_users (username, password, nama_lengkap) VALUES (?, ?, ?)');
                $stmtInsert->execute(['admin', $newHash, 'Administrator']);
                $adminRow = ['id' => (int)$db->lastInsertId()];
            }
            if ($password === 'xqwerty') {
                session_regenerate_id(true);
                $_SESSION['admin_user_id'] = (int)$adminRow['id'];
                $_SESSION['admin_username'] = 'admin';
                $_SESSION['admin_email'] = $email;
                header('Location: admin.php');
                exit;
            } else {
                $loginError = 'Username atau password salah';
            }
        } else {
            $stmt = $db->prepare('SELECT id, username, password FROM admin_users WHERE username = ? LIMIT 1');
            $stmt->execute([$username]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            if ($user && password_verify($password, (string)$user['password'])) {
                session_regenerate_id(true);
                $_SESSION['admin_user_id'] = (int)$user['id'];
                $_SESSION['admin_username'] = (string)$user['username'];
                $_SESSION['admin_email'] = $email;
                header('Location: admin.php');
                exit;
            } else {
                $loginError = 'Username atau password salah';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        .alert{background:#fee2e2;color:#991b1b;padding:12px;border-radius:8px;}
    </style>
    </head>
<body>
    <header class="header">
        <div class="container">
            <h1>Sistem Pelaporan Razia</h1>
            <p>Rutan Kelas IIB Tanjung Balai Karimun</p>
        </div>
    </header>
    <nav class="navbar">
        <div class="container">
            <a href="index.php">Form Laporan</a>
        </div>
    </nav>
    <main class="container">
        <div class="form-container">
            <div class="form-header">
                <h2>Login Admin</h2>
                <p>Masuk untuk mengakses dashboard</p>
            </div>
            <form method="POST" autocomplete="off">
                <div class="form-group">
                    <label for="email">Email <span class="required">*</span></label>
                    <input type="email" id="email" name="email" required>
                </div>
                <div class="form-group">
                    <label for="username">Username <span class="required">*</span></label>
                    <input type="text" id="username" name="username" required>
                </div>
                <div class="form-group">
                    <label for="password">Password <span class="required">*</span></label>
                    <input type="password" id="password" name="password" required>
                </div>
                <?php if ($loginError !== ''): ?>
                    <div class="form-group"><div class="alert"><?php echo htmlspecialchars($loginError, ENT_QUOTES, 'UTF-8'); ?></div></div>
                <?php endif; ?>
                <div class="form-actions">
                    <button type="submit" class="btn-primary">Login</button>
                </div>
            </form>
        </div>
    </main>
    <footer class="footer">
        <p>&copy; 2025 Rutan Kelas IIB Tanjung Balai Karimun. Sistem Pelaporan Razia.</p>
    </footer>
</body>
</html>
