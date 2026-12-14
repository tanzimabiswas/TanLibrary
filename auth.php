
<?php

function verifyUser() {

    $token = $_SERVER['HTTP_AUTHORIZATION'] ?? '';

    if (!preg_match('/^Bearer\s+(.+)$/i', $token, $matches)) {
        http_response_code(401);
        exit('Unauthorized');
    }

    $accessToken = $matches[1];

    $projectUrl = 'YOUR_SUPABASE_PROJECT_URL';
    $publishableKey = 'YOUR_SUPABASE_PUBLISHABLE_KEY';

    $ch = curl_init($projectUrl . '/auth/v1/user');

    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HTTPHEADER => [
            'apikey: ' . $publishableKey,
            'Authorization: Bearer ' . $accessToken
        ]
    ]);

    $response = curl_exec($ch);
    $status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($status !== 200) {
        http_response_code(401);
        exit('Invalid or expired session');
    }

    return json_decode($response, true);
}
?>
