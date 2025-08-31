<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $peso = $_POST["peso"];
    $altura = $_POST["altura"];

    $imc = $peso / ($altura * $altura);

    echo "Seu IMC é: " . number_format($imc, 2) . "<br><br>";

    if ($imc < 18.5) {
        echo "Classificação: Abaixo do peso!";
    } elseif ($imc < 25) {
        echo "Classificação: Peso normal!";
    } elseif ($imc < 30) {
        echo "Classificação: Sobrepeso!";
    } else {
        echo "Classificação: Obesidade!";
    }
}
?>

<form method="post">
    <label>Peso (kg):</label>
    <input type="text" name="peso"><br><br>

    <label>Altura (m):</label>
    <input type="text" name="altura"><br><br>

    <button type="submit">Calcular IMC</button>
</form>
