<?php
session_start();
require_once 'db_config.php';

// Oturum ve Yetki Kontrolü: Rolün Staff olup olmadığını kontrol et
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true || $_SESSION["role"] !== 'Staff') {
    header("location: index.php"); 
    exit;
}

$staff_id = $_SESSION["id"];

// Sadece bu personele atanmış Açık, İşlemde ve Beklemede talepleri çek
$sql_tasks = "
    SELECT 
        t.id, 
        t.title, 
        t.description, 
        t.status, 
        c.name AS category_name,
        u_resident.full_name AS resident_name,
        t.created_at
    FROM Tickets t
    JOIN Categories c ON t.category_id = c.id
    JOIN Users u_resident ON t.user_id = u_resident.id
    WHERE t.assigned_to = ? AND t.status IN ('Assigned', 'In_Progress', 'Pending')
    ORDER BY t.status DESC, t.created_at ASC
";
$tasks = [];
if ($stmt = $conn->prepare($sql_tasks)) {
    $stmt->bind_param("i", $staff_id);
    $stmt->execute();
    $result = $stmt->get_result();
    while($row = $result->fetch_assoc()) {
        $tasks[] = $row;
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Personel Görevlerim</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f0f2f5; padding: 20px; }
        .container { max-width: 1000px; margin: auto; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 0 15px rgba(0,0,0,0.1); }
        h1 { color: #007bff; border-bottom: 2px solid #007bff; padding-bottom: 10px; }
        .tablo { width: 100%; border-collapse: collapse; margin-top: 20px; }
        .tablo th, .tablo td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        .tablo th { background-color: #e9ecef; }
    </style>
</head>
<body>
    <div class="container">
        <?php 
        // Başarı/Hata mesajı gösterimi (Önceki adımdan kaldı)
        if (isset($_SESSION['staff_success'])) {
            echo '<div style="background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; padding: 10px; border-radius: 4px; margin-bottom: 15px;">' . $_SESSION['staff_success'] . '</div>';
            unset($_SESSION['staff_success']);
        }
        if (isset($_SESSION['staff_error'])) {
            echo '<div style="background-color: #f8d7da; color: #721c24; border: 1px solid #721c24; padding: 10px; border-radius: 4px; margin-bottom: 15px;">Hata: ' . $_SESSION['staff_error'] . '</div>';
            unset($_SESSION['staff_error']);
        }
        ?>
        <h1>Personel Görevlerim 👷</h1>
        <p>Merhaba, **<?php echo htmlspecialchars($_SESSION["full_name"]); ?>**. Size atanan görevleri buradan yönetebilirsiniz.</p>
        <p><a href="logout.php">Güvenli Çıkış Yap</a></p>

        <h2>Size Atanan İşler</h2>
        <table class="tablo">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Başlık / Açıklama</th>
                    <th>Kategori</th>
                    <th>Açan (Sakin)</th>
                    <th>Durum</th>
                    <th>İşlem</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($tasks)): ?>
                    <?php foreach($tasks as $task): ?>
                        <tr>
                            <td><?php echo $task['id']; ?></td>
                            <td>
                                <strong><?php echo htmlspecialchars($task['title']); ?></strong><br>
                                <small>Oluşturma: <?php echo date('d.m.Y', strtotime($task['created_at'])); ?></small>
                            </td>
                            <td><?php echo htmlspecialchars($task['category_name']); ?></td>
                            <td><?php echo htmlspecialchars($task['resident_name']); ?></td>
                            <td><?php echo htmlspecialchars($task['status']); ?></td>
                            <td>
                                <?php if ($task['status'] == 'Assigned' || $task['status'] == 'In_Progress' || $task['status'] == 'Pending'): ?>
                                    <form action="complete_ticket.php" method="POST" style="margin: 0;">
                                        <input type="hidden" name="ticket_id" value="<?php echo $task['id']; ?>">
                                        <input type="submit" value="Çözüldü Olarak İşaretle" onclick="return confirm('Bu işi Tamamlandı olarak işaretlemek istediğinizden emin misiniz?');">
                                    </form>
                                <?php else: ?>
                                    Çözüldü
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="6">Size atanmış açık görev bulunmamaktadır.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</body>
</html>