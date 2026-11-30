<?php

require dirname(__DIR__) . '/vendor/autoload.php';

$testDatabase = sys_get_temp_dir()
    . DIRECTORY_SEPARATOR
    . 'barstock-tests-' . md5(dirname(__DIR__)) . '.sqlite';

foreach (['DB_CONNECTION' => 'sqlite', 'DB_DATABASE' => $testDatabase] as $key => $value) {
    putenv($key . '=' . $value);
    $_ENV[$key] = $value;
    $_SERVER[$key] = $value;
}

$process = proc_open(
    [PHP_BINARY, dirname(__DIR__) . '/artisan', 'migrate', '--force', '--no-interaction'],
    [0 => ['pipe', 'r'], 1 => ['pipe', 'w'], 2 => ['pipe', 'w']],
    $pipes,
    dirname(__DIR__)
);

fclose($pipes[0]);
$migrationOutput = stream_get_contents($pipes[1]);
$migrationErrors = stream_get_contents($pipes[2]);
fclose($pipes[1]);
fclose($pipes[2]);
$migrationStatus = proc_close($process);

if ($migrationStatus !== 0) {
    throw new RuntimeException(
        "No se pudo preparar la base SQLite aislada para las pruebas.\n"
        . $migrationOutput . $migrationErrors
    );
}
