<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $peso = $_POST["peso"];
    $altura = $_POST["altura"];

    $imc = $peso / ($altura * $altura);

    echo "Seu IMC é: ". number_format($imc,2). "<br><br>";

    if ($peso < 18.5) {
        echo "Classificação: Abaixo do peso!";
    } elseif ($peso < 25) {
        echo "Classificação: Seu peso está normal!";
    } elseif ($peso < 30) {
        echo "Classificação: Sobrepeso";
    } else {
        echo "Classificação: Obesidade";
    }
}
?>

<form method="POST">
    <label>Peso (kg):</label>
    <input type="text" name="peso"><br><br>

    <label>Altura (m):</label>
    <input type="text" name="altura"><br><br>
    
    <button type="submit" style="background-color: blue; color: yellow; border-radius: 5px; cursor: pointer">Calcular IMC</button>
</form>