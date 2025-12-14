<?php
session_start();
// Bu sayfada oturum kontrolü ve giriş formunun gösterilmesi sağlanacak.
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Site İstek Şikayet Sistemi - Giriş</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; text-align: center; padding-top: 50px; }
        .login-box { width: 300px; margin: 0 auto; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
    </style>
</head>
<body>
    <div class="login-box">
        <h2>Sisteme Giriş</h2>
        <form action="login.php" method="POST">
            <input type="email" name="email" placeholder="E-posta" required><br><br>
            <input type="password" name="password" placeholder="Şifre" required><br><br>
            <button type="submit">Giriş Yap</button>
        </form>
        <p>Giriş Sayfası Hazır!</p>
    </div>
</body>
</html>