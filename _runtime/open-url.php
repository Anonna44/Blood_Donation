<?php
/**
 * Usage: php open-url.php <port> [url]
 * Server jawab deya porjonto opekkha kore tarpor browser khole.
 */

$port = (int) ($argv[1] ?? 0);
$url  = $argv[2] ?? ('http://127.0.0.1:' . $port);

if ($port > 0) {
    for ($i = 0; $i < 80; $i++) {
        $conn = @fsockopen('127.0.0.1', $port, $errno, $errstr, 0.3);
        if ($conn) {
            fclose($conn);
            break;
        }
        usleep(300000);
    }
}

require __DIR__ . DIRECTORY_SEPARATOR . 'browser.php';

$exe = smd_find_browser();
echo 'Browser: ' . ($exe !== '' ? basename($exe) : 'default handler') . "\n";
echo "Khulche: {$url}\n";

smd_open_url($url);
