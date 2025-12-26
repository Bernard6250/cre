<?php
$url = 'http://localhost/text/api/auth.php';
$data = [
    'username' => 'admin',
    'password' => 'cred2025'
];
$options = [
    'http' => [
        'method' => 'POST',
        'header' => "Content-Type: application/json\r\n",
        'content' => json_encode($data),
        'ignore_errors' => true,
    ],
];
$context = stream_context_create($options);
$response = file_get_contents($url, false, $context);
if ($response === false) {
    echo "No response from server\n";
    exit(1);
}
echo $response . "\n";

?>
