<?php
session_start();
require_once 'db_config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    $sql = "SELECT id, full_name, role, password FROM Users WHERE email = ?";
    
    if ($stmt = $conn->prepare($sql)) {
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows == 1) {
            $stmt->bind_result($id, $full_name, $role, $hashed_password);
            $stmt->fetch();
            
            // Şifre kontrolü (Güvenlik için basit eşitlik kontrolü)
            if ($password == $hashed_password) {
                
                // Oturum değişkenlerini ayarla
                $_SESSION["loggedin"] = true;
                $_SESSION["id"] = $id;
                $_SESSION["full_name"] = $full_name;
                $_SESSION["role"] = $role;

                // Role göre yönlendirme
                if ($role == 'Admin') {
                    header("location: admin_dashboard.php");
                } elseif ($role == 'Staff') {
                    header("location: staff_tasks.php");
                } elseif ($role == 'Resident') {
                    header("location: resident_tickets.php");
                }
                exit;

            } else {
                $_SESSION['login_error'] = "Geçersiz şifre.";
            }
        } else {
            $_SESSION['login_error'] = "Bu e-posta adresine kayıtlı kullanıcı bulunamadı.";
        }

        $stmt->close();
    }
}
$conn->close();

// Giriş başarılı olmazsa index sayfasına yönlendir
header("location: index.php");
exit;
?>