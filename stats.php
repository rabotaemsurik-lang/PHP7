<?php
$pdo = require 'db.php';
$totalStmt = $pdo->query("SELECT COUNT(*) FROM requests WHERE created_at >= NOW() - INTERVAL 1 DAY");
$total = $totalStmt->fetchColumn();
$errorStmt = $pdo->query("SELECT COUNT(*) FROM requests WHERE status = 404 AND created_at >= NOW() - INTERVAL 1 DAY");
$errors404 = $errorStmt->fetchColumn();
$percent = $total > 0 ? ($errors404 / $total) * 100 : 0;
echo "<h2>Статистика за 24 години</h2>";
echo "Всього запитів: $total <br>";
echo "404 помилок: $errors404 <br>";
echo "Відсоток: " . round($percent, 2) . "% <br>";
if ($percent > 10) {
    $adminEmail = "admin@example.com";
    $subject = "Багато 404 помилок!";
    $message = "404 помилок: $errors404 з $total ($percent%)";
    mail($adminEmail, $subject, $message);
    echo "<p style='color:red;'>Перевищено 10% 404! Повідомлення відправлено адміну.</p>";
}