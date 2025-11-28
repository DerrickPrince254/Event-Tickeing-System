<?php
require_once 'config.php';

function getMpesaAccessToken() {
    $consumerKey = MPESA_CONSUMER_KEY;
    $consumerSecret = MPESA_CONSUMER_SECRET;
    
    if ($consumerKey === 'YOUR_CONSUMER_KEY' || $consumerSecret === 'YOUR_CONSUMER_SECRET') {
        return ['error' => 'Please configure your M-Pesa credentials in api/config.php'];
    }

    $url = (MPESA_ENV == 'sandbox') 
        ? 'https://sandbox.safaricom.co.ke/oauth/v1/generate?grant_type=client_credentials' 
        : 'https://api.safaricom.co.ke/oauth/v1/generate?grant_type=client_credentials';

    $curl = curl_init();
    curl_setopt($curl, CURLOPT_URL, $url);
    $credentials = base64_encode($consumerKey . ':' . $consumerSecret);
    curl_setopt($curl, CURLOPT_HTTPHEADER, array('Authorization: Basic ' . $credentials));
    curl_setopt($curl, CURLOPT_HEADER, false);
    curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);

    $curl_response = curl_exec($curl);
    $error = curl_error($curl);
    curl_close($curl);

    // Debug logging
    $logFile = 'mpesa_debug.log';
    $logMessage = date('Y-m-d H:i:s') . " - Token Request Response: " . $curl_response . "\n";
    if ($error) {
        $logMessage .= date('Y-m-d H:i:s') . " - Token Request Error: " . $error . "\n";
    }
    file_put_contents($logFile, $logMessage, FILE_APPEND);

    if ($error) {
        return ['error' => $error];
    }

    $json = json_decode($curl_response);
    if (isset($json->access_token)) {
        return $json->access_token;
    } else {
        return ['error' => 'Failed to generate token', 'response' => $json];
    }
}
?>
