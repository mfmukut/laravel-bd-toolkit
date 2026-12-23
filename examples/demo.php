<?php
require dirname(__DIR__) . '/vendor/autoload.php';

use OpenTools\BdToolkit\{Digits, District, Mobile};

$fixture = '০১৭-' . str_repeat('০', 8);
echo 'International format: ', substr(Mobile::international($fixture), 0, 6), '********', PHP_EOL;
echo 'Bengali digits: ', Digits::bengali('2026'), PHP_EOL;
echo 'District: ', District::normalize('Chittagong City'), PHP_EOL;
echo 'District count: ', count(District::all()), PHP_EOL;
