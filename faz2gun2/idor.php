<?php
require 'db.php';
$ben = 'ali'; // Giriş yapmış kullanıcı gibi düşün
$id = (int) ($_GET['sil'] ?? 0);

// AÇIKLI:
$s = $db->prepare('DELETE FROM notlar WHERE id = ?');
$s->execute([$id]);

// GÜVENLİ:
// $s = $db->prepare('DELETE FROM notlar WHERE id = ? AND sahip = ?');
// $s->execute([$id, $ben]);

echo 'İşlem tamam. Kalan notlar:<br>';
foreach ($db->query('SELECT * FROM notlar')->fetchAll(PDO::FETCH_ASSOC) as $n) {
    echo $n['id'] . ' - ' . $n['sahip'] . ': ' . htmlspecialchars($n['baslik']) . '<br>';
}
