<?php

echo"Avaliação Diagnóstica - Gabriel Pereira Costa 6P <br> <br> ";

//QUESTÃO 01// 

$temp1 = 28;
$temp2 = 32;
$temp3 = 14;
$temp4 = 18;
$temp5 = 30;

echo "Temperatura 1: $temp1 ºC <br>";
if ($temp1 > 30) {
    echo "Alerta: temperatura alta! <br> <br>";
} elseif ($temp1 < 15) {
    echo "Alerta: temperatura baixa!<br> <br>";
} else {
    echo "Temperatura normal.<br> <br>";
}

echo "Temperatura 2: $temp2 ºC <br>";
if ($temp2 > 30) {
    echo "Alerta: temperatura alta! <br> <br>";
} elseif ($temp2 < 15) {
    echo "Alerta: temperatura baixa! <br> <br>";
} else {
    echo "Temperatura normal.<br> <br>";
}

echo "Temperatura 3: $temp3 ºC <br>";
if ($temp3 > 30) {
    echo "Alerta: temperatura alta!<br> <br>";
} elseif ($temp3 < 15) {
    echo "Alerta: temperatura baixa! <br> <br>";
} else {
    echo "Temperatura normal. <br> <br>";
}

echo "Temperatura 4: $temp4 ºC <br>";
if ($temp4 > 30) {
    echo "Alerta: temperatura alta! <br> <br>";
} elseif ($temp4 < 15) {
    echo "Alerta: temperatura baixa! <br> <br>";
} else {
    echo "Temperatura normal.<br> <br>";
}

echo "Temperatura 5: $temp5 ºC <br>";
if ($temp5 > 30) {
    echo "Alerta: temperatura alta! <br> <br>";
} elseif ($temp5 < 15) {
    echo "Alerta: temperatura baixa! <br> <br>";
} else {
    echo "Temperatura normal. <br> <br> ";
}

$media = ($temp1 + $temp2 + $temp3 + $temp4 + $temp5) / 5;
echo "Média das temperaturas: $media ºC <br> <br>";


// QUESTÃO 02//

$numero = 4;

echo "Tabuada do $numero: <br> <br>";

for ($i = 1; $i <= 10; $i++) {
    $resultado = $numero * $i;
    echo "$numero x $i = $resultado";

    if ($resultado % 2 == 0) {
        echo " é par <br>";
    } else {
        echo " é ímpar <br>";
    }
}
echo "<br> <br>";

//qQUESTÃO 03//

$produto1 = 45;
$produto2 = 60;
$produto3 = 25;
$produto4 = 30;
$produto5 = 50;

$total = $produto1 + $produto2 + $produto3 + $produto4 + $produto5;

echo "Total da compra: R$ $total <br>";

if ($total > 200) {
    $desconto = $total * 0.10;
    $totalComDesconto = $total - $desconto;

    echo "Desconto aplicado: R$ $desconto <br>";
    echo "Valor final com desconto: R$ $totalComDesconto <br>";
} else {
    echo "Total da compra: R$ $total <br>";
}

echo "<br> <br>";
//QUESTÃO 04// 

$idade1 = 10;
$idade2 = 15;
$idade3 = 25;
$idade4 = 61;
$idade5 = 40;

$criancas = 0;
$adolescentes = 0;
$adultos = 0;
$idosos = 0;

echo "Pessoa 1: $idade1 anos - ";
if ($idade1 < 13) {
    echo "Criança <br>";
    $criancas++;
} elseif ($idade1 <= 19) {
    echo "Adolescente<br>";
    $adolescentes++;
} elseif ($idade1 <= 59) {
    echo "Adulto <br>";
    $adultos++;
} else {
    echo "Idoso <br>";
    $idosos++;
}


echo "Pessoa 2: $idade2 anos - ";
if ($idade2 < 13) {
    echo "Criança <br>";
    $criancas++;
} elseif ($idade2 <= 19) {
    echo "Adolescente <br>";
    $adolescentes++;
} elseif ($idade2 <= 59) {
    echo "Adulto <br>";
    $adultos++;
} else {
    echo "Idoso <br>";
    $idosos++;
}

echo "Pessoa 3: $idade3 anos - ";
if ($idade3 < 13) {
    echo "Criança <br>";
    $criancas++;
} elseif ($idade3 <= 19) {
    echo "Adolescente <br>";
    $adolescentes++;
} elseif ($idade3 <= 59) {
    echo "Adulto <br>";
    $adultos++;
} else {
    echo "Idoso <br>";
    $idosos++;
}

echo "Pessoa 4: $idade4 anos - ";
if ($idade4 < 13) {
    echo "Criança <br>";
    $criancas++;
} elseif ($idade4 <= 19) {
    echo "Adolescente <br>";
    $adolescentes++;
} elseif ($idade4 <= 59) {
    echo "Adulto <br>";
    $adultos++;
} else {
    echo "Idoso <br>";
    $idosos++;
}

echo "Pessoa 5: $idade5 anos - ";
if ($idade5 < 13) {
    echo "Criança <br>";
    $criancas++;
} elseif ($idade5 <= 19) {
    echo "Adolescente <br>";
    $adolescentes++;
} elseif ($idade5 <= 59) {
    echo "Adulto <br>";
    $adultos++;
} else {
    echo "Idoso <br>";
    $idosos++;
}

echo "<br> Segue abaixo a quantidade de cada um: <br>";
echo "Crianças: $criancas <br>";
echo "Adolescentes: $adolescentes <br>";
echo "Adultos: $adultos <br>";
echo "Idosos: $idosos <br>";

?>
