<?php
// Hata ayıklama modları (isteğe bağlı, ama hatayı görmeyi kolaylaştırır)
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Yerel (XAMPP) Veritabanı bağlantı ayarları
define('DB_SERVER', 'localhost'); 
define('DB_USERNAME', 'root'); // XAMPP varsayılan kullanıcı adı
define('DB_PASSWORD', '');     // XAMPP varsayılan şifresi (boş bırakın)
define('DB_NAME', 'site_yonetim_db'); // Yerelde kullandığınız veritabanı adı

// MySQL bağlantısını oluşturma
$conn = new mysqli(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);

// Bağlantıyı kontrol etme
if ($conn->connect_error) {
    die("Yerel Veritabanı (XAMPP) bağlantısı başarısız: " . $conn->connect_error);
}
?>