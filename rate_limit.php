<?php

$logFile = 'requests.log';
$limit = 5;          // макс. запитів
$timeWindow = 60;    // 60 секунд

$ip = $_SERVER['REMOTE_ADDR'];
$currentTime = time();
if (!file_exists($logFile)) {
    file_put_contents($logFile, '');
}

$lines = file($logFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

$validRequests = [];
foreach ($lines as $line) {
    list($loggedIp, $timestamp) = explode('|', $line);

    if ($currentTime - $timestamp <= $timeWindow) {
        $validRequests[] = $line;
    }
}

$requestCount = 0;

foreach ($validRequests as $line) {
    list($loggedIp, $timestamp) = explode('|', $line);

    if ($loggedIp === $ip) {
        $requestCount++;
    }
}

ob_start();
if ($requestCount >= $limit) {
    http_response_code(429);
    echo "<h1>429 Too Many Requests</h1>";
    echo "<p>Забагато запитів. Спробуйте пізніше.</p>";
} else {
    http_response_code(200);
    echo "<h1>200 OK</h1>";
    echo "<p>Контент доступний</p>";
    echo "<p>Час: " . date('H:i:s') . "</p>";
    $validRequests[] = $ip . '|' . $currentTime;
}
file_put_contents($logFile, implode(PHP_EOL, $validRequests) . PHP_EOL);
ob_end_flush();