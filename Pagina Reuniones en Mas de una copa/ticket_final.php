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

<h1>🎟️ Reserva registrada</h1>

<div class="ticket-box">
<p><strong>Fecha:</strong> <span id="tDate"></span></p>
<p><strong>Horario:</strong> <span id="tTime"></span></p>
<p><strong>Nombre:</strong> <span id="tName"></span></p>
<p><strong>WhatsApp:</strong> <span id="tPhone"></span></p>

<hr>

<p class="price">
Seña: <strong>$110.000</strong>
</p>

<p style="font-size:14px;margin-top:10px;">
Se pagó la reserva del salón por el valor del <strong>50%</strong>.  
Al momento del evento deberá abonarse el monto restante de  
<strong>$110.000</strong> en el lugar.
</p>
</div>

<div class="ticket-actions">
<a href="index.html" class="btn secondary">🏠 Volver al inicio</a>

<a href="https://www.mercadopago.com.ar/pay?amount=110000&alias=TU_ALIAS_MP"
   class="btn primary">
💳 Pagar seña
</a>
</div>

</div>

<script>
document.getElementById("tDate").textContent = localStorage.getItem("date");
document.getElementById("tTime").textContent = localStorage.getItem("schedule");
document.getElementById("tName").textContent = localStorage.getItem("name");
document.getElementById("tPhone").textContent = localStorage.getItem("phone");
</script>

</body>
</html>
