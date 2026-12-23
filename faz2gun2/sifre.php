<?php
$sifre = '123456';
$hash = password_hash($sifre, PASSWORD_DEFAULT);

echo 'Düz metin: ' . $sifre . '<br>';
echo 'Hash: ' . $hash . '<br>';
echo 'Doğru mu? ' . (password_verify('123456', $hash) ? 'EVET' : 'HAYIR');
