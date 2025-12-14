<?php
session_start();
require_once 'db_config.php';

// Oturum ve Yetki Kontrolü
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true || $_SESSION["role"] !== 'Admin') {
    header("location: index.php");
    exit;
}

// 1. Personel Listesini Çekme (Atama için)
$staff_users = [];
$sql_staff = "SELECT id, full_name FROM Users WHERE role = 'Staff' AND is_active = 1";
$result_staff = $conn->query($sql_staff);
if ($result_staff && $result_staff->num_rows > 0) {
    while($row = $result_staff->fetch_assoc()) {
        $staff_users[] = $row;
    }
}

// 2. Tüm Talepleri Detaylarıyla Çekme (JOIN ile)
$sql_tickets = "
    SELECT 
        t.*, 
        c.name AS category_name, 
        u_resident.full_name AS resident_name,
        u_staff.full_name AS staff_name
    FROM Tickets t
    JOIN Categories c ON t.category_id = c.id
    JOIN Users u_resident ON t.user_id = u_resident.id
    LEFT JOIN Users u_staff ON t.assigned_to = u_staff.id
    ORDER BY t.created_at DESC
";
$result_tickets = $conn->query($sql_tickets);

// NOT: Yukarıdaki sorgu 'assigned_to' sütununu kullanır. Bu sütun tickets tablosunda yok. 
// tickets tablosuna 'assigned_to INT NULL' eklenmesi gerekir. Şimdilik staff_name NULL gelecektir.
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tüm Talep Yönetimi</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f0f2f5; padding: 20px; }
        .container { max-width: 1400px; margin: auto; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 0 15px rgba(0,0,0,0.1); }
        h1 { color: #333; border-bottom: 2px solid #5cb85c; padding-bottom: 10px; }
        .tablo { width: 100%; border-collapse: collapse; margin-top: 20px; }
        .tablo th, .tablo td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        .tablo th { background-color: #f2f2f2; }
        .status-open { color: red; font-weight: bold; }
        .status-resolved { color: green; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Tüm Talep ve Şikayet Yönetimi</h1>
<?php 
        // Başarı/Hata mesajı gösterimi
        if (isset($_SESSION['admin_success'])) {
            echo '<div style="background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; padding: 10px; border-radius: 4px; margin-bottom: 15px;">' . $_SESSION['admin_success'] . '</div>';
            unset($_SESSION['admin_success']);
        }
        if (isset($_SESSION['admin_error'])) {
            echo '<div style="background-color: #f8d7da; color: #721c24; border: 1px solid #721c24; padding: 10px; border-radius: 4px; margin-bottom: 15px;">Hata: ' . $_SESSION['admin_error'] . '</div>';
            unset($_SESSION['admin_error']);
        }
        ?>
        <p><a href="admin_dashboard.php"> Yönetici Paneline Dön</a> | <a href="logout.php">Güvenli Çıkış Yap</a></p>

        <h2>Talep Havuzu (Açık ve İşlemdeki Talepler)</h2>
        <table class="tablo">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Başlık / Açıklama</th>
                    <th>Kategori</th>
                    <th>Açan (Sakin)</th>
                    <th>Durum</th>
                    <th>Atanan Personel</th>
                    <th>Oluşturma Tarihi</th>
                    <th>İşlem</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result_tickets && $result_tickets->num_rows > 0): ?>
                    <?php while($ticket = $result_tickets->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo $ticket['id']; ?></td>
                            <td>
                                <strong><?php echo htmlspecialchars($ticket['title']); ?></strong><br>
                                <small><?php echo nl2br(htmlspecialchars(substr($ticket['description'], 0, 50) . '...')); ?></small>
                            </td>
                            <td><?php echo htmlspecialchars($ticket['category_name']); ?></td>
                            <td><?php echo htmlspecialchars($ticket['resident_name']); ?></td>
                            <td class="status-<?php echo strtolower($ticket['status']); ?>"><?php echo htmlspecialchars($ticket['status']); ?></td>
                            <td><?php echo $ticket['staff_name'] ? htmlspecialchars($ticket['staff_name']) : 'ATANMAMIŞ'; ?></td>
                            <td><?php echo date('d.m.Y H:i', strtotime($ticket['created_at'])); ?></td>
                            <td>
                                <?php if ($ticket['status'] == 'Open'): ?>
                                    <form action="assign_ticket.php" method="POST" style="margin: 0;">
                                        <input type="hidden" name="ticket_id" value="<?php echo $ticket['id']; ?>">
                                        <select name="staff_id" required>
                                            <option value="">Personel Seç</option>
                                            <?php foreach ($staff_users as $staff): ?>
                                                <option value="<?php echo $staff['id']; ?>"><?php echo htmlspecialchars($staff['full_name']); ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                        <button type="submit">Ata</button>
                                    </form>
                                <?php else: ?>
                                    Detay Gör
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="8">Kayıtlı talep bulunmamaktadır.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</body>
</html>