<?php
function verificar($numero)
{
    if ($numero > 0) {
        return "O número $numero é positivo.";
    } elseif ($numero < 0) {
        return "O número $numero é negativo.";
    } else {
        return "O número é zero.";
    }
    echo verificar(-10); // Exemplo de uso
}