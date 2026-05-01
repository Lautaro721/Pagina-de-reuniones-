<?php
// ===============================
// CONEXIÓN MYSQL
// ===============================
$host = "localhost";
$db = "masdeuncopa";
$user = "root";
$pass = "";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    http_response_code(500);
    exit;
}

// ===============================
// LEER WEBHOOK
// ===============================
$input = file_get_contents("php://input");
$webhook = json_decode($input, true);

// Validar que venga el payment ID
if (!isset($webhook["data"]["id"])) {
    http_response_code(200);
    exit;
}

$payment_id = $webhook["data"]["id"];

// ===============================
// CONSULTAR PAGO A MP
// ===============================
$access_token = "TU_ACCESS_TOKEN_DE_MP";

$ch = curl_init("https://api.mercadopago.com/v1/payments/$payment_id");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Authorization: Bearer $access_token",
    "Content-Type: application/json"
]);

$response = curl_exec($ch);
curl_close($ch);

$payment = json_decode($response, true);

// ===============================
// VALIDAR PAGO
// ===============================
if (
    isset($payment["status"]) &&
    $payment["status"] === "approved" &&
    isset($payment["metadata"]["reserva_id"])
) {
    $reserva_id = (int)$payment["metadata"]["reserva_id"];

    // Marcar como pagado
    $stmt = $conn->prepare("UPDATE reservas SET pagado = 1 WHERE id = ?");
    $stmt->bind_param("i", $reserva_id);
    $stmt->execute();
    $stmt->close();
}

$conn->close();
http_response_code(200);
