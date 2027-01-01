<?php
require __DIR__ . '/vendor/autoload.php';

$client = new Google\Client();
$client->setAuthConfig(__DIR__ . '/google_client_secret.json');
$client->setRedirectUri('http://localhost');
$client->addScope(Google\Service\Drive::DRIVE);
$client->setAccessType('offline');
$client->setPrompt('consent');

echo "Откройте в браузере:\n", $client->createAuthUrl(), "\n\n";
echo "Вставьте значение code из адресной строки: ";
$code = urldecode(trim(fgets(STDIN)));

$token = $client->fetchAccessTokenWithAuthCode($code);
if (isset($token['error'])) {
    exit('Ошибка: ' . ($token['error_description'] ?? $token['error']) . "\n");
}
file_put_contents(__DIR__ . '/google_access_token.json', json_encode($token));
echo "Готово\n";