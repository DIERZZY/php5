<?php
$students = [
    ['name' => 'Анна', 'grade' => 4.5],
    ['name' => 'Борис', 'grade' => 3.2],
    ['name' => 'Вера', 'grade' => 4.8],
    ['name' => 'Глеб', 'grade' => 2.9],
];

//сортировка по убыванию оценки
usort($students, fn($a, $b) => $b['grade'] <=> $a['grade']);
echo "Рейтинг по убыванию:\n";
foreach ($students as $s) {
    echo $s['name'] . ' - ' . $s['grade'] . "\n";
}

//сортировка по алфавиту
$studentsCopy = [
    ['name' => 'Анна', 'grade' => 4.5],
    ['name' => 'Борис', 'grade' => 3.2],
    ['name' => 'Вера', 'grade' => 4.8],
    ['name' => 'Глеб', 'grade' => 2.9],
];
usort($studentsCopy, fn($a, $b) => strcmp($a['name'], $b['name']));
echo "\nПо алфавиту:\n";
foreach ($studentsCopy as $s) {
    echo $s['name'] . "\n";
}

//вложенная стрелочная функция
$greaterThan = fn($limit) => fn($student) => $student['grade'] > $limit;

//студенты с оценкой выше 4.0
$goodStudents = array_filter($students, $greaterThan(4.0));
echo "\nСтуденты с оценкой выше 4.0:\n";
foreach ($goodStudents as $s) {
    echo $s['name'] . ' - ' . $s['grade'] . "\n";
}
echo 'Количество: ' . count($goodStudents) . "\n";