<?php
session_start();
// ถ้าล็อกอินอยู่แล้ว ให้เด้งไปหน้า index.php ทันที
if (isset($_SESSION['username'])) {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In — Doraemon Vault</title>
    <!-- Google Fonts & Bootstrap 5 -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <style>
        :root {
            --dm-blue: #0096e6;
            --dm-blue-dark: #0077b6;
            --bg-body: #f4f7fb;
            --card-bg: #ffffff;
            --text-main: #1e293b;
            --text-muted: #64748b;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--bg-body);
            color: var(--text-main);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .login-wrapper {
            width: 100%;
            max-width: 420px;
        }

        .brand-badge-center {
            background: linear-gradient(135deg, #00a8ff, var(--dm-blue-dark));
            color: white;
            padding: 10px 20px;
            border-radius: 16px;
            font-weight: 700;
            letter-spacing: -0.5px;
            box-shadow: 0 6px 16px rgba(0, 150, 230, 0.25);
            display: inline-block;
        }

        .login-card {
            background: var(--card-bg);
            border: 1px solid #e2e8f0;
            border-radius: 24px;
            box-shadow: 0 10px 35px rgba(0, 0, 0, 0.04);
            padding: 40px 32px;
        }

        .login-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--text-main);
            margin-bottom: 6px;
        }

        .form-label {
            font-weight: 600;
            font-size: 0.85rem;
            color: var(--text-main);
            margin-bottom: 8px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .form-control {
            border-radius: 12px;
            border: 1px solid #cbd5e1;
            padding: 12px 16px;
            font-size: 0.95rem;
            transition: all 0.2s ease;
        }

        .form-control:focus {
            border-color: var(--dm-blue);
            box-shadow: 0 0 0 4px rgba(0, 150, 230, 0.15);
        }

        .btn-login {
            background: linear-gradient(135deg, #00a8ff, var(--dm-blue-dark));
            color: white;
            border: none;
            padding: 13px;
            border-radius: 12px;
            font-weight: 600;
            font-size: 1rem;
            box-shadow: 0 4px 14px rgba(0, 150, 230, 0.3);
            transition: all 0.2s ease;
            width: 100%;
            margin-top: 10px;
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0, 150, 230, 0.4);
            color: white;
        }

        .footer-text {
            color: var(--text-muted);
            font-size: 0.825rem;
            margin-top: 24px;
        }
    </style>
</head>
<body>

    <div class="login-wrapper text-center">
        <!-- Logo Header -->
        <div class="mb-4">
            <span class="brand-badge-center fs-5">Doraemon</span>
        </div>

        <!-- Main Form Card -->
        <div class="login-card text-start">
            <h2 class="login-title text-center">Sign In</h2>
            <p class="text-muted small text-center mb-4">เข้าสู่ระบบเพื่อจัดการคลังของวิเศษ</p>

            <!-- แจ้งเตือนเมื่อรหัสผ่านผิด -->
            <?php if (isset($_GET['error'])) { ?>
                <div class="alert alert-danger rounded-3 py-2 small text-center mb-4" role="alert">
                    ⚠️ ชื่อผู้ใช้หรือรหัสผ่านไม่ถูกต้อง!
                </div>
            <?php } ?>

            <form action="check_login.php" method="POST">
                <div class="mb-3">
                    <label for="username" class="form-label">Username</label>
                    <input type="text" id="username" name="username" class="form-control" placeholder="Enter your username" required autocomplete="off">
                </div>

                <div class="mb-4">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" id="password" name="password" class="form-control" placeholder="••••••••" required>
                </div>

                <button type="submit" class="btn btn-login">Login to Vault</button>
            </form>
        </div>

        <!-- Simple Footer -->
        <p class="footer-text">
            <strong>nattawut wannasuk bit23</strong> &copy; 2026 Mini Project
        </p>
    </div>

</body>
</html>