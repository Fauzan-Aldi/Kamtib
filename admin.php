<?php
session_start();

$isLoggedIn = isset($_SESSION['admin_user_id']);
$loginError = '';
$allowedEmails = ['ridhopermana398@gmail.com', 'fauzanaldi139@gmail.com'];
if ($_SERVER['REQUEST_METHOD'] === 'GET' && !$isLoggedIn) {
    http_response_code(404);
    header('Content-Type: text/html; charset=UTF-8');
    echo '<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><title>404 Not Found</title></head><body><h1>404 Not Found</h1><p>Halaman tidak ditemukan.</p></body></html>';
    exit;
}

if (isset($_GET['logout'])) {
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
    }
    session_destroy();
    header('Location: login.php');
    exit;
}

if ($isLoggedIn) {
    $sessEmail = (string)($_SESSION['admin_email'] ?? '');
    $sessEmailLower = strtolower($sessEmail);
    $allowedLower = array_map('strtolower', $allowedEmails);
    if ($sessEmailLower === '' || !in_array($sessEmailLower, $allowedLower, true)) {
        http_response_code(404);
        header('Content-Type: text/html; charset=UTF-8');
        echo '<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><title>404 Not Found</title></head><body><h1>404 Not Found</h1><p>Halaman tidak ditemukan.</p></body></html>';
        exit;
    }
}

if (!$isLoggedIn && $_SERVER['REQUEST_METHOD'] === 'POST') {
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
                http_response_code(404);
                header('Content-Type: text/html; charset=UTF-8');
                echo '<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><title>404 Not Found</title></head><body><h1>404 Not Found</h1><p>Halaman tidak ditemukan.</p></body></html>';
                exit;
            }
        }
    }

    if ($loginError === '') {
        require_once __DIR__ . '/config/database.php';
        $database = new Database();
        $db = $database->connect();

        // Enforce admin password policy: admin must use 'xqwerty'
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

    $isLoggedIn = isset($_SESSION['admin_user_id']);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Rutan Tanjung Balai Karimun</title>
    <link rel="stylesheet" href="css/style.css">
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
            <?php if ($isLoggedIn): ?>
                <a href="admin.php?logout=1">Logout (<?php echo htmlspecialchars((string)($_SESSION['admin_username'] ?? 'admin'), ENT_QUOTES, 'UTF-8'); ?>)</a>
            <?php endif; ?>
        </div>
    </nav>

    <?php if (!$isLoggedIn): ?>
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
                        <div class="form-group">
                            <div class="alert" style="background:#fee2e2;color:#991b1b;padding:12px;border-radius:8px;">
                                <?php echo htmlspecialchars($loginError, ENT_QUOTES, 'UTF-8'); ?>
                            </div>
                        </div>
                    <?php endif; ?>

                    <div class="form-actions">
                        <button type="submit" class="btn-primary">Login</button>
                    </div>
                </form>
            </div>
        </main>
    <?php else: ?>
        <main class="container">
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-label">Total Laporan</div>
                    <div class="stat-value" id="totalLaporan">0</div>
                </div>
                <div class="stat-card">
                    <div class="stat-label">Razia Rutin</div>
                    <div class="stat-value stat-green" id="raziaRutin">0</div>
                </div>
                <div class="stat-card">
                    <div class="stat-label">Razia Insidentil</div>
                    <div class="stat-value stat-orange" id="raziaInsidentil">0</div>
                </div>
                <div class="stat-card">
                    <div class="stat-label">Razia Gabungan</div>
                    <div class="stat-value" id="raziaGabungan">0</div>
                </div>
                <div class="stat-card">
                    <div class="stat-label">Total WBP Diperiksa</div>
                    <div class="stat-value stat-purple" id="totalWBP">0</div>
                </div>
            </div>

            <div class="filter-section">
                <h3>Cek Data</h3>
                <div class="filter-grid">
                    <div class="form-group">
                        <label for="filterBulan">Bulan</label>
                        <select id="filterBulan">
                            <option value="">Semua Bulan</option>
                            <option value="1">Januari</option>
                            <option value="2">Februari</option>
                            <option value="3">Maret</option>
                            <option value="4">April</option>
                            <option value="5">Mei</option>
                            <option value="6">Juni</option>
                            <option value="7">Juli</option>
                            <option value="8">Agustus</option>
                            <option value="9">September</option>
                            <option value="10">Oktober</option>
                            <option value="11">November</option>
                            <option value="12">Desember</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="filterTahun">Tahun</label>
                        <select id="filterTahun">
                            <option value="">Semua Tahun</option>
                            <option value="2024">2024</option>
                            <option value="2025">2025</option>
                            <option value="2026">2026</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>&nbsp;</label>
                        <div class="filter-actions">
                            <button onclick="applyFilter()" class="btn-primary">Cek Data</button>
                            <button onclick="exportPDF()" class="btn-success">Export PDF</button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="table-container" id="rekapContainer" style="display:none;">
                <h3>Rekapitulasi Bulanan</h3>
                <div class="table-responsive">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Bulan/Tahun</th>
                                <th>Total Razia</th>
                                <th>Rutin</th>
                                <th>Insidentil</th>
                                <th>Total WBP</th>
                            </tr>
                        </thead>
                        <tbody id="rekapTableBody">
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="table-container">
                <h3>Daftar Laporan</h3>
                <div class="table-responsive">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>Waktu</th>
                                <th>RUPAM</th>
                                <th>Kamar</th>
                                <th>Jenis</th>
                                <th>WBP</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="laporanTableBody">
                            <tr>
                                <td colspan="7" class="text-center">Memuat data...</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>

        <div id="modalDetail" class="modal">
            <div class="modal-content">
                <span class="close" onclick="closeModal()">&times;</span>
                <h2>Detail Laporan Razia</h2>
                <div id="modalBody"></div>
            </div>
        </div>
    <?php endif; ?>

    <footer class="footer">
        <p>&copy; 2025 Rutan Kelas IIB Tanjung Balai Karimun. Sistem Pelaporan Razia.</p>
    </footer>

    <?php if ($isLoggedIn): ?>
        <script src="js/admin.js"></script>
    <?php endif; ?>
</body>
</html>
