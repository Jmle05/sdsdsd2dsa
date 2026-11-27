<?php
header('Content-Type: text/plain; charset=utf-8');
require __DIR__ . '/config.php';

function t_http($method, $url, $payload = null) {
    $opts = array(
        'http' => array(
            'method' => strtoupper($method),
            'timeout' => 15,
            'ignore_errors' => true,
            'header' => "Content-Type: application/json\r\n",
        ),
        'ssl' => array('verify_peer' => false, 'verify_peer_name' => false),
    );
    if ($payload !== null) $opts['http']['content'] = json_encode($payload);
    $body = @file_get_contents($url, false, stream_context_create($opts));
    $code = 0;
    if (isset($http_response_header[0]) && preg_match('#\s(\d{3})\s#', $http_response_header[0], $m)) $code = (int)$m[1];
    return array('code' => $code, 'body' => (string)$body);
}

echo "PHP: " . PHP_VERSION . "\n";
echo "openssl: " . (extension_loaded('openssl') ? 'SI' : 'NO') . "\n";
echo "allow_url_fopen: " . (ini_get('allow_url_fopen') ? 'SI' : 'NO') . "\n";

$dir = __DIR__ . '/data';
if (!is_dir($dir)) @mkdir($dir, 0755, true);
echo "data/ escribible: " . (is_writable($dir) ? 'SI' : 'NO') . "\n";

$w = defined('DISCORD_WEBHOOK') ? DISCORD_WEBHOOK : '';
echo "webhook: " . (strpos($w, 'XXXX') === false && strpos($w, 'discord.com') !== false ? 'OK' : 'MAL -> ' . $w) . "\n";

$host = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' ? 'https://' : 'http://') . $_SERVER['HTTP_HOST'];
$url  = rtrim($host . dirname($_SERVER['SCRIPT_NAME']), '/') . '/dc.php';
$r = t_http('POST', $url, array('accion' => 'iniciar', 'sid' => 'TEST_' . time()));
echo "\ndc.php: HTTP " . $r['code'] . "\nrespuesta: " . substr($r['body'], 0, 500) . "\n";

if (strpos($w, 'discord.com/api/webhooks/') !== false) {
    $r = t_http('POST', $w . '?wait=true', array('content' => 'Prueba desde api/test.php'));
    echo "\nwebhook: HTTP " . $r['code'] . "\nrespuesta: " . substr($r['body'], 0, 600) . "\n";
}