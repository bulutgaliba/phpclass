<?php
session_start();

// giriş yapılmamışsa login'e geri at
if (!isset($_SESSION["kullanici"])) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>panel</title>
</head>
<body>
    <h1>hoş geldin, <?= htmlspecialchars($_SESSION["kullanici"]) ?></h1>
    <p>bu sayfayı sadece giriş yapanlar görebilir.</p>
    <p><a href="logout.php">çıkış yap</a></p>
</body>
</html>
