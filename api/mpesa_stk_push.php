<?php
// api/mpesa_stk_push.php - Initiate M-Pesa STK Push
header('Content-Type: application/json');

// CONFIGURATION: Replace with your credentials
$consumerKey = 'YOUR_CONSUMER_KEY';
$consumerSecret = 'YOUR_CONSUMER_SECRET';
$businessShortCode = '174379'; // Test Paybill
$passkey = 'YOUR_PASSKEY';
$callbackURL = 'https://yourdomain.com/api/mpesa_callback.php';

// INPUTS: Replace with POST variables in production
$phoneNumber = isset($_POST['phone']) ? $_POST['phone'] : '2547XXXXXXXX';
$amount = isset($_POST['amount']) ? intval($_POST['amount']) : 1;

// 1. Generate Access Token
$credentials = base64_encode($consumerKey . ':' . $consumerSecret);
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, 'https://sandbox.safaricom.co.ke/oauth/v1/generate?grant_type=client_credentials');
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Authorization: Basic ' . $credentials]);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
$response = curl_exec($ch);
curl_close($ch);

$result = json_decode($response);
if (!isset($result->access_token)) {
    echo json_encode(['status' => 'error', 'message' => 'Failed to generate access token']);
    exit;
}
$accessToken = $result->access_token;

// 2. Prepare STK Push Request
$timestamp = date('YmdHis');
$password = base64_encode($businessShortCode . $passkey . $timestamp);

$stkData = [
    'BusinessShortCode' => $businessShortCode,
    'Password' => $password,
    'Timestamp' => $timestamp,
    'TransactionType' => 'CustomerPayBillOnline',
    'Amount' => $amount,
    'PartyA' => $phoneNumber,
    'PartyB' => $businessShortCode,
    'PhoneNumber' => $phoneNumber,
    'CallBackURL' => $callbackURL,
    'AccountReference' => 'PlugAndPlay',
    'TransactionDesc' => 'Accessory Purchase'
];

// 3. Send STK Push
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, 'https://sandbox.safaricom.co.ke/mpesa/stkpush/v1/processrequest');
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Content-Type: application/json',
    'Authorization: Bearer ' . $accessToken
]);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($stkData));
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
$response = curl_exec($ch);
curl_close($ch);

// Return Safaricom response
echo $response;
?>
