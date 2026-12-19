<?php

require __DIR__ . '/vendor/autoload.php';

use Symfony\Component\Process\Process;

$python = __DIR__ . '/.venv/Scripts/python.exe';
$script = __DIR__ . '/python/check_answer.py';

$process = new Process([
    $python,
    $script
]);

$process->setInput(json_encode([
    'teacher_answer' => 'Plants require sunlight to produce food.',
    'student_answer' => 'Sunlight is necessary for plants to make their own food.',
]));

$process->setTimeout(180);

$process->run();

echo "EXIT CODE: " . $process->getExitCode() . PHP_EOL;

echo "OUTPUT:" . PHP_EOL;
echo $process->getOutput();

echo PHP_EOL . "ERROR:" . PHP_EOL;
echo $process->getErrorOutput();
