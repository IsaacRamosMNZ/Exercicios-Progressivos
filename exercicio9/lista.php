<?php
include 'usuarios.php';
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercicio 9</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <main class="container">
        <h1>Lista de Usuarios</h1>
        <ul>
            <?php foreach ($usuarios as $usuario): ?>
                <li><?php echo $usuario; ?></li>
            <?php endforeach; ?>
        </ul>
    </main>
</body>

</html>