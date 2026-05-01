<?php
$host = "localhost";
$db = "masdeunacopa";
$user = "root";
$pass = "";

$conn = new mysqli($host, $user, $pass, $db);
if($conn->connect_error){
    die("Error de conexión");
}

$fecha = $_POST['fecha'];
$nombre = $_POST['nombre'];
$whatsapp = $_POST['whatsapp'];
$horario = $_POST['horario'];

$stmt = $conn->prepare(
    "INSERT INTO reservas (fecha, nombre, whatsapp, horario, pagado)
     VALUES (?, ?, ?, ?, 0)"
);
$stmt->bind_param("ssss", $fecha, $nombre, $whatsapp, $horario);
$stmt->execute();
$reserva_id = $stmt->insert_id;
$stmt->close();
$conn->close();

echo "<script>
localStorage.setItem('date', '$fecha');
localStorage.setItem('schedule', '$horario');
localStorage.setItem('name', '$nombre');
localStorage.setItem('phone', '$whatsapp');
localStorage.setItem('reserva_id', '$reserva_id');
window.location.href='ticket.php';
</script>";
?>
