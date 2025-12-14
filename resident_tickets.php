<?php
session_start();
require_once 'db_config.php';

// Oturum ve Yetki Kontrolü: Rolün Resident (Site Sakini) olup olmadığını kontrol et
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true || $_SESSION["role"] !== 'Resident') {
    header("location: index.php"); // Yetkisizse giriş sayfasına gönder
    exit;
}

// Talep Kategorilerini (Categories) veritabanından çekme
$categories = [];
// Kategorilerin veritabanına eklenmediğini varsayarak, bu kodu daha sonra ekleyeceğiz.

// Kullanıcının daire bilgisini çekme (Gerekli ancak şu an için basitleştirildi)
$user_id = $_SESSION["id"];

// NOT: Kullanıcının daire bilgisi (apartment_id) 'Occupancy' tablosundan çekilmelidir.
// Şimdilik bu kısmı atlıyoruz, önce kategorileri ekleyelim.
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sakin Paneli - Taleplerim</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f0f2f5; padding: 20px; }
        .container { max-width: 900px; margin: auto; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 0 15px rgba(0,0,0,0.1); }
        h1 { color: #007bff; border-bottom: 2px solid #007bff; padding-bottom: 10px; }
        form input, form select, form textarea { width: 100%; padding: 10px; margin-bottom: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        form button { background-color: #007bff; color: white; padding: 10px 15px; border: none; border-radius: 4px; cursor: pointer; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Merhaba, <?php echo htmlspecialchars($_SESSION["full_name"]); ?>!</h1>
        <p><a href="logout.php">Güvenli Çıkış Yap</a></p>
<?php 
        // Başarı/Hata mesajı gösterimi
        if (isset($_SESSION['ticket_success'])) {
            echo '<div style="background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; padding: 10px; border-radius: 4px; margin-bottom: 15px;">' . $_SESSION['ticket_success'] . '</div>';
            unset($_SESSION['ticket_success']);
        }
        if (isset($_SESSION['ticket_error'])) {
            echo '<div style="background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; padding: 10px; border-radius: 4px; margin-bottom: 15px;">Hata: ' . $_SESSION['ticket_error'] . '</div>';
            unset($_SESSION['ticket_error']);
        }
        ?>
        <h2>Yeni Talep/Şikayet Oluştur</h2>
        <form action="submit_ticket.php" method="POST">
            <p>Konumunuz (Blok/Daire): *Bilgi sistemden otomatik çekilecektir.*</p> 

            [cite_start]<label for="category_id">Kategori Seçin[cite: 10]:</label>
            <select name="category_id" id="category_id" required>
                <option value="">-- Kategori Seçiniz --</option>
                <?php
                // Kategori Seçeneklerini doldurma
                $sql_cat = "SELECT id, name FROM Categories ORDER BY name";
                $result_cat = $conn->query($sql_cat);
                if ($result_cat->num_rows > 0) {
                    while($row = $result_cat->fetch_assoc()) {
                        echo '<option value="' . $row['id'] . '">' . htmlspecialchars($row['name']) . '</option>';
                    }
                } else {
                    echo '<option value="" disabled>Kategori bulunamadı. Yönetici eklemeli.</option>';
                }
                ?>
            </select>

            <label for="title">Kısa Başlık:</label>
            <input type="text" name="title" required>

            [cite_start]<label for="description">Detaylı Açıklama[cite: 15]:</label>
            <textarea name="description" rows="4" required></textarea>
            
            <button type="submit">Talep Oluştur</button>
        </form>

        <hr>

        <h2>Taleplerimin Durumu</h2>
        <p>Taleplerinizi burada göreceksiniz. (Geliştirme aşaması)</p>
    </div>
</body>
</html>