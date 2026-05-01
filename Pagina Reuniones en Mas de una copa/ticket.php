<?php
session_start();

// Verificar si existen los datos en la sesión
$date = isset($_SESSION['date']) ? $_SESSION['date'] : '-';
$schedule = isset($_SESSION['schedule']) ? $_SESSION['schedule'] : '-';
$name = isset($_SESSION['name']) ? $_SESSION['name'] : '-';
$phone = isset($_SESSION['phone']) ? $_SESSION['phone'] : '-';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Comprobante de reserva</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="ticket.css">
</head>
<body>

<div class="ticket-container">

    <h1>🎟️ Comprobante de reserva</h1>

    <div class="ticket-box">
        <p><strong>Fecha:</strong> <?php echo htmlspecialchars($date); ?></p>
        <p><strong>Horario:</strong> <?php echo htmlspecialchars($schedule); ?></p>
        <p><strong>Nombre:</strong> <?php echo htmlspecialchars($name); ?></p>
        <p><strong>WhatsApp:</strong> <?php echo htmlspecialchars($phone); ?></p>

        <hr>

        <p class="price">Seña a pagar: <strong>$110.000</strong></p>
    </div>

    <div class="ticket-actions">
        <a href="reservar.html" class="btn secondary">❌ Volver y editar</a>
        <!-- Botón de Mercado Pago -->
        <a href="https://mpago.la/1VUvJuN" class="btn primary">
            💳 Pagar seña con Mercado Pago
        </a>
    </div>

</div>

</body>
</html>
