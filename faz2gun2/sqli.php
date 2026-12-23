<?php
require 'db.php';
$id = $_GET['id'] ?? 1;

// AÇIKLI:
$liste = $db->query("SELECT * FROM notlar WHERE id = $id")->fetchAll(PDO::FETCH_ASSOC);

// GÜVENLİ (alttaki 3 satırı aç, üsttekini kapat):
// $s = $db->prepare('SELECT * FROM notlar WHERE id = ?');
// $s->execute([$id]);
// $liste = $s->fetchAll(PDO::FETCH_ASSOC);

foreach ($liste as $n) {
    echo $n['id'] . ' - ' . htmlspecialchars($n['baslik']) . '<br>';
}
