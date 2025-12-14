<?php
session_start();
require_once 'db_config.php';

// Oturum ve Yetki Kontrolü: Sadece Personel bu işlemi yapabilir
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true || $_SESSION["role"] !== 'Staff') {
    header("location: index.php"); 
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $ticket_id = $_POST['ticket_id'];
    $ticket_id = (int)$ticket_id; // Güvenlik için tamsayıya zorla dönüştür
    $user_id = $_SESSION['id']; // İşlemi yapan personel

    // 1. Tickets tablosunu güncelleme (Durumu 'Resolved' yapma ve closed_at tarihini ekleme)
    // Sadece bu personele atanmış görevleri güncelleme garantisi
    $sql = "UPDATE Tickets SET status = 'Resolved', closed_at = NOW() WHERE id = ? AND assigned_to = ?";
    
    if ($stmt = $conn->prepare($sql)) {
        // Parametreleri bağla: ticket_id(i), assigned_to(i)
        $stmt->bind_param("ii", $ticket_id, $user_id);

        if ($stmt->execute()) {
            $_SESSION['staff_success'] = "Görev ID: " . $ticket_id . " başarıyla çözüldü olarak işaretlendi. Artık sakin onayına düşecektir.";
            
            // 2. İşlem Kaydı (Log) Ekleme (Ticket_Actions)
            $log_description = "Personel tarafından sorun çözülmüş ve Talep 'Çözüldü' olarak işaretlenmiştir.";
            $sql_log = "INSERT INTO Ticket_Actions (ticket_id, user_id, action_type, description) VALUES (?, ?, 'StatusChange', ?)";
            
            if ($stmt_log = $conn->prepare($sql_log)) {
                $stmt_log->bind_param("iis", $ticket_id, $user_id, $log_description);
                $stmt_log->execute();
                $stmt_log->close();
            }

        } else {
            $_SESSION['staff_error'] = "İşlem sırasında bir veritabanı hatası oluştu: " . $stmt->error;
        }

        $stmt->close();
    }
}
$conn->close();

// Personel görev listesi sayfasına geri yönlendir
header("location: staff_tasks.php");
exit;
?>