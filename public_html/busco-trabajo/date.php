<?php

function fechaFutura($parametro) {
    // Obtiene la fecha actual
    $fechaActual = new DateTime();
    
    // Separa el parámetro en números
    preg_match_all('/\d+/', $parametro, $matches);
    $numeros = $matches[0];
    
    if (count($numeros) != 1) {
        return "Formato incorrecto";
    }
    
    // Calcula la fecha sumando los días especificados al día actual
    $fechaCalculada = $fechaActual->modify('+' . $numeros[0] . ' days');
    
    // Formatea la fecha en español utilizando IntlDateFormatter (con formato MEDIUM)
    $formatter = new IntlDateFormatter('es_ES', IntlDateFormatter::MEDIUM, IntlDateFormatter::NONE); // Changed to MEDIUM
    $fechaFormateada = $formatter->format($fechaCalculada);
    
    // Agrega el punto final a la fecha
    return $fechaFormateada.'.';
}

function fechaFutura2($parametro) {
    // Separa el parámetro en números
    preg_match_all('/\d+/', $parametro, $matches);
    $numeros = $matches[0];
    
    if (count($numeros) != 2) {
        return "Formato incorrecto";
    }
    
    // Obtiene la fecha actual
    $fechaActual = new DateTime();
    
    // Calcula la fecha de inicio sumando los primeros días
    $fechaInicio = $fechaActual->format('Y-m-d');
    $fechaInicio = $fechaActual->modify('+' . $numeros[0] . ' days')->format('Y-m-d');
    
    // Restablece la fecha actual para calcular la fecha de fin
    $fechaActual = new DateTime();
    $fechaFin = $fechaActual->modify('+' . $numeros[1] . ' days')->format('Y-m-d');
    
    // Formatea las fechas utilizando IntlDateFormatter
    $formatter = new IntlDateFormatter('es_ES', IntlDateFormatter::SHORT, IntlDateFormatter::NONE);
    $fechaInicioFormateada = $formatter->format($fechaInicio);
    $fechaFinFormateada = $formatter->format($fechaFin);
    
    // Determina si mostrar solo el día y el mes o la fecha completa
    if ($fechaInicioFormateada == $fechaFinFormateada) {
        // Si ambas fechas están en el mismo mes, muestra solo el día y el mes
        return $fechaInicioFormateada . " - " . $fechaFinFormateada;
    } else {
        // Si no están en el mismo mes, muestra la fecha completa
        $formatter = new IntlDateFormatter('es_ES', IntlDateFormatter::MEDIUM, IntlDateFormatter::NONE);
        return $fechaInicioFormateada . " - " . $fechaFinFormateada . " " . $formatter->format($fechaInicio);
    }
}

?>
