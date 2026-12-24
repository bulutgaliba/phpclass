<?php
$db = new PDO('mysql:host=localhost;dbname=lab;charset=utf8mb4', 'root', '');
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);




// CREATE TABLE notlar (
CREATE TABLE notlar (
id INT AUTO_INCREMENT PRIMARY KEY,
sahip VARCHAR(50),
baslik VARCHAR(150)
);
INSERT INTO notlar (sahip, baslik) VALUES
('ali', 'Ali nin gizli notu'),
('ayse', 'Ayse nin gizli notu');
