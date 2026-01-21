<?php
// callback.php
require_once 'config.php';

$input = file_get_contents('php://input');
$data = json_decode($input, true);

if (!$data) {
    http_response_code(400);
    exit('No data received');
}

// Example Swiftwallet callback data:
// {
//   "phone_number": "2547XXXXXXXX",
//   "amount": 240,
//   "status": "success",
//   "transaction_id": "SW123456789"
// }

$phone = $data['phone_number'] ?? '';
$amount = $data['amount'] ?? 0;
$status = $data['status'] ?? '';
$transactionId = $data['transaction_id'] ?? '';

if (!$phone || !$amount || !$status || !$transactionId) {
    http_response_code(400);
    exit('Incomplete data');
}

try {
    $pdo = getDBConnection();
    $stmt = $pdo->prepare("UPDATE payments SET status = ?, transaction_id = ?, updated_at = ? WHERE phone = ? AND amount = ?");
    $stmt->execute([$status, $transactionId, date('Y-m-d H:i:s'), $phone, $amount]);

    http_response_code(200);
    echo json_encode(['status'=>'success']);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['status'=>'error', 'message'=>$e->getMessage()]);
}
?>