
<?php
require_once 'auth.php';

$user = verifyUser();

header('Content-Type: application/json');

echo json_encode([
    'success' => true,
    'email' => $user['email'],
    'message' => 'You are authenticated!'
]);
?>
