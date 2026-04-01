<?php
ob_start();

/**
 * Функція, яка спрацює в самому кінці виконання скрипта,
 * навіть якщо сталася фатальна помилка.
 */
function my_shutdown_handler() {
    $error = error_get_last();
    if ($error !== NULL && $error['type'] === E_ERROR) {
        ob_clean();
        http_response_code(500);
        $fix_time = date('H:i', strtotime('+2 hours'));
        echo "<!DOCTYPE html>
        <html lang='uk'>
        <head><title>Помилка сервера</title></head>
        <body style='font-family: sans-serif; text-align: center; padding: 50px;'>
            <h1 style='color: #e74c3c;'>Упс! Щось пішло не так.</h1>
            <p>Наші інженери вже працюють над виправленням.</p>
            <p><strong>Орієнтовний час вирішення проблеми:</strong> {$fix_time}</p>
            <hr>
            <small>Статус: 500 Internal Server Error</small>
        </body>
        </html>";
    } else {
        ob_end_flush();
    }
}
register_shutdown_function('my_shutdown_handler');
echo "<h1>Це працюючий сайт</h1>";
echo "<p>Якщо ви бачите цей текст, помилок не було.</p>";
?>