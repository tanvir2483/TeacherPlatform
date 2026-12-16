<?php

require __DIR__ . '/vendor/autoload.php';

$python = __DIR__ . '/.venv/Scripts/python.exe';

$process = new \Symfony\Component\Process\Process([
    $python,
    '-c',
    'import secrets; print("PYTHON STARTED"); print(secrets.token_hex(16))'
]);

$process->setTimeout(30);
$process->run();

echo "Python executable: " . $python . PHP_EOL;
echo "Exit code: " . $process->getExitCode() . PHP_EOL;
echo "Output: " . $process->getOutput() . PHP_EOL;
echo "Error: " . $process->getErrorOutput() . PHP_EOL;
