<?php

return [
    'days' => [1 => 'Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado', 'Domingo'],
    'titles' => ['body_part' => 'Zona corporal', 'difficulty' => 'Nivel', 'goals' => 'Objetivo',
        'category' => 'Categoría', 'equipment' => 'Equipo principal', 'muscle' => 'Músculo'],
    'filters' => [
        'body_part' => ['chest' => 'Pecho', 'back' => 'Espalda', 'shoulders' => 'Hombros', 'core' => 'Zona media',
            'upper_legs' => 'Muslos y glúteos', 'lower_legs' => 'Pantorrillas', 'upper_arms' => 'Brazos',
            'lower_arms' => 'Antebrazos', 'full_body' => 'Cuerpo completo'],
        'difficulty' => ['beginner' => 'Principiante', 'intermediate' => 'Intermedio', 'advanced' => 'Avanzado'],
        'goals' => ['strength' => 'Fuerza', 'hypertrophy' => 'Hipertrofia', 'mobility' => 'Movilidad',
            'power' => 'Potencia', 'endurance' => 'Resistencia', 'core' => 'Zona media', 'rehabilitation' => 'Rehabilitación'],
        'category' => ['strength' => 'Fuerza', 'stretching' => 'Estiramientos', 'cardio' => 'Cardio',
            'olympic' => 'Halterofilia', 'plyometrics' => 'Pliometría'],
    ],
    'muscle_guides' => [
        'chest' => [
            ['file' => 'Pecs and serratus chest guide-2.png', 'title' => 'Pecho y serrato'],
        ],
        'back' => [
            ['file' => 'DominicanFit back muscle selector-5.png', 'title' => 'Espalda'],
        ],
        'shoulders' => [
            ['file' => 'DominicanFit shoulder muscle guide-6.png', 'title' => 'Hombros'],
        ],
        'core' => [
            ['file' => 'Three-view abdominal muscle guide-4.png', 'title' => 'Abdomen'],
        ],
        'upper_legs' => [
            ['file' => 'Thigh Muscle Guide-8.png', 'title' => 'Muslos'],
            ['file' => 'Hip and glute fitness anatomy guide-7.png', 'title' => 'Cadera y glúteos'],
        ],
        'lower_legs' => [
            ['file' => 'Lower Leg Muscle Guide-9.png', 'title' => 'Pantorrillas y pierna inferior'],
        ],
        'upper_arms' => [
            ['file' => 'DominicanFit arm muscle selector-1.png', 'title' => 'Brazos'],
        ],
        'lower_arms' => [
            ['file' => 'DominicanFit Forearm Muscle Guide-3.png', 'title' => 'Antebrazos'],
        ],
    ],
    'muscles_by_body_part' => [
        'chest' => ['pectoralis_major', 'serratus_anterior'],
        'back' => ['latissimus_dorsi', 'trapezius', 'rhomboids', 'erector_spinae', 'infraspinatus_teres_minor'],
        'shoulders' => ['anterior_deltoid', 'lateral_deltoid', 'posterior_deltoid'],
        'core' => ['rectus_abdominis', 'obliques', 'transverse_abdominis'],
        'upper_legs' => ['quadriceps', 'hamstrings', 'gluteus_maximus', 'gluteus_medius', 'hip_flexors', 'adductors', 'abductors'],
        'lower_legs' => ['gastrocnemius', 'soleus', 'tibialis_anterior'],
        'upper_arms' => ['biceps_brachii', 'brachialis', 'triceps_brachii'],
        'lower_arms' => ['brachioradialis', 'forearm_flexors', 'forearm_extensors'],
    ],
];
