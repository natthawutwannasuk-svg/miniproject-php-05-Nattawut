<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
require_once 'action/connect.php';

// ดึงข้อมูล items พร้อม JOIN ชื่อประเภทจากตาราง type
$sql = "SELECT items.*, type.type_name 
        FROM items 
        LEFT JOIN type ON items.type_id = type.type_id 
        ORDER BY items.item_id ASC";
$result = mysqli_query($conn_doraemon, $sql);
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Doraemon Vault — Pocket Management</title>
    <!-- Google Fonts & Bootstrap 5 -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <style>
        :root {
            --dm-blue: #0096e6;
            --dm-blue-dark: #0077b6;
            --dm-red: #ff4757;
            --dm-yellow: #fffa65;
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

        /* Modern Glass Navbar */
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

        .user-pill {
            background: #f1f5f9;
            padding: 6px 14px;
            border-radius: 30px;
            font-size: 0.9rem;
            color: var(--text-main);
            font-weight: 500;
        }

        /* Card Container */
        .main-card {
            background: var(--card-bg);
            border: 1px solid #e2e8f0;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.03);
            overflow: hidden;
        }

        /* Large & Clean Table */
        .table-custom {
            margin-bottom: 0;
        }

        .table-custom th {
            background: #f8fafc;
            color: var(--text-muted);
            font-weight: 600;
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            padding: 18px 24px;
            border-bottom: 1px solid #e2e8f0;
        }

        .table-custom td {
            padding: 20px 24px;
            vertical-align: middle;
            border-bottom: 1px solid #f1f5f9;
        }

        .table-custom tbody tr {
            transition: all 0.2s ease;
        }

        .table-custom tbody tr:hover {
            background-color: #f8fafc;
        }

        /* Image Display Frame */
        .img-container {
            width: 100px;
            height: 100px;
            border-radius: 16px;
            overflow: hidden;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.04);
        }

        .item-thumb {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.3s ease;
        }

        .table-custom tr:hover .item-thumb {
            transform: scale(1.08);
        }

        /* Modern Badges & Buttons */
        .type-pill {
            background: #e0f2fe;
            color: #0369a1;
            font-weight: 600;
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 0.825rem;
            display: inline-block;
        }

        .btn-add-custom {
            background: linear-gradient(135deg, #00a8ff, var(--dm-blue-dark));
            color: white;
            border: none;
            padding: 10px 22px;
            border-radius: 12px;
            font-weight: 600;
            box-shadow: 0 4px 14px rgba(0, 150, 230, 0.3);
            transition: all 0.2s ease;
        }

        .btn-add-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0, 150, 230, 0.4);
            color: white;
        }

        .btn-action-edit {
            background: #fffbe6;
            color: #d97706;
            border: 1px solid #fef3c7;
            border-radius: 8px;
            padding: 8px 14px;
            font-weight: 600;
            font-size: 0.85rem;
            transition: all 0.2s ease;
            text-decoration: none;
        }

        .btn-action-edit:hover {
            background: #fef3c7;
            color: #b45309;
        }

        .btn-action-del {
            background: #fff1f2;
            color: #e11d48;
            border: 1px solid #ffe4e6;
            border-radius: 8px;
            padding: 8px 14px;
            font-weight: 600;
            font-size: 0.85rem;
            transition: all 0.2s ease;
            text-decoration: none;
        }

        .btn-action-del:hover {
            background: #ffe4e6;
            color: #be123c;
        }

        /* Footer Style */
        footer {
            margin-top: auto;
            background: #0f172a;
            color: #94a3b8;
            border-top: 1px solid #1e293b;
        }
    </style>
</head>
<body>

    <!-- Header Navigation -->
    <nav class="navbar custom-navbar sticky-top mb-4">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="index.php">
                <span class="brand-badge">Doraemon</span>
            </a>
            <div class="d-flex align-items-center gap-3">
                <div class="user-pill d-none d-sm-block">
                    👤 Logged in as <strong class="text-dark"><?php echo htmlspecialchars($_SESSION['username']); ?></strong>
                </div>
                <a href="logout.php" class="btn btn-outline-danger btn-sm rounded-pill px-3">Logout</a>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container my-3 mb-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h3 class="fw-bold mb-1">คลังของวิเศษ</h3>
                <p class="text-muted small mb-0">จัดการรายการไอเทมในกระเป๋าสี่มิติ</p>
            </div>
            <a href="add_item.php" class="btn btn-add-custom">
                + เพิ่มของวิเศษใหม่
            </a>
        </div>

        <div class="main-card">
            <div class="table-responsive">
                <table class="table table-custom align-middle">
                    <thead>
                        <tr>
                            <th width="80" class="text-center">#</th>
                            <th width="140">รูปแสดงผล</th>
                            <th>ชื่อของวิเศษ</th>
                            <th>ประเภท</th>
                            <th width="35%">รายละเอียด</th>
                            <th width="160" class="text-center">จัดการ</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                        <tr>
                            <td class="text-center fw-bold text-muted">#<?php echo $row['item_id']; ?></td>
                            <td>
                                <div class="img-container">
                                    <img src="<?php echo htmlspecialchars($row['item_image']); ?>" class="item-thumb" alt="ของวิเศษ">
                                </div>
                            </td>
                            <td>
                                <div class="fw-bold text-dark fs-6"><?php echo htmlspecialchars($row['item_name']); ?></div>
                            </td>
                            <td>
                                <span class="type-pill"><?php echo htmlspecialchars($row['type_name']); ?></span>
                            </td>
                            <td class="text-secondary small line-clamp">
                                <?php echo htmlspecialchars($row['item_description']); ?>
                            </td>
                            <td class="text-center">
                                <div class="d-flex justify-content-center gap-2">
                                    <a href="edit_item.php?id=<?php echo $row['item_id']; ?>" class="btn-action-edit">แก้ไข</a>
                                    <a href="action/delete_item.php?id=<?php echo $row['item_id']; ?>" class="btn-action-del" onclick="return confirm('คุณแน่ใจหรือไม่ว่าต้องการลบรายการนี้?');">ลบ</a>
                                </div>
                            </td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Cool Dark Footer -->
    <footer class="py-4">
        <div class="container text-center text-md-between justify-content-between align-items-center gap-2">
            <div class="small">
                <strong>nattawut wannasuk bit23</strong> &copy; 2026 Mini Project
        </div>
    </footer>

</body>
</html>