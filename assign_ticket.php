<?php
session_start();
require_once 'db_config.php';

// Oturum ve Yetki Kontrolü: Sadece Admin atama yapabilir
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true || $_SESSION["role"] !== 'Admin') {
    header("location: index.php"); 
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $ticket_id = $_POST['ticket_id'];
    $staff_id = $_POST['staff_id'];
    
    if (empty($staff_id)) {
        $_SESSION['admin_error'] = "Lütfen bir personel seçin.";
        header("location: admin_tickets.php");
        exit;
    }

    // 1. Tickets tablosunu güncelleme (Atama ve Durum Değişikliği)
    $sql = "UPDATE Tickets SET assigned_to = ?, status = 'Assigned' WHERE id = ?";
    
    if ($stmt = $conn->prepare($sql)) {
        // Parametreleri bağla: assigned_to(i), ticket_id(i)
        $stmt->bind_param("ii", $staff_id, $ticket_id);

        if ($stmt->execute()) {
            $_SESSION['admin_success'] = "Talep ID: " . $ticket_id . " başarıyla personele atandı ve durumu 'Assigned' olarak güncellendi.";
            
            // 2. İşlem Kaydı (Log) Ekleme (Ticket_Actions)
            $log_user_id = $_SESSION['id']; // Atama yapan (Admin)
            $log_description = "Talep, Personel ID: {$staff_id} ({$staff_id}'nin adı daha sonra çekilebilir) kişisine atanmıştır.";
            $sql_log = "INSERT INTO Ticket_Actions (ticket_id, user_id, action_type, description) VALUES (?, ?, 'Assignment', ?)";
            
            if ($stmt_log = $conn->prepare($sql_log)) {
                $stmt_log->bind_param("iis", $ticket_id, $log_user_id, $log_description);
                $stmt_log->execute();
                $stmt_log->close();
            }

        } else {
            $_SESSION['admin_error'] = "Atama sırasında bir veritabanı hatası oluştu: " . $stmt->error;
        }

        $stmt->close();
    }
}
$conn->close();

// Talep listesi sayfasına geri yönlendir
header("location: admin_tickets.php");
exit;
?>