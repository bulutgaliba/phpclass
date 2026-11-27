<?php
// mesajlar json dosyasında tutuluyor
$dosya = "messages.json";

// dosya yoksa boş dizi ile başlattt
if (!file_exists($dosya)) {
    file_put_contents($dosya, "[]");
}

// form gönderildiyse kaydet
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $ad = trim($_POST["ad"] ?? "");
    $mesaj = trim($_POST["mesaj"] ?? "");

    if ($ad !== "" && $mesaj !== "") {
        $liste = json_decode(file_get_contents($dosya), true);
        $liste[] = [
            "ad" => $ad,
            "mesaj" => $mesaj,
            "tarih" => date("d.m.Y H:i")
        ];
        file_put_contents($dosya, json_encode($liste, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
        header("Location: index.php");
        exit;
    }
}

$mesajlar = json_decode(file_get_contents($dosya), true);
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>ziyaretçi defteri</title>
    <style>
        body { font-family: sans-serif; max-width: 600px; margin: 40px auto; padding: 0 16px; }
        input, textarea { width: 100%; padding: 8px; margin-bottom: 8px; box-sizing: border-box; }
        .kutu { background: #f4f4f4; padding: 12px; border-radius: 6px; margin-bottom: 8px; }
    </style>
</head>
<body>
    <h1>ziyaretçi defteri</h1>

    <form method="POST">
        <input type="text" name="ad" placeholder="adınız" required>
        <textarea name="mesaj" rows="4" placeholder="mesajınız" required></textarea>
        <button type="submit">gönder</button>
    </form>

    <hr>

    <?php if (empty($mesajlar)): ?>
        <p>henüz mesaj yok.</p>
    <?php else: ?>
        <?php foreach (array_reverse($mesajlar) as $m): ?>
            <div class="kutu">
                <strong><?= htmlspecialchars($m["ad"]) ?></strong>
                <small><?= $m["tarih"] ?></small>
                <p><?= nl2br(htmlspecialchars($m["mesaj"])) ?></p>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</body>
</html>
