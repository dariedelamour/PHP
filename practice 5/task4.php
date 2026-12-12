<?php

declare(strict_types=1);

$students = [
    ['name' => 'Анна', 'grade' => 4.5],
    ['name' => 'Борис', 'grade' => 3.2],
    ['name' => 'Вера', 'grade' => 4.8],
    ['name' => 'Глеб', 'grade' => 2.9],
];

// 1. сортировка по убыванию оценки
$byGradeDesc = $students;
usort(
    $byGradeDesc,
    fn(array $a, array $b): int => $b['grade'] <=> $a['grade']
);

echo "Рейтинг по убыванию оценки:" . PHP_EOL;
foreach ($byGradeDesc as $student) {
    echo "{$student['name']} — {$student['grade']}" . PHP_EOL;
}
echo PHP_EOL;

// 2. сортировка копии массива по алфавиту
$byNameAsc = $students;
usort(
    $byNameAsc,
    fn(array $a, array $b): int => strcmp($a['name'], $b['name'])
);

echo "По алфавиту:" . PHP_EOL;
foreach ($byNameAsc as $student) {
    echo "{$student['name']} — {$student['grade']}" . PHP_EOL;
}
echo PHP_EOL;

// 3. стрелочная функция и фильтрация студентов с оценкой выше 4.0
$greaterThan = fn(float|int $limit): Closure => fn(array $student): bool => $student['grade'] > $limit;

$topStudents = array_filter($students, $greaterThan(4.0));

echo "Студенты с оценкой выше 4.0:" . PHP_EOL;
foreach ($topStudents as $student) {
    echo "{$student['name']} — {$student['grade']}" . PHP_EOL;
}

// 4. количество таких студентов
echo "Количество студентов с оценкой выше 4.0: " . count($topStudents) . PHP_EOL;