<?php
declare(strict_types=1);
require dirname(__DIR__) . '/vendor/autoload.php';

use OpenTools\BdToolkit\{Digits, District, Mobile};

$count = 0;
function check(bool $ok): void
{
    global $count;
    if (!$ok) throw new RuntimeException('Failure at check ' . ($count + 1));
    $count++;
}

check(Digits::ascii('A০১২৩৪৫৬৭৮৯') === 'A0123456789');
check(Digits::bengali('0.123456789') === '০.১২৩৪৫৬৭৮৯');
foreach (range(3, 9) as $prefix) {
    $body = '1' . $prefix . str_repeat('0', 8);
    foreach (['0', '+880', '880', '00880'] as $start) {
        $text = Digits::bengali($start . ' ' . $body);
        check(Mobile::local($text) === '0' . $body);
        check(Mobile::international($text) === '+880' . $body);
    }
}
foreach (['', 'abc', '017', $body, '012' . str_repeat('0', 8), '0'.$body.'1', '+8800'.$body, "0$body\n"] as $bad) {
    check(Mobile::local($bad) === null);
}
$errors = [];
$fail = function ($message) use (&$errors) { $errors[] = $message; };
foreach (['0-'.$body, [], 'invalid'] as $input) Mobile::rule()('mobile', $input, $fail);
check(count($errors) === 2);
check(count(array_unique(District::all())) === 64 && count(District::all()) === 64);
check(count(District::byDivision()) === 8);
foreach (District::all() as $name) check(District::normalize(strtoupper($name)) === $name);
check(District::normalize("Cox's Bazar") === 'Cox’s Bazar');
check(District::normalize('Chittagong City') === 'Chattogram');
check(District::normalize('unknown') === null);
echo "PASS: $count checks", PHP_EOL;
