<?php
$cache_file = 'cache.html';
if (file_exists($cache_file)) {
    echo file_get_contents($cache_file);
    exit;
}
ob_start();

/**
 * Тут імітується логіка вашої сторінки.
 * Для тестування можна змінити код на 404.
 */
$response_code = 200;
http_response_code($response_code);
echo "<h1>Вітаємо на сторінці!</h1>";
echo "<p>Цей контент було згенеровано о: " . date('H:i:s') . "</p>";
echo "<p>Це динамічна сторінка, яка зараз потрапить у кеш.</p>";
$content = ob_get_contents();
$current_status = http_response_code();
if ($current_status === 200) {
    file_put_contents($cache_file, $content);
} elseif ($current_status === 404) {
    if (file_exists($cache_file)) {
        unlink($cache_file);
    }
}
ob_end_flush();
?>