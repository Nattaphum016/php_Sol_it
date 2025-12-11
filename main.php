<?php
session_start();
require 'connect.php';

// ตรวจสอบการล็อกอิน
if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit();
}

// ดึงข้อมูลผู้ใช้
$user_id = $_SESSION['id'];
$user_name = $_SESSION['name'];
$user_position = $_SESSION['position'];

// ดึงข้อมูล Tickets ตามสิทธิ์
if ($user_position == 'admin') {
    // Admin เห็นทุกรายการ
    $sql = "SELECT * FROM tickets ORDER BY 
            CASE status 
                WHEN 'Pending' THEN 1 
                WHEN 'In Progress' THEN 2 
                WHEN 'Resolved' THEN 3 
            END, 
            created_at DESC";
    
    // นับจำนวนตามสถานะ (ทั้งหมด)
    $count_pending = mysqli_num_rows(mysqli_query($con, "SELECT * FROM tickets WHERE status = 'Pending'"));
    $count_inprogress = mysqli_num_rows(mysqli_query($con, "SELECT * FROM tickets WHERE status = 'In Progress'"));
    $count_resolved = mysqli_num_rows(mysqli_query($con, "SELECT * FROM tickets WHERE status = 'Resolved'"));
} else {
    // User เห็นเฉพาะของตัวเอง
    $sql = "SELECT * FROM tickets WHERE user_id = '$user_id' ORDER BY 
            CASE status 
                WHEN 'Pending' THEN 1 
                WHEN 'In Progress' THEN 2 
                WHEN 'Resolved' THEN 3 
            END, 
            created_at DESC";
    
    // นับจำนวนตามสถานะ (เฉพาะของตัวเอง)
    $count_pending = mysqli_num_rows(mysqli_query($con, "SELECT * FROM tickets WHERE status = 'Pending' AND user_id = '$user_id'"));
    $count_inprogress = mysqli_num_rows(mysqli_query($con, "SELECT * FROM tickets WHERE status = 'In Progress' AND user_id = '$user_id'"));
    $count_resolved = mysqli_num_rows(mysqli_query($con, "SELECT * FROM tickets WHERE status = 'Resolved' AND user_id = '$user_id'"));
}

