<?php
$dosya = "sayac.json";

// ilk çalıştırmada dosyayı oluştur
if (!file_exists($dosya)) {
    file_put_contents($dosya, json_encode([
        "toplam" => 0,
        "gunluk" => ["tarih" => date("Y-m-d"), "sayi" => 0]
    ]));
}

$veri = json_decode(file_get_contents($dosya), true);

// gün değiştiyse günlük sayacı sıfırla
$bugun = date("Y-m-d");
if ($veri["gunluk"]["tarih"] !== $bugun) {
    $veri["gunluk"]["tarih"] = $bugun;
    $veri["gunluk"]["sayi"] = 0;
}

// sayacı artır
$veri["toplam"]++;
$veri["gunluk"]["sayi"]++;

file_put_contents($dosya, json_encode($veri));
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>ziyaretçi sayacı</title>
    <style>
        body { font-family: sans-serif; text-align: center; margin-top: 80px; }
        .kutu { display: inline-block; background: #f4f4f4; padding: 20px 40px; margin: 8px; border-radius: 8px; }
        .sayi { font-size: 36px; font-weight: bold; }
    </style>
</head>
<body>
    <h1>ziyaretçi sayacı</h1>

    <div class="kutu">
        <div class="sayi"><?= $veri["gunluk"]["sayi"] ?></div>
        <div>bugün</div>
    </div>

    <div class="kutu">
        <div class="sayi"><?= $veri["toplam"] ?></div>
        <div>toplam</div>
    </div>

    <p><small>sayfayı yenile, sayı artar.</small></p>
</body>
</html>
