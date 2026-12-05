<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Datos institucionales
    |--------------------------------------------------------------------------
    |
    | Información que se muestra en el inicio de sesión y en los documentos
    | oficiales (acta consolidada, boleta individual de notas).
    |
    */

    'name' => 'Instituto de Educación Superior Público Pedro P. Díaz',

    'short_name' => 'Pedro P. Díaz',

    'program' => 'Programa de Desarrollo de Sistemas de Información',

    'system' => [
        'name' => 'SIGA-AE',
        'subtitle' => 'Control de Asistencia y Evaluaciones Académicas',
        'description' => 'Sistema de Gestión Académica',
    ],

    /*
    |--------------------------------------------------------------------------
    | Reglas académicas
    |--------------------------------------------------------------------------
    |
    | - La nota final es el promedio ponderado de las evaluaciones redondeado.
    | - Se aprueba con nota final mayor o igual a la nota aprobatoria.
    | - Un estudiante queda en condición DPI (desaprobado por inasistencia)
    |   cuando supera el porcentaje máximo de faltas injustificadas.
    |
    */

    'grading' => [
        'min' => 0,
        'max' => 20,
        'passing' => 13,
    ],

    'attendance' => [
        'max_unjustified_percent' => 30,
    ],

];
