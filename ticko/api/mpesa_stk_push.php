<?php
header('Content-Type: application/json');
require_once 'config.php';
require_once 'mpesa_token.php';

// Enable error reporting for debugging (disable in production)
error_reporting(E_ALL);
ini_set('display_errors', 0);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);
$phone = $data['phone'] ?? '';
$amount = $data['amount'] ?? 1; // Default to 1 KES for testing

if (!$phone) {
    echo json_encode(['success' => false, 'message' => 'Phone number is required']);
    exit;
}

// Format phone number (must be 2547XXXXXXXX)
$phone = preg_replace('/^0/', '254', $phone);
$phone = preg_replace('/^\+254/', '254', $phone);

$accessToken = getMpesaAccessToken();

if (is_array($accessToken) && isset($accessToken['error'])) {
    echo json_encode(['success' => false, 'message' => 'Token Error: ' . $accessToken['error']]);
    exit;
}

$url = (MPESA_ENV == 'sandbox') 
    ? 'https://sandbox.safaricom.co.ke/mpesa/stkpush/v1/processrequest' 
    : 'https://api.safaricom.co.ke/mpesa/stkpush/v1/processrequest';

$timestamp = date('YmdHis');
$password = base64_encode(MPESA_SHORTCODE . MPESA_PASSKEY . $timestamp);

$curl_post_data = [
    'BusinessShortCode' => MPESA_SHORTCODE,
    'Password' => $password,
    'Timestamp' => $timestamp,
    'TransactionType' => 'CustomerPayBillOnline',
    'Amount' => $amount,
    'PartyA' => $phone,
    'PartyB' => MPESA_SHORTCODE,
    'PhoneNumber' => $phone,
    'CallBackURL' => MPESA_CALLBACK_URL,
    'AccountReference' => 'Tickify',
    'TransactionDesc' => 'Ticket Payment'
];

$curl = curl_init();
curl_setopt($curl, CURLOPT_URL, $url);
curl_setopt($curl, CURLOPT_HTTPHEADER, array('Content-Type:application/json', 'Authorization: Bearer ' . $accessToken));
curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
curl_setopt($curl, CURLOPT_POST, true);
curl_setopt($curl, CURLOPT_POSTFIELDS, json_encode($curl_post_data));
curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);

$curl_response = curl_exec($curl);
$error = curl_error($curl);
curl_close($curl);

// Debug logging
$logFile = 'mpesa_debug.log';
$logMessage = date('Y-m-d H:i:s') . " - STK Push Request Data: " . json_encode($curl_post_data) . "\n";
$logMessage .= date('Y-m-d H:i:s') . " - STK Push Response: " . $curl_response . "\n";
if ($error) {
    $logMessage .= date('Y-m-d H:i:s') . " - STK Push Error: " . $error . "\n";
}
file_put_contents($logFile, $logMessage, FILE_APPEND);

if ($error) {
    echo json_encode(['success' => false, 'message' => 'Curl Error: ' . $error]);
    exit;
}

$response = json_decode($curl_response, true);

if (isset($response['ResponseCode']) && $response['ResponseCode'] == '0') {
    echo json_encode(['success' => true, 'message' => 'STK Push initiated successfully', 'data' => $response]);
} else {
    $errorMsg = 'STK Push failed';
    if (isset($response['errorMessage'])) {
        $errorMsg .= ': ' . $response['errorMessage'];
    } elseif (isset($response['ResponseDescription'])) {
        $errorMsg .= ': ' . $response['ResponseDescription'];
    }
    echo json_encode(['success' => false, 'message' => $errorMsg, 'data' => $response]);
}
?>
