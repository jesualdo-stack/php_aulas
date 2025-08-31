<?php
function calcularIMC($peso,$altura) {
    return $peso / ($altura * $altura);
}

$peso = 110;
$altura = 1.75;

$imc = calcularIMC($peso,$altura);

echo "Seu IMC é:". number_format($imc,2)."<br><br>";

if ($imc <= 18.5) {
    echo "Classificação abaixo do peso!";
} elseif ($imc <= 25) {
    echo "Classificação: Peso normal";
} elseif ($imc <= 30) {
    echo "Sobrepeso";
} else {
    echo "Obesidade";
}
?>