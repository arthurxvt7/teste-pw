<?php 
function verificaANO($ano) {
    if ($ano % 4 == 0 && $ano % 100 != 0 || $ano % 400 == 0) {
        return "O ano $ano é bissexto.";
    } else {
        return "O ano $ano não é bissexto.";
    }
}