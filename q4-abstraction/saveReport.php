<?php
declare(strict_types=1);

// Name: Ousmane Yakubu Sy
// Student ID: 22489267
// Question 4: Abstraction

require_once __DIR__ . '/Exportable.php';

function saveReport(
    Exportable $exporter,
    array $rows,
    string $basename
): string {
    $outputDirectory = __DIR__ . '/output';

    if (!is_dir($outputDirectory)) {
        mkdir($outputDirectory, 0777, true);
    }

    $filePath = $outputDirectory . '/' . $basename . '.'
        . $exporter->getFileExtension();

    $content = $exporter->export($rows);

    file_put_contents($filePath, $content);

    return $filePath;
}