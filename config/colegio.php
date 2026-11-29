<?php

/*
 * Configuración de la institución: tarifas usadas para calcular el estado de cuenta.
 * Se pueden cambiar en el archivo .env sin tocar el código.
 */
return [
    'nombre' => env('COLEGIO_NOMBRE', 'I.E. Manuel José del Castillo'),

    // Valor de la matrícula (pago único por año lectivo).
    'valor_matricula' => (float) env('COLEGIO_VALOR_MATRICULA', 150000),

    // Valor de cada mensualidad de pensión.
    'valor_pension' => (float) env('COLEGIO_VALOR_PENSION', 120000),

    // Meses del año lectivo en los que se cobra pensión.
    'meses_pension' => ['Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre'],
];