$result = mysqli_query($con, $sql);
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - SOL IT Ticket System</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f6fa;
            min-height: 100vh;
        }
        
        .navbar {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .navbar-left h1 {
            font-size: 24px;
        }
        
        .navbar-right {
            display: flex;
            align-items: center;
            gap: 20px;
        }
        
        .btn-nav {
            background: rgba(255,255,255,0.2);
            color: white;
            text-decoration: none;
            padding: 8px 20px;
            border-radius: 5px;
            font-size: 14px;
            font-weight: 600;
            transition: background 0.3s;
            display: inline-block;
        }
        
        .btn-nav:hover {
            background: rgba(255,255,255,0.3);
        }
        
        .user-info {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .badge {
            background: rgba(255,255,255,0.2);
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }
        
        .btn-logout {
            background: rgba(255,255,255,0.2);
            color: white;
            border: none;
            padding: 8px 20px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
            transition: background 0.3s;
        }
        
        .btn-logout:hover {
            background: rgba(255,255,255,0.3);
        }
        
        .container {
            max-width: 1400px;
            margin: 30px auto;
            padding: 0 20px;
        }
        
        .stats-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .stat-card {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            border-left: 4px solid;
        }
        
        .stat-card.pending {
            border-color: #ffa502;
        }
        
        .stat-card.inprogress {
            border-color: #3742fa;
        }
        
        .stat-card.resolved {
            border-color: #2ed573;
        }
        
        .stat-card h3 {
            color: #666;
            font-size: 14px;
            margin-bottom: 10px;
        }
        
        .stat-card .number {
            font-size: 36px;
            font-weight: bold;
            color: #333;
        }
        
        .action-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }
        
        .btn-create {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            padding: 12px 30px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            font-weight: 600;
            transition: transform 0.2s, box-shadow 0.2s;
        }
        
        .btn-create:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }
        
        .table-container {
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            overflow: hidden;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
        }
        
        thead {
            background: #f8f9fa;
        }
        
        th {
            padding: 15px;
            text-align: left;
            font-weight: 600;
            color: #333;
            border-bottom: 2px solid #e0e0e0;
        }
        
        td {
            padding: 15px;
            border-bottom: 1px solid #f0f0f0;
        }
        
        tr:hover {
            background: #f8f9fa;
        }
        
        .status-badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            display: inline-block;
        }
        
        .status-pending {
            background: #fff3cd;
            color: #856404;
        }
        
        .status-inprogress {
            background: #cfe2ff;
            color: #084298;
        }
        
        .status-resolved {
            background: #d1e7dd;
            color: #0f5132;
        }
        
        .btn-action {
            padding: 6px 15px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 13px;
            margin-right: 5px;
            transition: all 0.3s;
        }
        
        .btn-edit {
            background: #3742fa;
            color: white;
        }
        
        .btn-edit:hover {
            background: #2730d4;
        }
        
        .btn-delete {
            background: #ff4757;
            color: white;
        }
        
        .btn-delete:hover {
            background: #e84118;
        }
        
        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #999;
        }
        
        .empty-state svg {
            width: 100px;
            height: 100px;
            margin-bottom: 20px;
            opacity: 0.3;
        }
        
        /* Modal Styles */
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            backdrop-filter: blur(5px);
        }
        
        .modal-content {
            background: white;
            margin: 50px auto;
            padding: 0;
            border-radius: 10px;
            width: 90%;
            max-width: 600px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.3);
            animation: slideDown 0.3s ease;
        }
        
        @keyframes slideDown {
            from {
                transform: translateY(-50px);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }
        
        .modal-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px 30px;
            border-radius: 10px 10px 0 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .modal-header h2 {
            margin: 0;
            font-size: 22px;
        }
        
        .close {
            color: white;
            font-size: 28px;
            font-weight: bold;
            cursor: pointer;
            border: none;
            background: none;
            padding: 0;
            width: 30px;
            height: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 5px;
            transition: background 0.3s;
        }
        
        .close:hover {
            background: rgba(255,255,255,0.2);
        }
        
        .modal-body {
            padding: 30px;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            color: #333;
            font-weight: 600;
            margin-bottom: 8px;
            font-size: 14px;
        }
        
        .form-group input,
        .form-group textarea,
        .form-group select {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 5px;
            font-size: 14px;
            transition: border-color 0.3s;
            font-family: inherit;
        }
        
        .form-group input:focus,
        .form-group textarea:focus,
        .form-group select:focus {
            outline: none;
            border-color: #667eea;
        }
        
        .form-group textarea {
            resize: vertical;
            min-height: 100px;
        }
        
        .modal-footer {
            padding: 20px 30px;
            border-top: 1px solid #e0e0e0;
            display: flex;
            justify-content: flex-end;
            gap: 10px;
        }
        
        .btn-submit {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            padding: 10px 25px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 600;
        }
        
        .btn-cancel {
            background: #e0e0e0;
            color: #666;
            border: none;
            padding: 10px 25px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 600;
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <div class="navbar">
        <div class="navbar-left">
            <h1>🎫 SOL IT Ticket System</h1>
        </div>
        <div class="navbar-right">
            <?php if ($user_position == 'admin'): ?>
                <a href="admin/main.php" class="btn-nav">👥 จัดการสมาชิก</a>
            <?php endif; ?>
            <div class="user-info">
                <span><?php echo $user_name; ?></span>
                <span class="badge"><?php echo $user_position == 'admin' ? 'ADMIN' : 'USER'; ?></span>
            </div>
            <a href="logout.php" style="text-decoration: none;">
                <button class="btn-logout">ออกจากระบบ</button>
            </a>
        </div>
    </div>

    <!-- Container -->
    <div class="container">
        <!-- Stats Cards -->
        <div class="stats-container">
            <div class="stat-card pending">
                <h3>รอดำเนินการ</h3>
                <div class="number"><?php echo $count_pending; ?></div>
            </div>
            <div class="stat-card inprogress">
                <h3>กำลังดำเนินการ</h3>
                <div class="number"><?php echo $count_inprogress; ?></div>
            </div>
            <div class="stat-card resolved">
                <h3>เสร็จสิ้น</h3>
                <div class="number"><?php echo $count_resolved; ?></div>
            </div>
        </div>

        <!-- Action Bar -->
        <div class="action-bar">
            <h2 style="color: #333;">
                <?php echo $user_position == 'admin' ? 'รายการแจ้งซ่อมทั้งหมด' : 'รายการแจ้งซ่อมของฉัน'; ?>
            </h2>
            <button class="btn-create" onclick="openCreateModal()">+ แจ้งซ่อมใหม่</button>
        </div>

        <!-- Table -->
        <div class="table-container">
            <?php if (mysqli_num_rows($result) > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>ชื่อผู้แจ้ง</th>
                        <th>อุปกรณ์</th>
                        <th>รายละเอียด</th>
                        <th>สถานะ</th>
                        <th>วันที่แจ้ง</th>
                        <th>จัดการ</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td>#<?php echo $row['id']; ?></td>
                        <td><?php echo htmlspecialchars($row['reporter_name']); ?></td>
                        <td><?php echo htmlspecialchars($row['device_name']); ?></td>
                        <td><?php echo htmlspecialchars(substr($row['description'], 0, 50)) . (strlen($row['description']) > 50 ? '...' : ''); ?></td>
                        <td>
                            <?php
                            $status_class = '';
                            $status_text = '';
                            switch($row['status']) {
                                case 'Pending':
                                    $status_class = 'status-pending';
                                    $status_text = 'รอดำเนินการ';
                                    break;
                                case 'In Progress':
                                    $status_class = 'status-inprogress';
                                    $status_text = 'กำลังดำเนินการ';
                                    break;
                                case 'Resolved':
                                    $status_class = 'status-resolved';
                                    $status_text = 'เสร็จสิ้น';
                                    break;
                            }
                            ?>
                            <span class="status-badge <?php echo $status_class; ?>"><?php echo $status_text; ?></span>
                        </td>
                        <td><?php echo date('d/m/Y H:i', strtotime($row['created_at'])); ?></td>
                        <td>
                            <?php if ($user_position == 'admin' || $row['user_id'] == $user_id): ?>
                                <button class="btn-action btn-edit" onclick="openEditModal(<?php echo $row['id']; ?>, '<?php echo addslashes($row['reporter_name']); ?>', '<?php echo addslashes($row['device_name']); ?>', '<?php echo addslashes($row['description']); ?>', '<?php echo $row['status']; ?>')">แก้ไข</button>
                                <button class="btn-action btn-delete" onclick="confirmDelete(<?php echo $row['id']; ?>)">ลบ</button>
                            <?php else: ?>
                                <span style="color: #999; font-size: 13px;">ไม่สามารถจัดการได้</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
            <?php else: ?>
            <div class="empty-state">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
                </svg>
                <h3>ยังไม่มีรายการแจ้งซ่อม</h3>
                <p>คลิกปุ่ม "แจ้งซ่อมใหม่" เพื่อเริ่มต้น</p>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Create Modal -->
    <div id="createModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>แจ้งซ่อมใหม่</h2>
                <button class="close" onclick="closeCreateModal()">&times;</button>
            </div>
            <form action="create_ticket.php" method="POST">
                <div class="modal-body">
                    <div class="form-group">
                        <label for="reporter_name">ชื่อผู้แจ้ง *</label>
                        <input type="text" id="reporter_name" name="reporter_name" value="<?php echo $user_name; ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="device_name">ชื่ออุปกรณ์ *</label>
                        <input type="text" id="device_name" name="device_name" required placeholder="เช่น คอมพิวเตอร์, เครื่องพิมพ์, โปรเจคเตอร์">
                    </div>
                    <div class="form-group">
                        <label for="description">รายละเอียดปัญหา *</label>
                        <textarea id="description" name="description" required placeholder="กรุณาอธิบายปัญหาให้ละเอียด..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-cancel" onclick="closeCreateModal()">ยกเลิก</button>
                    <button type="submit" class="btn-submit">บันทึก</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Edit Modal -->
    <div id="editModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>แก้ไขรายการ</h2>
                <button class="close" onclick="closeEditModal()">&times;</button>
            </div>
            <form action="update_ticket.php" method="POST">
                <input type="hidden" id="edit_id" name="id">
                <div class="modal-body">
                    <div class="form-group">
                        <label for="edit_reporter_name">ชื่อผู้แจ้ง *</label>
                        <input type="text" id="edit_reporter_name" name="reporter_name" required>
                    </div>
                    <div class="form-group">
                        <label for="edit_device_name">ชื่ออุปกรณ์ *</label>
                        <input type="text" id="edit_device_name" name="device_name" required>
                    </div>
                    <div class="form-group">
                        <label for="edit_description">รายละเอียดปัญหา *</label>
                        <textarea id="edit_description" name="description" required></textarea>
                    </div>
                    <?php if ($user_position == 'admin'): ?>
                    <div class="form-group">
                        <label for="edit_status">สถานะ *</label>
                        <select id="edit_status" name="status" required>
                            <option value="Pending">รอดำเนินการ</option>
                            <option value="In Progress">กำลังดำเนินการ</option>
                            <option value="Resolved">เสร็จสิ้น</option>
                        </select>
                    </div>
                    <?php endif; ?>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-cancel" onclick="closeEditModal()">ยกเลิก</button>
                    <button type="submit" class="btn-submit">บันทึกการแก้ไข</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Create Modal Functions
        function openCreateModal() {
            document.getElementById('createModal').style.display = 'block';
        }
        
        function closeCreateModal() {
            document.getElementById('createModal').style.display = 'none';
        }
        
        // Edit Modal Functions
        function openEditModal(id, reporter, device, description, status) {
            document.getElementById('edit_id').value = id;
            document.getElementById('edit_reporter_name').value = reporter;
            document.getElementById('edit_device_name').value = device;
            document.getElementById('edit_description').value = description;
            
            <?php if ($user_position == 'admin'): ?>
            document.getElementById('edit_status').value = status;
            <?php endif; ?>
            
            document.getElementById('editModal').style.display = 'block';
        }
        
        function closeEditModal() {
            document.getElementById('editModal').style.display = 'none';
        }
        
        // Delete Function
        function confirmDelete(id) {
            if (confirm('คุณแน่ใจหรือไม่ว่าต้องการลบรายการนี้?\n\nการลบจะไม่สามารถกู้คืนได้!')) {
                window.location.href = 'delete_ticket.php?id=' + id;
            }
        }
        
        // Close modal when clicking outside
        window.onclick = function(event) {
            const createModal = document.getElementById('createModal');
            const editModal = document.getElementById('editModal');
            if (event.target == createModal) {
                closeCreateModal();
            }
            if (event.target == editModal) {
                closeEditModal();
            }
        }
    </script>
</body>
</html>