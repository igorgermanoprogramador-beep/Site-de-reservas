<?php
// reserva.php

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitiza e pega dados
    $destino = htmlspecialchars($_POST["destino"] ?? "");
    $nome = htmlspecialchars(trim($_POST["nome"] ?? ""));
    $email = filter_var(trim($_POST["email"] ?? ""), FILTER_VALIDATE_EMAIL);

    if (!$destino || !$nome || !$email) {
        echo "<p>Dados inválidos. Por favor, volte e preencha corretamente.</p>";
        echo '<a href="index.html" class="btn">Voltar</a>';
        exit;
    }

    // Código de reserva aleatório
    $codigo = "AG" . rand(10000, 99999);
    ?>

    <!DOCTYPE html>
    <html lang="pt-BR">
    <head>
        <meta charset="UTF-8" />
        <title>Reserva Confirmada</title>
        <link rel="stylesheet" href="style.css" />
        <style>
            .container {
                max-width: 400px;
                margin: 50px auto;
                background: white;
                padding: 20px;
                border-radius: 15px;
                text-align: center;
                box-shadow: 0 5px 20px rgba(0,0,0,0.1);
                color: #333;
            }
        </style>
    </head>
    <body>
        <div class="container">
            <h1>Reserva Confirmada!</h1>
            <p><strong>Código da Reserva:</strong> <?= $codigo ?></p>
            <p><strong>Destino:</strong> <?= $destino ?></p>
            <p><strong>Nome:</strong> <?= $nome ?></p>
            <p><strong>Email:</strong> <?= $email ?></p>
            <a href="index.html" class="btn" style="margin-top: 20px; display: inline-block;">Voltar para o site</a>
        </div>
    </body>
    </html>

<?php
} else {
    header("Location: index.html");
    exit;
}
