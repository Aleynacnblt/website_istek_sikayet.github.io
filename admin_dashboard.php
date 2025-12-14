<?php
session_start();
require_once 'db_config.php';

// Oturum ve Yetki Kontrolü
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true || $_SESSION["role"] !== 'Admin') {
    header("location: index.php"); 
    exit;
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Yönetici Kontrol Paneli</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f0f2f5; margin: 0; padding: 20px; }
        .container { max-width: 1200px; margin: auto; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 0 15px rgba(0,0,0,0.1); }
        h1 { color: #333; border-bottom: 2px solid #5cb85c; padding-bottom: 10px; }
        .welcome { background-color: #5cb85c; color: white; padding: 10px; border-radius: 5px; margin-bottom: 20px; }
        .module-list { list-style: none; padding: 0; display: flex; flex-wrap: wrap; gap: 20px; }
        .module-list li { background: #e9ecef; padding: 15px; border-radius: 5px; flex: 1 1 30%; min-width: 250px; box-shadow: 0 2px 4px rgba(0,0,0,0.05); }
        .module-list a { text-decoration: none; color: #007bff; font-weight: bold; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Admin Kontrol Paneli 👑</h1>
        <div class="welcome">
            Merhaba, **<?php echo htmlspecialchars($_SESSION["full_name"]); ?>** (Yönetici). Tüm sistemi buradan yönetebilirsiniz.
        </div>

        <h2>Sistem Yönetimi ve Raporlama Modülleri</h2>
        <ul class="module-list">
            <li>
                <a href="admin_tickets.php">Tüm Talep/Şikayet Yönetimi</a>
                <p>Yeni talepleri görüntüle, triyaj yap ve ilgili personele atama yap.</p>
            </li>
            <li>
                <a href="admin_reports.php">Analiz ve Raporlama Dashboard'u</a>
                <p>Isı Haritası, Kategori Analizi ve Personel Performansını gör.</p>
            </li>
            <li>
                <a href="admin_users.php">Kullanıcı & Personel Yönetimi</a>
                <p>Kullanıcı rolleri ve aktiflik durumlarını yönet.</p>
            </li>
            <li>
                <a href="admin_announcements.php">Duyuru Yayınlama</a>
                <p>Site sakinlerine duyuru yayınla.</p>
            </li>
        </ul>

        <p style="margin-top: 30px;"><a href="logout.php">Güvenli Çıkış Yap</a></p>
    </div>
</body>
</html>