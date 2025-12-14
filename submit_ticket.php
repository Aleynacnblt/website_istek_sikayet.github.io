<?php
session_start();
require_once 'db_config.php';

// Oturum ve Yetki Kontrolü
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true || $_SESSION["role"] !== 'Resident') {
    header("location: index.php"); 
    exit;
}

// Kullanıcı ID'sini ve Rolünü al
$user_id = $_SESSION["id"];

// Form gönderimi kontrolü
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Güvenlik: Formdan gelen verileri temizleme
    $category_id = trim($_POST['category_id']);
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    
    // Not: apartment_id'yi bulmak için ekstra bir sorgu gerekirdi (Occupancy tablosundan), 
    // ancak şimdilik apartment_id'yi NULL bırakıp basitleştiriyoruz (ortak alan kabul ediyoruz)
    $apartment_id = NULL; // Şimdilik NULL

    // 1. Tickets tablosuna kaydı ekle
    $sql = "INSERT INTO Tickets (user_id, apartment_id, category_id, title, description, priority, status) 
            VALUES (?, ?, ?, ?, ?, 'Medium', 'Open')"; // Varsayılan: Orta Öncelik, Açık Durum

    if ($stmt = $conn->prepare($sql)) {
        // Parametreleri bağla: (i=integer, s=string)
        // user_id(i), apartment_id(i), category_id(i), title(s), description(s)
        
        // apartment_id NULL olduğu için bind_param'da 'i' yerine 's' (string) veya uygun bir tip kullanmak gerekir.
        // Basitlik ve NULL desteklemek için biraz esnek bir yaklaşım uygulayalım:
        $stmt->bind_param("iisss", $user_id, $apartment_id, $category_id, $title, $description);

        if ($stmt->execute()) {
            $_SESSION['ticket_success'] = "Talebiniz başarıyla oluşturuldu ve havuza düştü. Takip edebilirsiniz.";
        } else {
            $_SESSION['ticket_error'] = "Talep oluşturulurken bir hata oluştu: " . $stmt->error;
        }

        $stmt->close();
    }
}
$conn->close();

// Talep sayfamıza geri yönlendir
header("location: resident_tickets.php");
exit;
?>