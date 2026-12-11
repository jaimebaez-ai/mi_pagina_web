<?php
/**
 * opciones.php - Opciones sencillas de la encuesta · TratoSano (Jaime Yosef Baez Medina)
 */

function ts_opciones(): array {
    return [
        'grado' => [
            '1° Grado / Semestre',
            '2° Grado / Semestre',
            '3° Grado / Semestre',
            'Otro grado o docente'
        ],
        'como_te_sientes' => [
            'Muy bien y seguro',
            'Bien casi siempre',
            'A veces incómodo',
            'Inseguro en la escuela'
        ],
        'has_visto_acoso' => [
            'Sí, seguido',
            'Sí, pocas veces',
            'Casi nunca',
            'Nunca'
        ],
        'donde_ocurre' => [
            'En el salón',
            'En el patio o pasillos',
            'En redes sociales o chats',
            'A la salida de la escuela'
        ],
        'a_quien_acudir' => [
            'A mi familia',
            'A un maestro u orientación',
            'A un amigo',
            'No sabría a quién decirle'
        ],
        'que_mejorar' => [
            'Más pláticas de respeto',
            'Un buzón anónimo',
            'Más cuidado en recreos',
            'Reglas claras en redes'
        ]
    ];
}
