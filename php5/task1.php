<?php
//стрелочные функции
$square = fn(int $x): int => $x * $x;
$isEven = fn(int $x): bool => $x % 2 === 0;
$greet = fn(string $name): string => 'Привет, ' . $name . '!';
$max = fn(int $a, int $b): int => $a > $b ? $a : $b;

//вызываем функции
echo $square(5) . "\n"; //25
echo $square(3) . "\n"; //9

echo ($isEven(4) ? 'true' : 'false') . "\n"; //true
echo ($isEven(7) ? 'true' : 'false') . "\n"; //false

echo $greet('Иван') . "\n"; //Привет, Иван!
echo $greet('Мария') . "\n"; //Привет, Мария!

echo $max(10, 5) . "\n"; //10
echo $max(3, 8) . "\n"; //8

//классическая функция для сравнения
/*
$double = function(int $x): int {
    return $x * 2;
};
*/
//стрелочная функция короче и проще