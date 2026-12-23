<?php
require 'baglan.php';

// YAPILDI İŞARETLE (UPDATE)
if (isset($_GET['yap'])) {
    $id = (int) $_GET['yap'];
    $sorgu = $db->prepare('UPDATE gorevler SET tamamlandi = 1 WHERE id = ?');
    $sorgu->execute([$id]);
}

// SİL (DELETE)
if (isset($_GET['sil'])) {
    $id = (int) $_GET['sil'];
    $sorgu = $db->prepare('DELETE FROM gorevler WHERE id = ?');
    $sorgu->execute([$id]);
}

header('Location: index.php');
exit;
