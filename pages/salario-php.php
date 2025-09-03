<!-- feito por renan -->


<?php
$valorhora = filter_input(INPUT_GET, "valorhora", FILTER_VALIDATE_FLOAT);
$numerohora = filter_input(INPUT_GET, "numerohora", FILTER_VALIDATE_FLOAT);
$impostos = "";
$salario = ($valorhora * $numerohora);
$valorFinal = "";
$mensagem = "";

if ($salario >2000) {
    $impostos = ($salario * 0.05);
    $valorFinal = ($salario - $impostos);
} else {
    $valorFinal = $salario;
}

$mensagem = "Seu salário é de: " . $valorFinal;

?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultado da conta</title>
    <link rel="stylesheet" href="./../css/style.css">
</head>
<body>
    <h1>Resultado da conta</h1>
    <div id="resultado">
        <p><?= $mensagem ?></p>
    </div>
</body>
</html>
