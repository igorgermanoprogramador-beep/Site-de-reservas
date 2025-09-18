<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = htmlspecialchars($_POST['nome']);
    $email = htmlspecialchars($_POST['email']);
    $destino = htmlspecialchars($_POST['destino']);

    echo "<h1>Reserva Confirmada!</h1>";
    echo "<p>Obrigado, <strong>$nome</strong>, pela sua reserva para <strong>$destino</strong>.</p>";
    echo "<p>Enviaremos as informações para o email: <strong>$email</strong>.</p>";
    echo '<a href="../index.html">Voltar</a>';
} else {
    header("Location: ../index.html");
}
?>
