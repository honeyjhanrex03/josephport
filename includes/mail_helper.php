<?php

function sendBrevoEmail(string $toEmail, string $toName, string $subject, string $htmlContent) {
    require_once __DIR__ . '/../config/secrets.php';
    $apiKey = BREVO_API_KEY;
    
    $data = [
        'sender' => [
            'name' => 'Joseph Renz Binondo',
            'email' => 'josephrenzb@gmail.com'
        ],
        'to' => [
            [
                'email' => $toEmail,
                'name' => $toName
            ]
        ],
        'subject' => $subject,
        'htmlContent' => $htmlContent
    ];

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, 'https://api.brevo.com/v3/smtp/email');
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'accept: application/json',
        'api-key: ' . $apiKey,
        'content-type: application/json'
    ]);
    
    // Ignore SSL verification for local dev (if needed), but best to keep it true in prod.
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

    $response = curl_exec($ch);
    $err = curl_error($ch);
    curl_close($ch);
    
    return $err ? false : true;
}
