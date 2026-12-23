<?php
try {
    $db = new PDO('mysql:host=localhost;dbname=todo;charset=utf8mb4', 'root', '');
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $hata) {
    die('Bağlantı hatası: ' . $hata->getMessage());
}
echo "Bağlantı başarılı!";

//VERİ TABANI BAĞLANTISI YAPMAK İÇİN PDO KULLANILDII
