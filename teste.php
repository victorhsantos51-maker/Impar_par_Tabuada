<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerador de Tabuada</title>
</head>

<body>

    <h1>Gerador de Tabuada com Filtro de Par/Ímpar</h1>

    <form method="post">

        <label>Digite um Número:</label>
        <input type="number" name="numero" required>
        <p></p>
        <label>Mostrar apenas resultados:</label>
        <select name="filtro">
            <option value="Impar">Ímpares</option>
            <option value="Par">Pares</option>
        </select>
        <p></p>
        <input type="submit" value="Gerar Tabuada">

    </form>

    <?php

    if ($_SERVER["REQUEST_METHOD"] == "POST") {

        $numero = $_POST["numero"];
        $filtro = $_POST["filtro"];

        echo "<h3>Tabuada do $numero (apenas $filtro):</h3>";

        for ($i = 1; $i <= 10; $i++) {

            $resultado = $numero * $i;

            if ($filtro == "Par" && $resultado % 2 == 0) {

                echo "$numero x $i = $resultado <br>";

            } elseif ($filtro == "Impar" && $resultado % 2 != 0) {

                echo "$numero x $i = $resultado <br>";

            }

        }

    }

    ?>

</body>

</html>