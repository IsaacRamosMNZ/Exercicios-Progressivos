<?php
require_once 'config/config.php';
require_once 'funcoes/saudacao.php';
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercicio 10</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <main class="container">
        <h1><?php echo $nomeSistema; ?></h1>
        <?php include 'includes/menu.php'; ?>
        <?php exibirSaudacao(); ?>
        <?php include 'includes/rodape.php'; ?>
    </main>
</body>

</html>