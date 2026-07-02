<?php
session_start();

// Cek apakah sudah login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$nama     = $_SESSION['nama'];
$username = $_SESSION['username'];
$waktu    = date("l, d F Y — H:i");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Dashboard - Tugas 6 PWB</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%);
            color: #fff;
            padding: 0;
        }

        /* Navbar */
        .navbar {
            background: rgba(255,255,255,0.05);
            backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(255,255,255,0.1);
            padding: 0 40px;
            height: 64px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .navbar-brand {
            font-size: 20px;
            font-weight: 700;
            background: linear-gradient(90deg, #6366f1, #ec4899);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .navbar-user {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .user-avatar {
            width: 38px;
            height: 38px;
            background: linear-gradient(135deg, #6366f1, #ec4899);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            font-weight: 700;
        }

        .user-info small {
            display: block;
            font-size: 12px;
            color: rgba(255,255,255,0.4);
        }

        .user-info span {
            font-size: 14px;
            font-weight: 600;
        }

        .btn-logout {
            background: rgba(239,68,68,0.15);
            color: #fca5a5;
            border: 1px solid rgba(239,68,68,0.25);
            border-radius: 8px;
            padding: 8px 16px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            font-family: 'Inter', sans-serif;
            text-decoration: none;
            transition: all 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .btn-logout:hover {
            background: rgba(239,68,68,0.25);
            border-color: rgba(239,68,68,0.4);
        }

        /* Main content */
        .main {
            max-width: 900px;
            margin: 0 auto;
            padding: 48px 24px;
        }

        /* Welcome card */
        .welcome-card {
            background: linear-gradient(135deg, rgba(99,102,241,0.2), rgba(236,72,153,0.15));
            border: 1px solid rgba(99,102,241,0.3);
            border-radius: 24px;
            padding: 40px;
            margin-bottom: 32px;
            position: relative;
            overflow: hidden;
            animation: fadeUp 0.5s ease;
        }

        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(20px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        .welcome-card::before {
            content: '🎉';
            position: absolute;
            right: 40px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 80px;
            opacity: 0.15;
        }

        .welcome-card .greeting {
            font-size: 14px;
            color: rgba(255,255,255,0.5);
            margin-bottom: 8px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .welcome-card h2 {
            font-size: 32px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .welcome-card h2 span {
            background: linear-gradient(90deg, #818cf8, #c084fc);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .welcome-card .time {
            font-size: 13px;
            color: rgba(255,255,255,0.35);
        }

        /* Info cards grid */
        .cards-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 32px;
        }

        .info-card {
            background: rgba(255,255,255,0.05);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 16px;
            padding: 28px 24px;
            animation: fadeUp 0.5s ease;
            transition: all 0.3s;
        }

        .info-card:hover {
            background: rgba(255,255,255,0.08);
            transform: translateY(-4px);
            box-shadow: 0 12px 32px rgba(0,0,0,0.3);
        }

        .card-icon {
            font-size: 36px;
            margin-bottom: 14px;
        }

        .card-label {
            font-size: 12px;
            font-weight: 600;
            color: rgba(255,255,255,0.35);
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 6px;
        }

        .card-value {
            font-size: 18px;
            font-weight: 600;
            color: #fff;
        }

        /* Session info box */
        .session-box {
            background: rgba(99,102,241,0.08);
            border: 1px solid rgba(99,102,241,0.2);
            border-radius: 16px;
            padding: 28px;
            animation: fadeUp 0.6s ease;
        }

        .session-box h3 {
            font-size: 16px;
            font-weight: 700;
            margin-bottom: 20px;
            color: #818cf8;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .session-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0 8px;
        }

        .session-table td {
            padding: 10px 14px;
            font-size: 14px;
        }

        .session-table td:first-child {
            width: 160px;
            color: rgba(255,255,255,0.4);
            font-weight: 500;
        }

        .session-table td:last-child {
            color: #fff;
            font-weight: 600;
            background: rgba(255,255,255,0.04);
            border-radius: 8px;
        }

        .badge {
            display: inline-block;
            background: rgba(99,102,241,0.2);
            color: #818cf8;
            border: 1px solid rgba(99,102,241,0.3);
            border-radius: 6px;
            padding: 2px 10px;
            font-size: 12px;
            font-weight: 600;
        }

        .badge-green {
            background: rgba(74,222,128,0.15);
            color: #4ade80;
            border-color: rgba(74,222,128,0.3);
        }
    </style>
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar">
        <div class="navbar-brand">🔐 PWB Tugas 6</div>
        <div class="navbar-user">
            <div class="user-avatar"><?= strtoupper(substr($nama, 0, 1)) ?></div>
            <div class="user-info">
                <span><?= htmlspecialchars($nama) ?></span>
                <small>@<?= htmlspecialchars($username) ?></small>
            </div>
            <a href="logout.php" class="btn-logout">🚪 Logout</a>
        </div>
    </nav>

    <!-- Main content -->
    <div class="main">

        <!-- Welcome banner -->
        <div class="welcome-card">
            <p class="greeting">Selamat Datang 👋</p>
            <h2>Halo, <span><?= htmlspecialchars($nama) ?>!</span></h2>
            <p class="time">📅 <?= $waktu ?></p>
        </div>

        <!-- Info cards -->
        <div class="cards-grid">
            <div class="info-card">
                <div class="card-icon">👤</div>
                <div class="card-label">Nama Lengkap</div>
                <div class="card-value"><?= htmlspecialchars($nama) ?></div>
            </div>
            <div class="info-card">
                <div class="card-icon">🏷️</div>
                <div class="card-label">Username</div>
                <div class="card-value"><?= htmlspecialchars($username) ?></div>
            </div>
            <div class="info-card">
                <div class="card-icon">✅</div>
                <div class="card-label">Status</div>
                <div class="card-value">Login Aktif</div>
            </div>
        </div>

        <!-- Session data -->
        <div class="session-box">
            <h3>📋 Data Session PHP</h3>
            <table class="session-table">
                <tr>
                    <td>session_id()</td>
                    <td><code><?= session_id() ?></code></td>
                </tr>
                <tr>
                    <td>$_SESSION['user_id']</td>
                    <td><?= $_SESSION['user_id'] ?></td>
                </tr>
                <tr>
                    <td>$_SESSION['username']</td>
                    <td><?= htmlspecialchars($_SESSION['username']) ?></td>
                </tr>
                <tr>
                    <td>$_SESSION['nama']</td>
                    <td><?= htmlspecialchars($_SESSION['nama']) ?></td>
                </tr>
                <tr>
                    <td>Status Enkripsi</td>
                    <td><span class="badge badge-green">✓ MD5 Password</span></td>
                </tr>
                <tr>
                    <td>Status Login</td>
                    <td><span class="badge badge-green">✓ Terautentikasi</span></td>
                </tr>
            </table>
        </div>

    </div>

</body>
</html>
