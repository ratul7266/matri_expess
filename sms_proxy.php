<?php
// sms_proxy.php - Green Web SMS proxy. Token ekhane thake, browser-e na.
// index.html ar ei file EK-I folder/domain-e rakhben, tahole CORS lagbe na.

$TOKEN = 'PASTE_GREENWEB_TOKEN_HERE';   // Green Web API token (greenweb.com.bd panel theke)
$KEY   = 'CHANGE_THIS_SECRET_KEY';      // nijer ekta lomba secret likhun; app-er Token box-e ei key-i din

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); exit('Error: POST only'); }
if (!hash_equals($KEY, (string)($_POST['token'] ?? ''))) { http_response_code(403); exit('Error: bad key'); }

$to  = preg_replace('/\D/', '', $_POST['to'] ?? '');
$msg = trim($_POST['message'] ?? '');
if (!preg_match('/^(88)?01\d{9}$/', $to) || $msg === '') { http_response_code(400); exit('Error: invalid number or message'); }

$ch = curl_init('https://api.greenweb.com.bd/api.php');
curl_setopt_array($ch, [
  CURLOPT_POST => true,
  CURLOPT_POSTFIELDS => http_build_query(['token' => $TOKEN, 'to' => $to, 'message' => $msg]),
  CURLOPT_RETURNTRANSFER => true,
  CURLOPT_TIMEOUT => 20,
]);
$r = curl_exec($ch);
header('Content-Type: text/plain; charset=utf-8');
echo $r !== false ? $r : 'Error: gateway unreachable';
