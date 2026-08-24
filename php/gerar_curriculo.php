<?php

$nome = $_POST["nome"] ?? "";
$email = $_POST["email"] ?? "";
$telefone = $_POST["telefone"] ?? "";
$objetivo = $_POST["objetivo"] ?? "";

$cursos = $_POST["curso"] ?? [];
$instituicoes = $_POST["instituicao"] ?? [];
$periodos = $_POST["periodo_inst"] ?? [];

$experienciaPeriodos = $_POST["periodo_empre"] ?? [];
$empresas = $_POST["empresa"] ?? [];
$descricoes = $_POST["desc"] ?? [];

?>

<!DOCTYPE html>

<html lang="pt-BR">

<head>

    <meta charset="UTF-8">

    <title>Currículo</title>

</head>

<body>

    <h1><?= $nome ?></h1>

    <p><?= $email ?></p>

    <p><?= $telefone ?></p>


    <h2>Objetivo</h2>

    <p>
        <?= $objetivo ?>
    </p>


    <h2>Formação acadêmica</h2>

    <?php foreach ($cursos as $i => $curso): ?>

        <h3>
            <?= $curso ?>
        </h3>

        <p>
            <?= $instituicoes[$i] ?>
        </p>

        <p>
            <?= $periodos[$i] ?>
        </p>

    <?php endforeach; ?>


    <h2>Experiência profissional</h2>

    <?php foreach ($empresas as $i => $empresa): ?>

        <h3>
            <?= $empresa ?>
        </h3>

        <p>
            <?= $experienciaPeriodos[$i] ?>
        </p>

        <p>
            <?= $descricoes[$i] ?>
        </p>

    <?php endforeach; ?>


    <button onclick="window.print()">
        Imprimir / Salvar PDF
    </button>

</body>

</html>
