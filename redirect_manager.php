<?php
ob_start();
$config_file = 'redirects.json';
$request_uri = $_SERVER['REQUEST_URI'];
if (file_exists($config_file)) {
    $redirects = json_decode(file_get_contents($config_file), true);
    if (isset($redirects[$request_uri])) {
        $target = $redirects[$request_uri];
        if ($target === "/404") {
            http_response_code(404);
            echo "<h1>404 Not Found</h1>";
            echo "<p>Ця сторінка більше не підтримується та була видалена.</p>";
            exit;
        } else {
            header("Location: $target", true, 301);
            exit;
        }
    }
}
echo "<h1>Ласкаво просимо!</h1>";
echo "<p>Ви перебуваєте на сторінці: " . htmlspecialchars($request_uri) . "</p>";
ob_end_flush();
?>