<?php

class Response {
    private $status = 200;
    private $headers = [];
    public function __construct() {
        ob_start();
    }

    /**
     * Встановлює HTTP-статус відповіді
     */
    public function setStatus($code) {
        $this->status = $code;
        return $this;
    }
    /**
     * Додає заголовок до списку
     */
    public function addHeader($header) {
        $this->headers[] = $header;
        return $this;
    }
    /**
     * Очищує буфер, відправляє заголовки та виводить контент
     */
    public function send($content) {
        if (ob_get_length()) {
            ob_clean();
        }
        http_response_code($this->status);
        foreach ($this->headers as $header) {
            header($header);
        }
        echo $content;
        ob_end_flush();
    }
}

$response = new Response();
$response->setStatus(200);
$response->addHeader("Content-Type: text/html; charset=UTF-8");
$response->addHeader("X-Powered-By: MyCustomFramework");
$response->send("<h1>Вітаємо!</h1><p>Це динамічна відповідь, сформована об'єктом Response.</p>");