<?php

use Illuminate\Contracts\Console\Kernel;
use Illuminate\Support\Facades\DB;

require dirname(__DIR__) . '/vendor/autoload.php';

$app = require dirname(__DIR__) . '/bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();

if (app()->environment() !== 'testing'
    || config('database.default') !== 'mysql'
    || config('database.connections.mysql.database') !== 'barstock_test'
    || filled(config('database.connections.mysql.url'))) {
    throw new RuntimeException(
        'Bootstrap MySQL detenido: la configuración no coincide con la base aislada barstock_test.'
    );
}

try {
    $database = DB::connection('mysql')->selectOne('SELECT DATABASE() AS selected_database');
} catch (Throwable) {
    throw new RuntimeException(
        'Bootstrap MySQL detenido: no se pudo verificar la conexión. Comprueba XAMPP y las variables de conexión sin compartir credenciales.'
    );
}

if (($database->selected_database ?? null) !== 'barstock_test') {
    throw new RuntimeException(
        'Bootstrap MySQL detenido: el servidor confirmó una base distinta de barstock_test.'
    );
}

// La migración solo se alcanza después de verificar el nombre efectivo de la base.
$status = $app->make(Kernel::class)->call('migrate', [
    '--force' => true,
    '--no-interaction' => true,
]);

if ($status !== 0) {
    throw new RuntimeException(
        'No se pudo preparar el esquema MySQL aislado para las pruebas.'
    );
}
