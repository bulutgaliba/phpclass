<?php
require 'db.php';
$yazi = $_GET['yazi'] ?? 'Merhaba';

// AÇIKLI:
echo $yazi;

// GÜVENLİ:
// echo htmlspecialchars($yazi, ENT_QUOTES, 'UTF-8');
