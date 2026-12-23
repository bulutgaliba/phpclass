<?php
$db = new PDO('mysql:host=localhost;dbname=lab;charset=utf8mb4', 'root', '');
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
