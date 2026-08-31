<?php
session_start();
if (!isset($_SESSION['username'])) { 
    header("Location: login.php"); 
    exit(); 
}
require_once 'action/connect.php';

$id = $_GET['id'];
$item_query = mysqli_query($conn_doraemon, "SELECT * FROM items WHERE item_id = '$id'");
$item = mysqli_fetch_assoc($item_query);

$types = mysqli_query($conn_doraemon, "SELECT * FROM type");
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Item — Doraemon Vault</title>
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
        }

        .custom-navbar {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(226, 232, 240, 0.8);
        }

        .brand-badge {
            background: linear-gradient(135deg, #00a8ff, var(--dm-blue-dark));
            color: white;
            padding: 8px 16px;
            border-radius: 12px;
            font-weight: 700;
            letter-spacing: -0.5px;
            box-shadow: 0 4px 12px rgba(0, 150, 230, 0.25);
        }

        .form-card {
            background: var(--card-bg);
            border: 1px solid #e2e8f0;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.03);
            padding: 32px;
        }

        .form-label {
            font-weight: 600;
            font-size: 0.875rem;
            color: var(--text-main);
            margin-bottom: 8px;
        }

        .form-control, .form-select {
            border-radius: 12px;
            border: 1px solid #cbd5e1;
            padding: 12px 16px;
            font-size: 0.95rem;
            transition: all 0.2s ease;
        }

        .form-control:focus, .form-select:focus {
            border-color: #f59e0b;
            box-shadow: 0 0 0 4px rgba(245, 158, 11, 0.15);
        }

        .btn-update {
            background: linear-gradient(135deg, #f59e0b, #d97706);
            color: white;
            border: none;
            padding: 12px;
            border-radius: 12px;
            font-weight: 600;
            box-shadow: 0 4px 14px rgba(245, 158, 11, 0.3);
            transition: all 0.2s ease;
        }

        .btn-update:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(245, 158, 11, 0.4);
            color: white;
        }

        .btn-cancel {
            background: #f1f5f9;
            color: var(--text-muted);
            border: 1px solid #e2e8f0;
            padding: 12px;
            border-radius: 12px;
            font-weight: 600;
            transition: all 0.2s ease;
            text-decoration: none;
            display: block;
            text-align: center;
        }

        .btn-cancel:hover {
            background: #e2e8f0;
            color: var(--text-main);
        }

        footer {
            margin-top: auto;
            background: #0f172a;
            color: #94a3b8;
            border-top: 1px solid #1e293b;
        }
    </style>
</head>
<body>

    <nav class="navbar custom-navbar sticky-top mb-4">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="index.php">
                <span class="brand-badge">Doraemon</span>
            </a>
        </div>
    </nav>

    <div class="container my-4 mb-5" style="max-width: 650px;">
        <div class="mb-4">
            <h3 class="fw-bold mb-1">แก้ไขข้อมูลของวิเศษ</h3>
            <p class="text-muted small mb-0">ปรับปรุงรายละเอียดไอเทมรหัส #<?php echo $item['item_id']; ?></p>
        </div>

        <div class="form-card">
            <form action="action/update_item.php" method="POST">
                <input type="hidden" name="item_id" value="<?php echo $item['item_id']; ?>">

                <div class="mb-3">
                    <label class="form-label">ชื่อของวิเศษ</label>
                    <input type="text" name="item_name" class="form-control" value="<?php echo htmlspecialchars($item['item_name']); ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">หมวดหมู่ / ประเภท</label>
                    <select name="type_id" class="form-select" required>
                        <?php while ($t = mysqli_fetch_assoc($types)) { ?>
                            <option value="<?php echo $t['type_id']; ?>" <?php if($t['type_id'] == $item['type_id']) echo 'selected'; ?>>
                                <?php echo htmlspecialchars($t['type_name']); ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">รายละเอียดความสามารถ</label>
                    <textarea name="item_description" class="form-control" rows="4" required><?php echo htmlspecialchars($item['item_description']); ?></textarea>
                </div>

                <div class="mb-4">
                    <label class="form-label">URL ลิงก์รูปภาพ (Image Link)</label>
                    <input type="text" name="item_image" class="form-control" value="<?php echo htmlspecialchars($item['item_image']); ?>" required>
                </div>

                <div class="d-flex flex-column gap-2">
                    <button type="submit" class="btn btn-update w-100">อัปเดตข้อมูล</button>
                    <a href="index.php" class="btn-cancel">ยกเลิก</a>
                </div>
            </form>
        </div>
    </div>
<footer class="py-4">
        <div class="container text-center text-md-between justify-content-between align-items-center gap-2">
            <div class="small">
                <strong>nattawut wannasuk bit23</strong> &copy; 2026 Mini Project
            </div>
        </div>
    </footer>

</body>
</html>