<?php
// Copie este archivo como database.php y complete los datos de MySQL del hosting.
return [
    'host' => getenv('DB_HOST') ?: 'localhost',
    'name' => getenv('DB_NAME') ?: 'NOMBRE_BASE_DATOS',
    'user' => getenv('DB_USER') ?: 'USUARIO_BASE_DATOS',
    'pass' => getenv('DB_PASS') ?: 'CAMBIAR_ESTA_CLAVE',
    'charset' => 'utf8mb4',
];
