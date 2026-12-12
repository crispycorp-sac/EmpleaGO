<?php

function obtenerNombreMes($mes) {
    $meses = array(
        'Jan' => 'ene',
        'Feb' => 'feb',
        'Mar' => 'mar',
        'Apr' => 'abr',
        'May' => 'may',
        'Jun' => 'jun',
        'Jul' => 'jul',
        'Aug' => 'ago',
        'Sep' => 'sep',
        'Oct' => 'oct',
        'Nov' => 'nov',
        'Dec' => 'dic'
    );

    return $meses[$mes];
}

function fechaPasada($parametro) {
    // Obtiene la fecha actual
    $fechaActual = new DateTime();

    // Separa el parámetro en números
    preg_match_all('/\d+/', $parametro, $matches);
    $numeros = $matches[0];

    if (count($numeros) != 1) {
        return "Formato incorrecto";
    }

    // Calcula la fecha pasada restando los días especificados
    $fechaCalculada = $fechaActual->sub(new DateInterval('P' . abs($numeros[0]) . 'D'));

    // Formatea la fecha en español, incluyendo el día de la semana
    $diasSemana = array("Dom", "Lun", "Mar", "Mié", "Jue", "Vie", "Sáb");
    setlocale(LC_TIME, 'es_ES');
    $nombreMes = obtenerNombreMes(date('M', $fechaCalculada->getTimestamp()));
    $fechaFormateada = date('d', $fechaCalculada->getTimestamp()) . " de " . $nombreMes . ".";

    return $fechaFormateada;
}

?>
