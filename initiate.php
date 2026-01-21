<?php
// initiate.php
header('Content-Type: application/json');
require_once "config.php";

// Get raw POST data
$input = json_decode(file_get_contents("php://input"), true);

if(!$input || !isset($input['name'], $input['phone'], $input['amount'])){
    echo json_encode(["status"=>"error", "message"=>"Invalid request"]);
    exit;
}

$name = trim($input['name']);
$phone = trim($input['phone']);
$amount = floatval($input['amount']);

// Validate input
if(strlen($name) < 2 || strlen($phone) < 10 || $amount <= 0){
    echo json_encode(["status"=>"error", "message"=>"Invalid input"]);
    exit;
}

// Swift Wallet API
$apiKey = "sw_ee948ede13582c351be28d0bc06925908f2e5f0ef7c10037b296fa54";
$paymentEndpoint = "https://swiftwallet.co.ke/lipa/api"; // Example endpoint

$data = [
    "name" => $name,
    "phone" => $phone,
    "amount" => $amount,
    "transaction_desc" => "NYOTA FUND Payment",
    "callback_url" => "https://yourdomain.com/callback.php"
];

$ch = curl_init($paymentEndpoint);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Authorization: Bearer $apiKey",
    "Content-Type: application/json"
]);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 30);

$response = curl_exec($ch);
$httpcode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$curlError = curl_error($ch);
curl_close($ch);

if($response){
    $resData = json_decode($response, true);
    if($resData && isset($resData['status']) && $resData['status']=="success"){
        // Optionally save transaction in DB
        $stmt = $conn->prepare("INSERT INTO payments (phone, name, amount, status, created_at) VALUES (?,?,?,?,NOW())");
        $status = "pending";
        $stmt->bind_param("ssds", $phone, $name, $amount, $status);
        $stmt->execute();
        $stmt->close();

        echo json_encode(["status"=>"success", "message"=>"STK Push sent successfully"]);
        exit;
    } else {
        $msg = $resData['message'] ?? "Payment initiation failed";
        echo json_encode(["status"=>"error", "message"=>$msg]);
        exit;
    }
} else {
    echo json_encode(["status"=>"error", "message"=>"Curl Error: $curlError, HTTP Code: $httpcode"]);
    exit;
}