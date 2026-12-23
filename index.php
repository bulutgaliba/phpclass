<?php
require 'baglan.php';

// 1) FORMSS GÖNDERİLDİYSE YENİ GÖREV EKLE (CREATE)
if (isset($_POST['baslik'])) {
    $baslik = trim($_POST['baslik']);

    if ($baslik != '') {
        $sorgu = $db->prepare('INSERT INTO gorevler (baslik) VALUES (?)');
        $sorgu->execute([$baslik]);
    }

    header('Location: index.php');
    exit;
}

// 2) TÜM GÖREVLERİ ÇEKK (READ)
$gorevler = $db->query('SELECT * FROM gorevler ORDER BY id DESC')->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Yapılacaklar Listesi</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 500px; margin: 40px auto; }
        .gorev { padding: 10px; border-bottom: 1px solid #ddd; }
        .bitti { text-decoration: line-through; color: gray; }
        input[type="text"] { width: 70%; padding: 8px; }
        button { padding: 8px 14px; }
    </style>
</head>
<body>
    <h2>Yapılacaklar Listesi</h2>

    <form method="POST">
        <input type="text" name="baslik" placeholder="Yeni görev yaz..." required>
        <button type="submit">Ekle</button>
    </form>

    <hr>

    <?php foreach ($gorevler as $g): ?>
        <div class="gorev">
            <span class="<?php echo $g['tamamlandi'] ? 'bitti' : ''; ?>">
                <?php echo htmlspecialchars($g['baslik']); ?>
            </span>

            <?php if (!$g['tamamlandi']): ?>
                <a href="islem.php?yap=<?php echo $g['id']; ?>">[Yapıldı]</a>
            <?php endif; ?>

            <a href="islem.php?sil=<?php echo $g['id']; ?>">[Sil]</a>
        </div>
    <?php endforeach; ?>
</body>
</html>
